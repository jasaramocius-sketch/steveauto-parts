<?php

namespace App\Services;

use App\Models\Currency;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Live currency exchange rates.
 *
 * Rates come from open.er-api.com (free, no key, ~166 currencies, refreshed
 * daily by the provider). They are fetched at most once an hour and kept in
 * the cache, so prices always use the current market rate instead of the
 * number typed into the currencies table.
 *
 * Once a day (on the first fetch of the day, so no cron is required) the
 * currencies table is also updated: exchange rate, and the official name and
 * symbol from PHP's intl/ICU data when available. The table is then only a
 * fallback, used when the rate service is unreachable.
 */
class ExchangeRateService
{
    const SOURCE_URL     = 'https://open.er-api.com/v6/latest/USD';
    const RATES_KEY      = 'live_exchange_rates_v1';
    const RATES_TTL      = 3600;   // seconds: re-fetch hourly
    const FAILED_TTL     = 600;    // seconds: after a failed fetch, retry in 10 min
    const LAST_SYNC_KEY  = 'currency_table_synced_on';

    // Legacy codes in the currencies table that aren't ISO 4217.
    const CODE_ALIASES = ['Rupee' => 'INR'];

    public static function isoCode($code)
    {
        return self::CODE_ALIASES[$code] ?? strtoupper(trim((string) $code));
    }

    /**
     * USD-based rates [ISO code => rate], or [] when the service is down.
     */
    // Per-request memo: convert_price() runs for every price on a page and the
    // cache store is the database.
    private static $memo = null;

    public static function rates()
    {
        if (self::$memo !== null) {
            return self::$memo;
        }
        $rates = Cache::get(self::RATES_KEY);
        if (is_array($rates)) {
            return self::$memo = $rates;
        }

        $rates = self::fetch();
        Cache::put(self::RATES_KEY, $rates, $rates ? self::RATES_TTL : self::FAILED_TTL);

        if ($rates) {
            self::syncTableIfDue($rates);
        }
        return self::$memo = $rates;
    }

    private static function fetch()
    {
        try {
            $response = Http::timeout(5)->acceptJson()->get(self::SOURCE_URL);
            $data = $response->json();
            if ($response->successful() && ($data['result'] ?? null) === 'success' && !empty($data['rates']['USD'])) {
                return $data['rates'];
            }
            Log::warning('Exchange rates: unexpected response', ['status' => $response->status()]);
        } catch (\Throwable $e) {
            Log::warning('Exchange rates: fetch failed - ' . $e->getMessage());
        }
        return [];
    }

    /**
     * Rate of $currency relative to the system default currency (the
     * currency product prices are stored in). Falls back to the stored rate.
     */
    public static function rateFor($currency)
    {
        if (!$currency) {
            return 1.0;
        }
        $default = get_system_default_currency();
        if ($currency->id == $default->id) {
            return 1.0;
        }

        $rates = self::rates();
        $code  = self::isoCode($currency->code);
        $base  = self::isoCode($default->code);
        if (!empty($rates[$code]) && !empty($rates[$base])) {
            return (float) $rates[$code] / (float) $rates[$base];
        }

        // Service unavailable or currency not covered: last known value.
        $stored  = (float) $currency->exchange_rate;
        $baseRow = (float) $default->exchange_rate ?: 1.0;
        return $stored > 0 ? $stored / $baseRow : 1.0;
    }

    private static function syncTableIfDue(array $rates)
    {
        if (Cache::get(self::LAST_SYNC_KEY) === now()->toDateString()) {
            return;
        }
        // Only one request does the daily update.
        $lock = Cache::lock('currency_table_sync_lock', 60);
        if ($lock->get()) {
            try {
                self::syncTable($rates);
            } finally {
                $lock->release();
            }
        }
    }

    /**
     * Update every currency row: exchange rate (relative to the default
     * currency), plus official name + symbol from ICU when intl is available.
     * Returns the number of currencies updated.
     */
    public static function syncTable(array $rates = null)
    {
        $rates = $rates ?? self::fetch();
        if (!$rates) {
            return 0;
        }

        $icu = $icuNarrow = null;
        if (class_exists(\ResourceBundle::class)) {
            try {
                // ResourceBundle supports ->get(), not isset() / ?? array access.
                $bundle = \ResourceBundle::create('en', 'ICUDATA-curr');
                $icu = $bundle ? $bundle->get('Currencies') : null;
                $icuNarrow = $bundle ? $bundle->get('Currencies%narrow') : null;
            } catch (\Throwable $e) {
                $icu = null;
            }
        }

        $default = Currency::find(get_setting('system_default_currency'));
        $base    = $default ? self::isoCode($default->code) : 'USD';
        if (empty($rates[$base])) {
            return 0;
        }

        $updated = 0;
        foreach (Currency::all() as $currency) {
            $iso = self::isoCode($currency->code);
            if (empty($rates[$iso])) {
                continue; // not covered by the service: leave as is
            }

            // The code itself is left alone (e.g. legacy 'Rupee'): visitors'
            // sessions and the currency switcher look currencies up by it.
            $currency->exchange_rate = round((float) $rates[$iso] / (float) $rates[$base], 5);
            $entry = $icu ? $icu->get($iso) : null;
            if ($entry instanceof \ResourceBundle && $entry->get(1)) {
                $currency->name = $entry->get(1);
                // English ICU data gives some currencies only their code as
                // symbol (e.g. BDT, CZK); then use the narrow local symbol
                // (৳, Kč), and if there's none keep the current one.
                $symbol = $entry->get(0);
                if (!$symbol || $symbol === $iso) {
                    $symbol = $icuNarrow ? $icuNarrow->get($iso) : null;
                }
                if ($symbol && $symbol !== $iso) {
                    $currency->symbol = $symbol;
                }
            }
            $currency->save();
            $updated++;
        }

        self::clearCurrencyCaches();
        Cache::put(self::LAST_SYNC_KEY, now()->toDateString(), 172800);

        return $updated;
    }

    public static function lastSyncedOn()
    {
        return Cache::get(self::LAST_SYNC_KEY);
    }

    public static function clearCurrencyCaches()
    {
        foreach (['system_default_currency', 'default_currency_code', 'active_currencies'] as $key) {
            Cache::forget($key);
        }
        foreach (Currency::pluck('code') as $code) {
            Cache::forget('currency_symbol_' . $code);
            Cache::forget('currency_name_' . $code);
            Cache::forget('currency_row_' . $code);
        }
    }
}
