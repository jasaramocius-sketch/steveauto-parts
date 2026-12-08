@extends('seller.layouts.app')

@section('panel_content')
    @php
        $shop = Auth::user()->shop;
        $balance = (float) $shop->admin_to_pay;
    @endphp

    @include('backend.inc.page_header', ['title' => translate('Dashboard'), 'back' => false])

    {{-- Verification state --}}
    @if ($shop->verification_status != 1)
        <div class="ap-notice {{ $shop->verification_info ? 'ap-notice-info' : '' }} mb-3">
            <i class="las {{ $shop->verification_info ? 'la-hourglass-half' : 'la-shield-alt' }}"></i>
            <div class="flex-grow-1">
                @if ($shop->verification_info)
                    {{ translate('Your verification request is under review. We will let you know once your shop is approved.') }}
                @else
                    {{ translate('Your shop is not verified yet. Submit the verification form so the store can approve your shop.') }}
                @endif
            </div>
            @if (!$shop->verification_info)
                <a href="{{ route('seller.shop.verify') }}" class="btn btn-sm btn-primary">{{ translate('Verify Now') }}</a>
            @endif
        </div>
    @endif

    {{-- KPIs --}}
    <div class="row gutters-10 mb-3">
        <div class="col-xl-3 col-6 mb-2">
            <a href="{{ route('seller.money_withdraw_requests.index') }}" class="ap-kpi {{ $balance < 0 ? 'k-red' : 'k-amber' }}">
                <span class="ap-kpi-icon"><i class="las la-wallet"></i></span>
                <div>
                    <div class="ap-kpi-label">{{ $balance < 0 ? translate('Due to Admin') : translate('Your Balance') }}</div>
                    <div class="ap-kpi-value">{{ single_price(abs($balance)) }}</div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-6 mb-2">
            <a href="{{ route('seller.orders.index') }}" class="ap-kpi k-blue">
                <span class="ap-kpi-icon"><i class="las la-shopping-bag"></i></span>
                <div><div class="ap-kpi-label">{{ translate('Total Orders') }}</div><div class="ap-kpi-value">{{ $total_orders }}</div></div>
            </a>
        </div>
        <div class="col-xl-3 col-6 mb-2">
            <div class="ap-kpi k-green">
                <span class="ap-kpi-icon"><i class="las la-chart-line"></i></span>
                <div><div class="ap-kpi-label">{{ translate('Total Sales') }}</div><div class="ap-kpi-value">{{ single_price($total_sales) }}</div></div>
            </div>
        </div>
        <div class="col-xl-3 col-6 mb-2">
            <div class="ap-kpi k-purple">
                <span class="ap-kpi-icon"><i class="las la-star"></i></span>
                <div>
                    <div class="ap-kpi-label">{{ translate('Rating') }}</div>
                    <div class="ap-kpi-value">{{ number_format((float) $shop->rating, 1) }} <span class="fs-12 text-muted fw-500">({{ (int) $shop->num_of_reviews }})</span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row gutters-10">
        {{-- Sales chart --}}
        <div class="col-lg-8 mb-3">
            <div class="card h-100 mb-0">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{ translate('Sales — Last 7 Days') }}</h5>
                    <span class="badge badge-inline badge-soft-primary">{{ translate('Delivered orders') }}</span>
                </div>
                <div class="card-body">
                    <div style="height:230px"><canvas id="graph-1"></canvas></div>
                </div>
            </div>
        </div>

        {{-- Orders this month --}}
        <div class="col-lg-4 mb-3">
            <div class="card h-100 mb-0">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{ translate('Orders') }}</h5>
                    <span class="badge badge-inline badge-secondary">{{ translate('This Month') }}</span>
                </div>
                <div class="card-body">
                    <dl class="ap-dl">
                        <div><dt><i class="las la-plus-circle text-primary mr-1"></i>{{ translate('New Order') }}</dt><dd>{{ $month_orders['pending'] }}</dd></div>
                        <div><dt><i class="las la-truck text-info mr-1"></i>{{ translate('On Delivery') }}</dt><dd>{{ $month_orders['on_the_way'] }}</dd></div>
                        <div><dt><i class="las la-check-circle text-success mr-1"></i>{{ translate('Delivered') }}</dt><dd>{{ $month_orders['delivered'] }}</dd></div>
                        <div><dt><i class="las la-times-circle text-danger mr-1"></i>{{ translate('Cancelled') }}</dt><dd>{{ $month_orders['cancelled'] }}</dd></div>
                    </dl>
                    <a href="{{ route('seller.orders.index') }}" class="btn btn-sm btn-soft-primary mt-3">{{ translate('View Orders') }}</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row gutters-10">
        {{-- Sold amount --}}
        <div class="col-lg-4 mb-3">
            <div class="card h-100 mb-0">
                <div class="card-header"><h5 class="mb-0 h6">{{ translate('Sold Amount') }}</h5></div>
                <div class="card-body">
                    <div class="text-muted fs-12 mb-1">{{ translate('Current month') }}</div>
                    <div class="fs-24 fw-700 mb-3">{{ single_price($sold_this_month) }}</div>
                    <dl class="ap-dl">
                        <div><dt>{{ translate('Last month') }}</dt><dd>{{ single_price($sold_last_month) }}</dd></div>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Payouts --}}
        <div class="col-lg-4 mb-3">
            <div class="card h-100 mb-0">
                <div class="card-header"><h5 class="mb-0 h6">{{ translate('Payout Summary') }}</h5></div>
                <div class="card-body">
                    <dl class="ap-dl">
                        <div><dt>{{ translate('Total received') }}</dt><dd>{{ single_price($payout_total) }}</dd></div>
                        <div><dt>{{ translate('Pending requests') }}</dt><dd>{{ $pending_withdraw_count }} · {{ single_price($pending_withdraw) }}</dd></div>
                        <div><dt>{{ translate('Last payout') }}</dt><dd>{{ $last_payout ? $last_payout->created_at->format('d M Y') : '—' }}</dd></div>
                    </dl>
                    <div class="d-flex mt-3" style="gap:8px">
                        <a href="{{ route('seller.money_withdraw_requests.index') }}" class="btn btn-sm btn-primary">{{ translate('Request Withdraw') }}</a>
                        <a href="{{ route('seller.payments.index') }}" class="btn btn-sm btn-soft-primary">{{ translate('Payment History') }}</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Shop status --}}
        <div class="col-lg-4 mb-3">
            <div class="card h-100 mb-0">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{ translate('Shop Status') }}</h5>
                    @if ($shop->verification_status == 1)
                        <span class="badge badge-inline badge-success">{{ translate('Verified') }}</span>
                    @elseif ($shop->verification_info)
                        <span class="badge badge-inline badge-info">{{ translate('Under review') }}</span>
                    @else
                        <span class="badge badge-inline badge-warning">{{ translate('Not verified') }}</span>
                    @endif
                </div>
                <div class="card-body d-flex flex-column align-items-center justify-content-center text-center">
                    @if ($shop->verification_status == 1)
                        <img src="{{ static_asset('assets/img/verified.png') }}" alt="{{ translate('Verified') }}" class="mw-100" style="max-height:110px">
                    @else
                        <img src="{{ static_asset('assets/img/non_verified.png') }}" alt="{{ translate('Not verified') }}" class="mw-100 mb-3" style="max-height:110px">
                        @if (!$shop->verification_info)
                            <a href="{{ route('seller.shop.verify') }}" class="btn btn-sm btn-primary">{{ translate('Verify Now') }}</a>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if (addon_is_activated('seller_subscription'))
        <div class="card">
            <div class="card-header"><h5 class="mb-0 h6">{{ translate('Purchased Package') }}</h5></div>
            <div class="card-body">
                @if ($shop->seller_package)
                    <div class="d-flex align-items-center" style="gap:16px">
                        <img src="{{ uploaded_asset($shop->seller_package->logo) }}" class="w-64px">
                        <div class="flex-grow-1">
                            <div class="fw-600">{{ $shop->seller_package->name }}</div>
                            <div class="text-muted fs-12">{{ translate('Package Expires at') }}: {{ $shop->package_invalid_at }}</div>
                        </div>
                        <a href="{{ route('seller.seller_packages_list') }}" class="btn btn-sm btn-soft-primary">{{ translate('Upgrade Package') }}</a>
                    </div>
                @else
                    <p class="text-muted mb-0">{{ translate('Package Not Found') }}</p>
                @endif
            </div>
        </div>
    @endif

    {{-- Quick links --}}
    <div class="row gutters-10">
        <div class="col-lg-3 col-6 mb-3">
            <a href="{{ route('seller.money_withdraw_requests.index') }}" class="ap-kpi">
                <span class="ap-kpi-icon"><i class="las la-hand-holding-usd"></i></span>
                <div><div class="ap-kpi-value fs-15">{{ translate('Money Withdraw') }}</div><div class="fs-12 text-muted">{{ translate('Request a payout') }}</div></div>
            </a>
        </div>
        <div class="col-lg-3 col-6 mb-3">
            <a href="{{ route('seller.payments.index') }}" class="ap-kpi">
                <span class="ap-kpi-icon"><i class="las la-history"></i></span>
                <div><div class="ap-kpi-value fs-15">{{ translate('Payment History') }}</div><div class="fs-12 text-muted">{{ translate('Payouts received') }}</div></div>
            </a>
        </div>
        <div class="col-lg-3 col-6 mb-3">
            <a href="{{ route('seller.shop.index') }}" class="ap-kpi">
                <span class="ap-kpi-icon"><i class="las la-store"></i></span>
                <div><div class="ap-kpi-value fs-15">{{ translate('Shop Settings') }}</div><div class="fs-12 text-muted">{{ translate('Name, logo, bank details') }}</div></div>
            </a>
        </div>
        <div class="col-lg-3 col-6 mb-3">
            <a href="{{ route('seller.profile.index') }}" class="ap-kpi">
                <span class="ap-kpi-icon"><i class="las la-user-cog"></i></span>
                <div><div class="ap-kpi-value fs-15">{{ translate('Manage Profile') }}</div><div class="fs-12 text-muted">{{ translate('Account and password') }}</div></div>
            </a>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        AIZ.plugins.chart('#graph-1', {
            type: 'bar',
            data: {
                labels: [
                    @foreach ($last_7_days_sales as $key => $last_7_days_sale)
                        '{{ $key }}',
                    @endforeach
                ],
                datasets: [{
                    label: '{{ translate('Sales') }}',
                    data: [
                        @foreach ($last_7_days_sales as $key => $last_7_days_sale)
                            '{{ $last_7_days_sale }}',
                        @endforeach
                    ],
                    backgroundColor: '#2c4a7c',
                    borderColor: '#2c4a7c',
                    borderWidth: 1
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    yAxes: [{
                        gridLines: { color: '#eef1f6', zeroLineColor: '#e2e8f2' },
                        ticks: { fontColor: '#8a93a6', fontFamily: 'Poppins', fontSize: 11, beginAtZero: true },
                    }],
                    xAxes: [{
                        gridLines: { display: false },
                        ticks: { fontColor: '#8a93a6', fontFamily: 'Poppins', fontSize: 11 },
                        barThickness: 18,
                    }],
                },
                legend: { display: false }
            }
        });
    </script>
@endsection
