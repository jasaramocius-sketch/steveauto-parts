@extends('frontend.layouts.user_panel')

@section('panel_content')

    @php
        $user_id = Auth::user()->id;
        $expenditure = \App\Models\Order::where('user_id', $user_id)->where('payment_status', 'paid')->sum('grand_total');
        $cart = \App\Models\Cart::where('user_id', $user_id)->get();
        $cart_count = count($cart);
        $wishlist_count = count(Auth::user()->wishlists);
        $orders = \App\Models\Order::where('user_id', $user_id)->get();
        $orders_count = $orders->count();
        $total_products_ordered = 0;
        foreach ($orders as $order) {
            $total_products_ordered += count($order->orderDetails);
        }
    @endphp

    <!-- ===== Hero / Welcome banner ===== -->
    <div class="dash-hero mb-4">
        <div class="dash-hero__glow dash-hero__glow--1"></div>
        <div class="dash-hero__glow dash-hero__glow--2"></div>
        <div class="dash-hero__grid"></div>
        <div class="dash-hero__inner">
            <div class="dash-hero__welcome">
                <span class="dash-hero__hi">{{ translate('Hello') }},</span>
                <h1 class="dash-hero__name">{{ Auth::user()->name }}</h1>
                <p class="dash-hero__sub">{{ translate('Here is what is happening with your account today.') }}</p>
            </div>
            <div class="dash-hero__spend">
                <div class="dash-hero__spend-ico">
                    <i class="las la-wallet"></i>
                </div>
                <div>
                    <span class="dash-hero__spend-label">{{ translate('Total Expenditure') }}</span>
                    <div class="dash-hero__spend-value">{{ single_price($expenditure) }}</div>
                    <a href="{{ route('purchase_history.index') }}" class="dash-hero__spend-link">
                        {{ translate('View Order History') }}
                        <i class="las la-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== Wallet + Club point ===== -->
    @if (get_setting('wallet_system') == 1 || addon_is_activated('club_point'))
    <div class="row gutters-16 mb-1">
        @if (get_setting('wallet_system') == 1)
        @php
            $last_recharge = \App\Models\Wallet::where('user_id', $user_id)->orderBy('id', 'desc')->first();
        @endphp
        <div class="@if(addon_is_activated('club_point')) col-lg-8 @else col-12 @endif mb-4">
            <div class="dash-wallet">
                <div class="dash-wallet__left">
                    <span class="dash-wallet__label">{{ translate('Wallet Balance') }}</span>
                    <h2 class="dash-wallet__balance">{{ single_price(Auth::user()->balance) }}</h2>
                    <div class="dash-wallet__meta">
                        <span>{{ translate('Last Recharge') }}</span>
                        <strong>{{ $last_recharge ? single_price($last_recharge->amount) : single_price(0) }}</strong>
                        @if($last_recharge)
                            <em>· {{ date('d M Y', strtotime($last_recharge->created_at)) }}</em>
                        @endif
                    </div>
                </div>
                <button class="dash-wallet__btn" onclick="show_wallet_modal()">
                    <i class="las la-plus"></i> {{ translate('Recharge Wallet') }}
                </button>
            </div>
        </div>
        @endif

        @if (addon_is_activated('club_point'))
        @php
            $club_points = \App\Models\ClubPoint::where('user_id', $user_id)->where('convert_status', 0)->sum('points');
        @endphp
        <div class="@if(get_setting('wallet_system') == 1) col-lg-4 @else col-12 @endif mb-4">
            <div class="dash-points">
                <div class="dash-points__ico"><i class="las la-gem"></i></div>
                <span class="dash-points__label">{{ translate('Total Club Points') }}</span>
                <h2 class="dash-points__value">{{ $club_points }}</h2>
                <a href="{{ route('earnng_point_for_user') }}" class="dash-points__link">
                    {{ translate('Convert Club Points') }} <i class="las la-arrow-right"></i>
                </a>
            </div>
        </div>
        @endif
    </div>
    @endif

    <!-- ===== Stat cards ===== -->
    <div class="row gutters-16">
        <!-- Cart -->
        <div class="col-xl-4 col-md-6 mb-4">
            <a href="{{ route('cart') }}" class="dash-stat dash-stat--cart">
                <div class="dash-stat__top">
                    <div class="dash-stat__ico"><i class="las la-shopping-cart"></i></div>
                    <i class="las la-angle-right dash-stat__go"></i>
                </div>
                <div class="dash-stat__num">{{ $cart_count > 0 ? sprintf("%02d", $cart_count) : '00' }}</div>
                <div class="dash-stat__label">{{ translate('Products in Cart') }}</div>
                <div class="dash-stat__bar"></div>
            </a>
        </div>

        <!-- Wishlist -->
        <div class="col-xl-4 col-md-6 mb-4">
            <a href="{{ route('wishlists.index') }}" class="dash-stat dash-stat--wish">
                <div class="dash-stat__top">
                    <div class="dash-stat__ico"><i class="las la-heart"></i></div>
                    <i class="las la-angle-right dash-stat__go"></i>
                </div>
                <div class="dash-stat__num">{{ $wishlist_count > 0 ? sprintf("%02d", $wishlist_count) : '00' }}</div>
                <div class="dash-stat__label">{{ translate('Products in Wishlist') }}</div>
                <div class="dash-stat__bar"></div>
            </a>
        </div>

        <!-- Orders -->
        <div class="col-xl-4 col-md-6 mb-4">
            <a href="{{ route('purchase_history.index') }}" class="dash-stat dash-stat--order">
                <div class="dash-stat__top">
                    <div class="dash-stat__ico"><i class="las la-box"></i></div>
                    <i class="las la-angle-right dash-stat__go"></i>
                </div>
                <div class="dash-stat__num">{{ $total_products_ordered > 0 ? sprintf("%02d", $total_products_ordered) : '00' }}</div>
                <div class="dash-stat__label">{{ translate('Total Products Ordered') }}</div>
                <div class="dash-stat__sub">{{ $orders_count }} {{ translate('orders placed') }}</div>
                <div class="dash-stat__bar"></div>
            </a>
        </div>
    </div>

    <style>
        /* ===== Dashboard – scoped modern theme ===== */
        .aiz-user-panel { background: transparent; }

        /* Hero */
        .dash-hero{
            position: relative;
            overflow: hidden;
            padding: 38px 40px;
            background: linear-gradient(120deg, var(--hov-primary) 0%, var(--primary) 55%, #ff6a4d 130%);
            box-shadow: 0 18px 40px -18px var(--soft-primary);
        }
        .dash-hero__grid{
            position:absolute; inset:0;
            background-image:
                linear-gradient(rgba(255,255,255,.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.06) 1px, transparent 1px);
            background-size: 34px 34px;
            mask-image: linear-gradient(90deg, #000 0%, transparent 70%);
            -webkit-mask-image: linear-gradient(90deg, #000 0%, transparent 70%);
        }
        .dash-hero__glow{ position:absolute; border-radius:50%; filter: blur(6px); opacity:.5; }
        .dash-hero__glow--1{ width:220px; height:220px; right:-40px; top:-70px; background: radial-gradient(circle, rgba(255,255,255,.35), transparent 65%); }
        .dash-hero__glow--2{ width:260px; height:260px; right:180px; bottom:-140px; background: radial-gradient(circle, rgba(255,180,150,.4), transparent 60%); }
        .dash-hero__inner{
            position:relative; z-index:2;
            display:flex; align-items:center; justify-content:space-between;
            flex-wrap:wrap; gap:24px;
        }
        .dash-hero__hi{ color: rgba(255,255,255,.85); font-size:15px; font-weight:500; letter-spacing:.3px; }
        .dash-hero__name{ color:#fff; font-size:32px; font-weight:800; margin:4px 0 6px; line-height:1.1; }
        .dash-hero__sub{ color: rgba(255,255,255,.78); font-size:14px; margin:0; max-width:420px; }
        .dash-hero__spend{
            display:flex; align-items:center; gap:16px;
            background: rgba(255,255,255,.12);
            border:1px solid rgba(255,255,255,.22);
            backdrop-filter: blur(6px);
            padding:18px 24px; min-width:250px;
        }
        .dash-hero__spend-ico{
            width:52px; height:52px; flex:0 0 52px;
            display:flex; align-items:center; justify-content:center;
            background: rgba(255,255,255,.9); color: var(--primary); font-size:26px;
        }
        .dash-hero__spend-label{ color: rgba(255,255,255,.8); font-size:13px; }
        .dash-hero__spend-value{ color:#fff; font-size:26px; font-weight:800; line-height:1.2; }
        .dash-hero__spend-link{ color:#fff; font-size:12.5px; font-weight:600; display:inline-flex; align-items:center; gap:6px; opacity:.9; transition:.2s; }
        .dash-hero__spend-link:hover{ opacity:1; gap:10px; color:#fff; }

        /* Wallet */
        .dash-wallet{
            height:100%;
            display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:18px;
            background:#fff; border:1px solid var(--soft-light);
            padding:26px 28px;
            box-shadow: 0 10px 30px -22px rgba(0,0,0,.35);
        }
        .dash-wallet__label{ font-size:13px; color: var(--gray); font-weight:500; }
        .dash-wallet__balance{ font-size:30px; font-weight:800; color: var(--dark); margin:6px 0 8px; }
        .dash-wallet__meta{ font-size:13px; color: var(--gray); }
        .dash-wallet__meta strong{ color: var(--dark); }
        .dash-wallet__meta em{ font-style:normal; color: var(--soft-white); }
        .dash-wallet__btn{
            border:none; cursor:pointer;
            background: linear-gradient(120deg, var(--primary), var(--hov-primary));
            color:#fff; font-weight:600; font-size:14px;
            padding:14px 26px;
            display:inline-flex; align-items:center; gap:8px;
            box-shadow: 0 12px 22px -12px var(--primary);
            transition: transform .2s, box-shadow .2s;
        }
        .dash-wallet__btn:hover{ transform: translateY(-2px); box-shadow: 0 16px 26px -12px var(--primary); }

        /* Club points */
        .dash-points{
            height:100%;
            background: linear-gradient(135deg, #ffb347 0%, #f3af3d 100%);
            padding:26px 28px; color:#fff;
            box-shadow: 0 12px 30px -18px #f3af3d;
        }
        .dash-points__ico{
            width:46px; height:46px; margin-bottom:14px;
            display:flex; align-items:center; justify-content:center;
            background: rgba(255,255,255,.25); font-size:24px;
        }
        .dash-points__label{ font-size:13px; opacity:.9; }
        .dash-points__value{ font-size:30px; font-weight:800; margin:4px 0 10px; color:#fff; }
        .dash-points__link{ color:#fff; font-size:12.5px; font-weight:600; display:inline-flex; align-items:center; gap:6px; opacity:.95; transition:.2s; }
        .dash-points__link:hover{ color:#fff; gap:10px; }

        /* Stat cards */
        .dash-stat{
            position:relative; display:block; height:100%;
            background:#fff; border:1px solid var(--soft-light);
            padding:24px 24px 26px;
            overflow:hidden;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }
        .dash-stat:hover{
            transform: translateY(-5px);
            box-shadow: 0 22px 38px -22px rgba(0,0,0,.4);
            border-color: transparent;
            text-decoration:none;
        }
        .dash-stat__top{ display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; }
        .dash-stat__ico{
            width:54px; height:54px;
            display:flex; align-items:center; justify-content:center; font-size:26px;
            transition: transform .25s ease;
        }
        .dash-stat:hover .dash-stat__ico{ transform: scale(1.08) rotate(-6deg); }
        .dash-stat__go{ color: var(--soft-white); font-size:16px; transition:.25s; }
        .dash-stat:hover .dash-stat__go{ transform: translateX(4px); }
        .dash-stat__num{ font-size:34px; font-weight:800; color: var(--dark); line-height:1; }
        .dash-stat__label{ font-size:14px; color: var(--gray); margin-top:6px; }
        .dash-stat__sub{ font-size:12px; color: var(--soft-white); margin-top:3px; }
        .dash-stat__bar{ position:absolute; left:0; bottom:0; height:4px; width:100%; transform: scaleX(0); transform-origin:left; transition: transform .3s ease; }
        .dash-stat:hover .dash-stat__bar{ transform: scaleX(1); }

        .dash-stat--cart  .dash-stat__ico{ background: var(--soft-primary); color: var(--primary); }
        .dash-stat--cart  .dash-stat__bar{ background: var(--primary); }
        .dash-stat--cart:hover .dash-stat__go{ color: var(--primary); }
        .dash-stat--wish  .dash-stat__ico{ background: rgba(52,144,243,.15); color:#3490f3; }
        .dash-stat--wish  .dash-stat__bar{ background:#3490f3; }
        .dash-stat--wish:hover .dash-stat__go{ color:#3490f3; }
        .dash-stat--order .dash-stat__ico{ background: rgba(133,181,103,.18); color:#5a9a3a; }
        .dash-stat--order .dash-stat__bar{ background:#85b567; }
        .dash-stat--order:hover .dash-stat__go{ color:#5a9a3a; }

        @media (max-width: 767px){
            .dash-hero{ padding:28px 24px; }
            .dash-hero__name{ font-size:26px; }
            .dash-hero__spend{ width:100%; }
        }
    </style>
@endsection

@section('modal')
    <!-- Wallet Recharge Modal -->
    @include('frontend.partials.wallet_modal')
    <script type="text/javascript">
        function show_wallet_modal() {
            $('#wallet_modal').modal('show');
        }
    </script>

    <!-- Address modal Modal -->
    @include('frontend.partials.address_modal')
@endsection

@section('script')
    @if (get_setting('google_map') == 1)
        @include('frontend.partials.google_map')
    @endif
@endsection
