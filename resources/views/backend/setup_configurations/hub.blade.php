@extends('backend.layouts.app')

@section('content')

    {{--
        Settings hub.

        The 25 configuration screens were only reachable through a deep sidebar
        submenu, with no single place showing what exists. This groups them by
        purpose and links to the SAME routes — no settings page or form was
        changed, so nothing here can affect how a setting saves.

        Each tile carries the same permission as its sidebar entry, and a group
        renders only when at least one of its tiles is visible.
    --}}
    @php
        $ap_user = auth()->user();

        $ap_groups = [
            [
                'title' => translate('General'),
                'icon'  => 'las la-sliders-h',
                'items' => [
                    ['General Settings',                 'general_setting.index',   'general_settings',                    'las la-cog',           'Site name, logo, timezone'],
                    ['Features Activation',              'activation.index',        'features_activation',                 'las la-toggle-on',     'Turn store features on or off'],
                    ['Order Configuration',              'order_configuration.index','order_configuration',                'las la-shopping-bag',  'Minimum order amount'],
                    ['File System & Cache',              'file_system.index',       'file_system_&_cache_configuration',   'las la-hdd',           'Storage driver and caching'],
                ],
            ],
            [
                'title' => translate('Localization'),
                'icon'  => 'las la-globe',
                'items' => [
                    ['Languages',                        'languages.index',         'language_setup',                      'las la-language',      'Site languages and translations'],
                    ['Currency',                         'currency.index',          'currency_setup',                      'las la-coins',         'Currencies and exchange rates'],
                    ['Vat & TAX',                        'tax.index',               'vat_&_tax_setup',                     'las la-percent',       'Tax rules applied to products'],
                ],
            ],
            [
                'title' => translate('Payment'),
                'icon'  => 'las la-credit-card',
                'items' => [
                    ['Payment Methods',                  'payment_method.index',    'payment_methods_configurations',      'las la-credit-card',   'Gateway keys and credentials'],
                ],
            ],
            [
                'title' => translate('Shipping'),
                'icon'  => 'las la-truck',
                'items' => [
                    ['Shipping Configuration',           'shipping_configuration.index','shipping_configuration',          'las la-truck-loading', 'Shipping method and costs'],
                    ['Pickup Point',                     'pick_up_points.index',    'pickup_point_setup',                  'las la-store',         'Collection locations'],
                    ['Shipping Countries',               'countries.index',         'shipping_country_setting',            'las la-flag',          'Countries you ship to'],
                    ['Shipping States',                  'states.index',            'manage_shipping_states',              'las la-map',           'States within countries'],
                    ['Shipping Cities',                  'cities.index',            'manage_shipping_cities',              'las la-city',          'Cities within states'],
                    ['Shipping Zones',                   'zones.index',             'manage_zones',                        'las la-map-marked',    'Zone based shipping'],
                    ['Shipping Carrier',                 'carriers.index',          'manage_carriers',                     'las la-shipping-fast', 'Carriers and transit times'],
                ],
            ],
            [
                'title' => translate('Email & Social'),
                'icon'  => 'las la-envelope',
                'items' => [
                    ['SMTP Settings',                    'smtp_settings.index',     'smtp_settings',                       'las la-envelope',      'Outgoing mail server'],
                    ['Social Media Logins',              'social_login.index',      'social_media_logins',                 'las la-users',         'Google and Facebook sign-in'],
                    ['Facebook Chat',                    'facebook_chat.index',     'facebook_chat',                       'lab la-facebook',      'Live chat widget'],
                    ['Facebook Comment',                 'facebook-comment',        'facebook_comment',                    'las la-comments',      'Comments on product pages'],
                ],
            ],
            [
                'title' => translate('Google'),
                'icon'  => 'lab la-google',
                'items' => [
                    ['Analytics Tools',                  'google_analytics.index',  'analytics_tools_configuration',       'las la-chart-line',    'Analytics and pixel tracking'],
                    ['Google reCAPTCHA',                 'google_recaptcha.index',  'google_recaptcha_configuration',      'las la-shield-alt',    'Spam protection on forms'],
                    ['Google Map',                       'google-map.index',        'google_map_setting',                  'las la-map-marker',    'Map API key'],
                    ['Google Firebase',                  'google-firebase.index',   'google_firebase_setting',             'las la-fire',          'Push notification setup'],
                ],
            ],
        ];
    @endphp

    @include('backend.inc.page_header', [
        'title'  => translate('Setup & Configurations'),
        'crumbs' => [ translate('Settings') => null ],
    ])

    <div class="ap-settings-hub">
        @foreach ($ap_groups as $group)
            @php
                // Only the tiles this user may open, and only routes that exist.
                $visible = array_values(array_filter($group['items'], function ($item) use ($ap_user) {
                    return $ap_user->can($item[2]) && \Route::has($item[1]);
                }));
            @endphp

            @continue(empty($visible))

            <div class="ap-settings-group">
                <h6 class="ap-settings-group-title">
                    <i class="{{ $group['icon'] }}"></i> {{ $group['title'] }}
                </h6>
                <div class="row gutters-10">
                    @foreach ($visible as $item)
                        <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
                            <a href="{{ route($item[1]) }}" class="ap-settings-tile">
                                <span class="ap-settings-tile-icon"><i class="{{ $item[3] }}"></i></span>
                                <span class="ap-settings-tile-text">
                                    <span class="nm">{{ translate($item[0]) }}</span>
                                    <span class="ds">{{ translate($item[4]) }}</span>
                                </span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

@endsection
