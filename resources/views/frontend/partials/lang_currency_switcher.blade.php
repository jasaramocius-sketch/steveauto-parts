{{-- Compact language + currency switcher.
     Same DOM IDs and data-attributes as the legacy top-strip widgets so the
     existing JS in layouts/app.blade.php (#lang-change, #currency-change,
     data-flag, data-currency) keeps working unchanged. --}}
<div class="d-none d-lg-flex align-items-center mr-2">
    {{-- Language switcher hidden: the store runs in English only. Un-comment to bring it back. --}}
    {{--
    @if (get_setting('show_language_switcher') == 'on')
        @php
            $locale = Session::has('locale') ? Session::get('locale', Config::get('app.locale')) : 'en';
            $lang_name = Cache::remember('language_name_' . $locale, 86400, function () use ($locale) {
                $l = \App\Models\Language::where('code', $locale)->first();
                return $l ? $l->name : 'English';
            });
        @endphp
        <div class="dropdown mr-2" id="lang-change">
            <a href="javascript:void(0)" class="dropdown-toggle text-secondary fs-12 px-2 py-1 d-inline-flex align-items-center"
               data-toggle="dropdown" data-display="static"
               title="{{ $lang_name }}">
                <img src="{{ static_asset('assets/img/flags/'.$locale.'.png') }}"
                     class="mr-1" alt="{{ $lang_name }}" height="11"
                     onerror="this.style.display='none'">
                <span class="fw-700 text-uppercase">{{ strtoupper($locale) }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-right">
                @foreach (Cache::remember('active_languages', 86400, function () { return \App\Models\Language::where('status', 1)->get(); }) as $language)
                    <li>
                        <a href="javascript:void(0)" data-flag="{{ $language->code }}"
                           class="dropdown-item @if($locale == $language->code) active @endif">
                            <img src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                 data-src="{{ static_asset('assets/img/flags/'.$language->code.'.png') }}"
                                 class="mr-1 lazyload" alt="{{ $language->name }}" height="11">
                            <span class="language">{{ $language->name }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
    --}}

    @if (get_setting('show_currency_switcher') == 'on')
        @php
            $currency_code = Session::has('currency_code')
                ? Session::get('currency_code')
                : Cache::remember('default_currency_code', 86400, function () {
                    return \App\Models\Currency::findOrFail(get_setting('system_default_currency'))->code;
                });
            $currency_symbol = Cache::remember('currency_symbol_' . $currency_code, 86400, function () use ($currency_code) {
                $c = \App\Models\Currency::where('code', $currency_code)->first();
                return $c ? $c->symbol : '$';
            });
            $currency_name = Cache::remember('currency_name_' . $currency_code, 86400, function () use ($currency_code) {
                $c = \App\Models\Currency::where('code', $currency_code)->first();
                return $c ? $c->name : 'U.S. Dollar';
            });
        @endphp
        <div class="dropdown" id="currency-change">
            <a href="javascript:void(0)" class="dropdown-toggle text-secondary fs-12 px-2 py-1 d-inline-flex align-items-center"
               data-toggle="dropdown" data-display="static"
               title="{{ $currency_name }}">
                <span class="fw-700 mr-1">{{ $currency_symbol }}</span>
                <span class="fw-700 text-uppercase">{{ $currency_code }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-right">
                @foreach (Cache::remember('active_currencies', 86400, function () { return \App\Models\Currency::where('status', 1)->get(); }) as $currency)
                    <li>
                        <a class="dropdown-item @if($currency_code == $currency->code) active @endif"
                           href="javascript:void(0)" data-currency="{{ $currency->code }}">
                            {{ $currency->name }} ({{ $currency->symbol }})
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
