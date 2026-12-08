<?php

namespace App\Console\Commands;

use App\Services\ExchangeRateService;
use Illuminate\Console\Command;

class SyncCurrencyRates extends Command
{
    protected $signature = 'currency:sync';

    protected $description = 'Update currency exchange rates, names and symbols from the live rate service';

    public function handle()
    {
        $count = ExchangeRateService::syncTable();
        if ($count === 0) {
            $this->error('Rate service unavailable - nothing updated.');
            return 1;
        }
        $this->info("Updated {$count} currencies.");
        return 0;
    }
}
