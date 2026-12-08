@extends('backend.layouts.app')

@section('content')
@can('admin_dashboard')

{{-- =================== Scoped dashboard styles =================== --}}
<style>
    :root{
        --dash-navy:#2c4a7c;
        --dash-navy-dark:#1f3658;
        --dash-ink:#2b3445;
        --dash-muted:#8a93a6;
        --dash-line:#eef1f6;
        --dash-bg-soft:#f6f8fc;
    }
    .dash-wrap{ color:var(--dash-ink); }
    .dash-hello h4{ font-weight:700; margin:0; color:var(--dash-ink); }
    .dash-hello p{ margin:0; color:var(--dash-muted); font-size:13px; }

    /* KPI cards */
    .dash-kpi{
        background:#fff; border:1px solid var(--dash-line); border-radius:14px;
        padding:18px 16px 20px; position:relative; overflow:hidden;
        box-shadow:0 4px 18px rgba(44,74,124,.05); height:100%; min-height:96px;
        display:flex; gap:14px;
        transition:transform .18s ease, box-shadow .18s ease;
    }
    .dash-kpi:hover{ transform:translateY(-3px); box-shadow:0 10px 26px rgba(44,74,124,.12); }
    .dash-kpi:before{ content:""; position:absolute; left:0; top:0; bottom:0; width:4px; background:var(--dash-navy); }
    .dash-kpi .ico{
        width:52px; height:52px; border-radius:12px; display:flex; align-items:center; justify-content:center;
        font-size:24px; flex-shrink:0; color:var(--dash-navy); background:rgba(44,74,124,.10);
    }
    .dash-kpi .kpi-text{ min-width:0; line-height:1.2; }
    .dash-kpi .lbl{ color:var(--dash-muted); font-size:11px; font-weight:600; letter-spacing:.3px; text-transform:uppercase; padding-bottom: 8px; }
    .dash-kpi .val{ font-size:22px; font-weight:700; line-height:1.15; color:var(--dash-ink); padding-bottom: 8px; }
    .dash-kpi .sub{ font-size:11px; color:var(--dash-muted); }
    .dash-kpi.k-rev:before{background:#2c4a7c}   .dash-kpi.k-rev .ico{color:#2c4a7c;background:rgba(44,74,124,.10)}
    .dash-kpi.k-ord:before{background:#3fa9f5}   .dash-kpi.k-ord .ico{color:#3fa9f5;background:rgba(63,169,245,.12)}
    .dash-kpi.k-cus:before{background:#7c5cff}   .dash-kpi.k-cus .ico{color:#7c5cff;background:rgba(124,92,255,.12)}
    .dash-kpi.k-sel:before{background:#23c4a0}   .dash-kpi.k-sel .ico{color:#23c4a0;background:rgba(35,196,160,.12)}
    .dash-kpi.k-pro:before{background:#ff8b3d}   .dash-kpi.k-pro .ico{color:#ff8b3d;background:rgba(255,139,61,.12)}
    .dash-kpi.k-pen:before{background:#fd5d7d}   .dash-kpi.k-pen .ico{color:#fd5d7d;background:rgba(253,93,125,.12)}

    /* Panels */
    .dash-panel{
        background:#fff; border:1px solid var(--dash-line); border-radius:14px;
        box-shadow:0 4px 18px rgba(44,74,124,.05); height:100%;
    }
    .dash-panel-head{ display:flex; align-items:center; justify-content:space-between; padding:16px 20px; border-bottom:1px solid var(--dash-line); }
    .dash-panel-head h6{ margin:0; font-weight:700; font-size:14px; color:var(--dash-ink); }
    .dash-panel-head .pill{ font-size:11px; font-weight:600; color:var(--dash-navy); background:rgba(44,74,124,.08); padding:4px 10px; border-radius:20px; }
    .dash-panel-body{ padding:18px 20px; }

    /* Recent orders table */
    .dash-table{ width:100%; }
    .dash-table th{ font-size:11px; text-transform:uppercase; letter-spacing:.4px; color:var(--dash-muted); font-weight:600; padding:8px 6px; border-bottom:1px solid var(--dash-line); }
    .dash-table td{ padding:11px 6px; border-bottom:1px solid var(--dash-line); font-size:13px; vertical-align:middle; }
    .dash-table tr:last-child td{ border-bottom:0; }
    .dash-badge{ font-size:11px; font-weight:600; padding:3px 9px; border-radius:20px; display:inline-block; }
    .b-pending{ color:#b8860b; background:rgba(255,193,7,.15); }
    .b-confirmed{ color:#2c4a7c; background:rgba(44,74,124,.12); }
    .b-on_the_way{ color:#7c5cff; background:rgba(124,92,255,.12); }
    .b-delivered{ color:#1e9e7d; background:rgba(35,196,160,.15); }
    .b-cancelled{ color:#d6455d; background:rgba(253,93,125,.15); }

    /* Low stock list */
    .dash-stock-item{ display:flex; align-items:center; gap:12px; padding:10px 0; border-bottom:1px solid var(--dash-line); }
    .dash-stock-item:last-child{ border-bottom:0; }
    .dash-stock-item img{ width:42px; height:42px; object-fit:contain; border-radius:8px; background:var(--dash-bg-soft); border:1px solid var(--dash-line); }
    .dash-stock-item .nm{ font-size:13px; font-weight:600; color:var(--dash-ink); margin:0; line-height:1.3; }
    .dash-stock-item .nm a{ color:inherit; }
    .qty-badge{ font-size:12px; font-weight:700; padding:4px 10px; border-radius:8px; white-space:nowrap; }
    .qty-low{ color:#d6455d; background:rgba(253,93,125,.12); }
    .qty-warn{ color:#b8860b; background:rgba(255,193,7,.15); }

    /* Top products grid */
    .dash-prod{ border:1px solid var(--dash-line); border-radius:12px; overflow:hidden; background:#fff; transition:box-shadow .18s ease, transform .18s ease; height:100%; }
    .dash-prod:hover{ box-shadow:0 8px 22px rgba(44,74,124,.12); transform:translateY(-3px); }
    .dash-prod .thumb{ position:relative; display:block; background:var(--dash-bg-soft); }
    .dash-prod .thumb img{ width:100%; height:150px; object-fit:contain; padding:10px; }
    .dash-prod .rank{ position:absolute; top:8px; left:8px; background:var(--dash-navy); color:#fff; font-size:11px; font-weight:700; width:24px; height:24px; border-radius:50%; display:flex; align-items:center; justify-content:center; }
    .dash-prod .meta{ padding:10px 12px; }
    .dash-prod .price{ font-weight:700; color:var(--dash-navy); font-size:14px; }
    .dash-prod .pname{ font-size:12px; font-weight:600; color:var(--dash-ink); margin:4px 0 0; line-height:1.35; min-height:32px; }
    .dash-prod .sold{ font-size:11px; color:var(--dash-muted); margin-top:6px; }
    .dash-empty{ text-align:center; color:var(--dash-muted); font-size:13px; padding:24px 0; }
</style>

<div class="dash-wrap">

    {{-- Greeting --}}
    <div class="dash-hello d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4>{{ translate('Welcome back') }}, {{ auth()->user()->name }} 👋</h4>
            <p>{{ translate('Here is what is happening with your store today') }}</p>
        </div>
    </div>

    {{-- =================== KPI strip =================== --}}
    <div class="row gutters-10 mb-2">
        <div class="col-xl-4 col-md-4 col-6 mb-3">
            <div class="dash-kpi k-rev">
                <div class="ico"><i class="las la-dollar-sign"></i></div>
                <div class="kpi-text">
                    <div class="lbl">{{ translate('Total Revenue') }}</div>
                    <div class="val">{{ single_price($total_revenue) }}</div>
                    <div class="sub">{{ translate('Paid orders') }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-4 col-6 mb-3">
            <div class="dash-kpi k-ord">
                <div class="ico"><i class="las la-shopping-cart"></i></div>
                <div class="kpi-text">
                    <div class="lbl">{{ translate('Total Order') }}</div>
                    <div class="val">{{ $total_orders }}</div>
                    <div class="sub">{{ translate('All time') }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-4 col-6 mb-3">
            <div class="dash-kpi k-cus">
                <div class="ico"><i class="las la-users"></i></div>
                <div class="kpi-text">
                    <div class="lbl">{{ translate('Total Customer') }}</div>
                    <div class="val">{{ $total_customers }}</div>
                    <div class="sub">{{ translate('Verified') }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-4 col-6 mb-3">
            <div class="dash-kpi k-sel">
                <div class="ico"><i class="las la-store"></i></div>
                <div class="kpi-text">
                    <div class="lbl">{{ translate('Sellers') }}</div>
                    <div class="val">{{ $total_sellers }}</div>
                    <div class="sub">{{ translate('Registered shops') }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-4 col-6 mb-3">
            <div class="dash-kpi k-pro">
                <div class="ico"><i class="las la-box"></i></div>
                <div class="kpi-text">
                    <div class="lbl">{{ translate('Products') }}</div>
                    <div class="val">{{ $total_products }}</div>
                    <div class="sub">{{ translate('Published') }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-4 col-6 mb-3">
            <div class="dash-kpi k-pen">
                <div class="ico"><i class="las la-clock"></i></div>
                <div class="kpi-text">
                    <div class="lbl">{{ translate('Pending Orders') }}</div>
                    <div class="val">{{ $pending_orders }}</div>
                    <div class="sub">{{ translate('Needs attention') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- =================== Trend + Order status =================== --}}
    <div class="row gutters-10 mb-2">
        <div class="col-lg-8 mb-3">
            <div class="dash-panel">
                <div class="dash-panel-head">
                    <h6>{{ translate('Orders & Revenue') }}</h6>
                    <span class="pill">{{ translate('Last 12 months') }}</span>
                </div>
                <div class="dash-panel-body">
                    <canvas id="ordersTrend" height="220"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-3">
            <div class="dash-panel">
                <div class="dash-panel-head">
                    <h6>{{ translate('Order Status') }}</h6>
                </div>
                <div class="dash-panel-body">
                    <canvas id="orderStatusChart" height="220"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- =================== Products + Sellers donuts =================== --}}
    <div class="row gutters-10 mb-2">
        <div class="col-lg-6 mb-3">
            <div class="dash-panel">
                <div class="dash-panel-head"><h6>{{ translate('Products') }}</h6></div>
                <div class="dash-panel-body"><canvas id="pie-1" height="170"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6 mb-3">
            <div class="dash-panel">
                <div class="dash-panel-head"><h6>{{ translate('Sellers') }}</h6></div>
                <div class="dash-panel-body"><canvas id="pie-2" height="170"></canvas></div>
            </div>
        </div>
    </div>

    {{-- =================== Category bars (top 8) =================== --}}
    <div class="row gutters-10 mb-2">
        <div class="col-md-6 mb-3">
            <div class="dash-panel">
                <div class="dash-panel-head">
                    <h6>{{ translate('Category wise product sale') }}</h6>
                    <span class="pill">{{ translate('Top 8') }}</span>
                </div>
                <div class="dash-panel-body"><canvas id="graph-1" height="240"></canvas></div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="dash-panel">
                <div class="dash-panel-head">
                    <h6>{{ translate('Category wise product stock') }}</h6>
                    <span class="pill">{{ translate('Top 8') }}</span>
                </div>
                <div class="dash-panel-body"><canvas id="graph-2" height="240"></canvas></div>
            </div>
        </div>
    </div>

    {{-- =================== Recent orders + Low stock =================== --}}
    <div class="row gutters-10 mb-2">
        <div class="col-lg-7 mb-3">
            <div class="dash-panel">
                <div class="dash-panel-head">
                    <h6>{{ translate('Recent Orders') }}</h6>
                    <a href="{{ route('all_orders.index') }}" class="pill">{{ translate('View all') }}</a>
                </div>
                <div class="dash-panel-body" style="overflow-x:auto;">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>{{ translate('Order') }}</th>
                                <th>{{ translate('Customer') }}</th>
                                <th>{{ translate('Amount') }}</th>
                                <th>{{ translate('Status') }}</th>
                                <th>{{ translate('Date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recent_orders as $order)
                                <tr>
                                    <td class="fw-600">{{ $order->code }}</td>
                                    <td>{{ $order->user->name ?? translate('Guest') }}</td>
                                    <td class="fw-600">{{ single_price($order->grand_total) }}</td>
                                    <td><span class="dash-badge b-{{ $order->delivery_status }}">{{ translate(ucwords(str_replace('_',' ',$order->delivery_status))) }}</span></td>
                                    <td>{{ date('d M Y', strtotime($order->created_at)) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="dash-empty">{{ translate('No orders yet') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5 mb-3">
            <div class="dash-panel">
                <div class="dash-panel-head">
                    <h6>{{ translate('Low Stock Products') }}</h6>
                    <span class="pill">{{ translate('Qty') }} &le; 10</span>
                </div>
                <div class="dash-panel-body">
                    @forelse ($low_stock_products as $product)
                        <div class="dash-stock-item">
                            <img src="{{ product_image($product) }}"
                                 onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';"
                                 alt="{{ $product->getTranslation('name') }}">
                            <div class="flex-grow-1">
                                <p class="nm text-truncate-2"><a href="{{ route('product', $product->slug) }}">{{ $product->getTranslation('name') }}</a></p>
                            </div>
                            <span class="qty-badge {{ $product->vendor_stock <= 3 ? 'qty-low' : 'qty-warn' }}">{{ $product->vendor_stock }} {{ translate('left') }}</span>
                        </div>
                    @empty
                        <div class="dash-empty">{{ translate('No low stock products') }}</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- =================== Top products =================== --}}
    <div class="dash-panel mb-2">
        <div class="dash-panel-head">
            <h6>{{ translate('Top Selling Products') }}</h6>
            <span class="pill">{{ translate('Top 6') }}</span>
        </div>
        <div class="dash-panel-body">
            <div class="row gutters-10">
                @foreach (filter_products(\App\Models\Product::orderBy('id', 'desc'))->limit(6)->get() as $key => $product)
                    <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-3">
                        <div class="dash-prod">
                            <a href="{{ route('product', $product->slug) }}" class="thumb">
                                <span class="rank">{{ $key + 1 }}</span>
                                <img class="lazyload"
                                     src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                     data-src="{{ product_image($product) }}"
                                     alt="{{ $product->getTranslation('name') }}"
                                     onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                            </a>
                            <div class="meta">
                                <div class="price">
                                    @if(home_base_price($product) != home_discounted_base_price($product))
                                        <del class="fw-400 opacity-50 fs-12 mr-1">{{ home_base_price($product) }}</del>
                                    @endif
                                    {{ home_discounted_base_price($product) }}
                                </div>
                                <h3 class="pname text-truncate-2">
                                    <a href="{{ route('product', $product->slug) }}" class="text-reset">{{ $product->getTranslation('name') }}</a>
                                </h3>
                                <div class="sold"><i class="las la-fire text-warning"></i> {{ $product->num_of_sale }} {{ translate('sold') }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</div>
@endcan

@endsection
@section('script')
<script type="text/javascript">
    // ---------- Orders & Revenue trend ----------
    AIZ.plugins.chart('#ordersTrend', {
        type: 'line',
        data: {
            labels: @json($monthly_data['labels']),
            datasets: [
                {
                    label: '{{ translate('Revenue') }}',
                    data: @json($monthly_data['revenue']),
                    yAxisID: 'y-rev',
                    backgroundColor: 'rgba(44,74,124,0.12)',
                    borderColor: 'rgba(44,74,124,1)',
                    borderWidth: 2,
                    pointRadius: 3,
                    pointBackgroundColor: 'rgba(44,74,124,1)',
                    fill: true,
                    lineTension: 0.35
                },
                {
                    label: '{{ translate('Orders') }}',
                    data: @json($monthly_data['orders']),
                    yAxisID: 'y-ord',
                    backgroundColor: 'rgba(63,169,245,0)',
                    borderColor: 'rgba(63,169,245,1)',
                    borderWidth: 2,
                    pointRadius: 3,
                    pointBackgroundColor: 'rgba(63,169,245,1)',
                    fill: false,
                    lineTension: 0.35
                }
            ]
        },
        options: {
            maintainAspectRatio: false,
            legend: { labels: { fontFamily: 'Poppins', boxWidth: 10, usePointStyle: true }, position: 'top' },
            scales: {
                yAxes: [
                    { id: 'y-rev', position: 'left',  gridLines: { color: '#f2f3f8', zeroLineColor: '#f2f3f8' }, ticks: { fontColor: '#8b8b8b', fontFamily: 'Poppins', fontSize: 10, beginAtZero: true } },
                    { id: 'y-ord', position: 'right', gridLines: { drawOnChartArea: false }, ticks: { fontColor: '#8b8b8b', fontFamily: 'Poppins', fontSize: 10, beginAtZero: true } }
                ],
                xAxes: [{ gridLines: { display: false }, ticks: { fontColor: '#8b8b8b', fontFamily: 'Poppins', fontSize: 10 } }]
            }
        }
    });

    // ---------- Order status doughnut ----------
    AIZ.plugins.chart('#orderStatusChart', {
        type: 'doughnut',
        data: {
            labels: ['{{ translate('Pending') }}', '{{ translate('Confirmed') }}', '{{ translate('On the way') }}', '{{ translate('Delivered') }}', '{{ translate('Cancelled') }}'],
            datasets: [{
                data: [{{ $order_status['pending'] }}, {{ $order_status['confirmed'] }}, {{ $order_status['on_the_way'] }}, {{ $order_status['delivered'] }}, {{ $order_status['cancelled'] }}],
                backgroundColor: ['#ffc107', '#2c4a7c', '#7c5cff', '#23c4a0', '#fd5d7d']
            }]
        },
        options: {
            maintainAspectRatio: false,
            cutoutPercentage: 68,
            legend: { labels: { fontFamily: 'Poppins', boxWidth: 10, usePointStyle: true }, onClick: function () { return ''; }, position: 'bottom' }
        }
    });

    // ---------- Products doughnut ----------
    AIZ.plugins.chart('#pie-1', {
        type: 'doughnut',
        data: {
            labels: ['{{translate('Total products')}}', '{{translate('In stock')}}', '{{translate('Out of stock')}}'],
            datasets: [{
                data: [
                    {{ $product_stats['total'] }},
                    {{ $product_stats['in_stock'] }},
                    {{ $product_stats['out_of_stock'] }}
                ],
                backgroundColor: ['#2c4a7c', '#23c4a0', '#3fa9f5']
            }]
        },
        options: {
            maintainAspectRatio: false,
            cutoutPercentage: 68,
            legend: { labels: { fontFamily: 'Poppins', boxWidth: 10, usePointStyle: true }, onClick: function () { return ''; }, position: 'bottom' }
        }
    });

    // ---------- Sellers doughnut ----------
    AIZ.plugins.chart('#pie-2', {
        type: 'doughnut',
        data: {
            labels: ['{{translate('Total sellers')}}', '{{translate('Total approved sellers')}}', '{{translate('Total pending sellers')}}'],
            datasets: [{
                data: [
                    {{ \App\Models\Shop::count() }},
                    {{ \App\Models\Shop::where('verification_status', 1)->count() }},
                    {{ \App\Models\Shop::where('verification_status', 0)->count() }}
                ],
                backgroundColor: ['#2c4a7c', '#23c4a0', '#fd5d7d']
            }]
        },
        options: {
            maintainAspectRatio: false,
            cutoutPercentage: 68,
            legend: { labels: { fontFamily: 'Poppins', boxWidth: 10, usePointStyle: true }, onClick: function () { return ''; }, position: 'bottom' }
        }
    });

    // ---------- Category wise sale (horizontal) ----------
    AIZ.plugins.chart('#graph-1', {
        type: 'horizontalBar',
        data: {
            labels: @json($top_sale_categories->pluck('name')),
            datasets: [{
                label: '{{ translate('Number of sale') }}',
                data: @json($top_sale_categories->pluck('sale')),
                backgroundColor: 'rgba(44,74,124,0.85)',
                borderColor: 'rgba(44,74,124,1)',
                borderWidth: 1,
                barThickness: 16
            }]
        },
        options: {
            maintainAspectRatio: false,
            legend: { display: false },
            scales: {
                xAxes: [{ gridLines: { color: '#f2f3f8' }, ticks: { fontColor: '#8b8b8b', fontFamily: 'Poppins', fontSize: 10, beginAtZero: true } }],
                yAxes: [{ gridLines: { display: false }, ticks: { fontColor: '#8b8b8b', fontFamily: 'Poppins', fontSize: 10 } }]
            }
        }
    });

    // ---------- Category wise stock (horizontal) ----------
    AIZ.plugins.chart('#graph-2', {
        type: 'horizontalBar',
        data: {
            labels: @json($top_stock_categories->pluck('name')),
            datasets: [{
                label: '{{ translate('Number of Stock') }}',
                data: @json($top_stock_categories->pluck('qty')),
                backgroundColor: 'rgba(35,196,160,0.85)',
                borderColor: 'rgba(35,196,160,1)',
                borderWidth: 1,
                barThickness: 16
            }]
        },
        options: {
            maintainAspectRatio: false,
            legend: { display: false },
            scales: {
                xAxes: [{ gridLines: { color: '#f2f3f8' }, ticks: { fontColor: '#8b8b8b', fontFamily: 'Poppins', fontSize: 10, beginAtZero: true } }],
                yAxes: [{ gridLines: { display: false }, ticks: { fontColor: '#8b8b8b', fontFamily: 'Poppins', fontSize: 10 } }]
            }
        }
    });
</script>
@endsection
