@extends('backend.layouts.app')

@section('content')

    @php
        $delivery_status = $order->delivery_status;
        $payment_status = $order->payment_status;
        $admin_user_id = App\Models\User::where('user_type', 'admin')->first()->id;
        $removedXML = '<?xml version="1.0" encoding="UTF-8"?>';
    @endphp

    @section('page_actions')
        <a href="{{ route('invoice.download', $order->id) }}" class="btn btn-sm btn-soft-primary">
            <i class="las la-print"></i> {{ translate('Download Invoice') }}
        </a>
    @endsection

    @include('backend.inc.page_header', [
        'title'  => translate('Order Details'),
        'crumbs' => [
            translate('Orders') => null,
            translate('All Orders') => route('all_orders.index'),
        ],
    ])

    <div class="row gutters-10">

        {{-- ===================== Left: items and totals ===================== --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{ translate('Order Items') }}</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table-bordered aiz-table invoice-summary table">
                            <thead>
                                <tr class="bg-trans-dark">
                                    <th data-breakpoints="lg" class="min-col">#</th>
                                    <th width="10%">{{ translate('Photo') }}</th>
                                    <th class="text-uppercase">{{ translate('Description') }}</th>
                                    <th data-breakpoints="lg" class="text-uppercase">{{ translate('Delivery Type') }}</th>
                                    <th data-breakpoints="lg" class="min-col text-uppercase text-center">
                                        {{ translate('Qty') }}
                                    </th>
                                    <th data-breakpoints="lg" class="min-col text-uppercase text-center">
                                        {{ translate('Price') }}</th>
                                    <th data-breakpoints="lg" class="min-col text-uppercase text-right">
                                        {{ translate('Total') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->orderDetails as $key => $orderDetail)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            @if ($orderDetail->product != null && $orderDetail->product->auction_product == 0)
                                                <a href="{{ route('product', $orderDetail->product->slug) }}" target="_blank">
                                                    <img height="50" src="{{ product_image($orderDetail->product) }}">
                                                </a>
                                            @elseif ($orderDetail->product != null && $orderDetail->product->auction_product == 1)
                                                <a href="{{ route('auction-product', $orderDetail->product->slug) }}" target="_blank">
                                                    <img height="50" src="{{ product_image($orderDetail->product) }}">
                                                </a>
                                            @else
                                                <strong>{{ translate('N/A') }}</strong>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($orderDetail->product != null && $orderDetail->product->auction_product == 0)
                                                <strong>
                                                    <a href="{{ route('product', $orderDetail->product->slug) }}" target="_blank"
                                                        class="text-muted">
                                                        {{ $orderDetail->product->getTranslation('name') }}
                                                    </a>
                                                </strong>
                                                <small>
                                                    {{ $orderDetail->variation }}
                                                </small>
                                                <br>
                                                <small>
                                                    @if($orderDetail->product)
                                                        {{translate('SKU')}}: {{ $orderDetail->product->line . ' - ' . $orderDetail->product->part }}
                                                    @endif
                                                </small>
                                            @elseif ($orderDetail->product != null && $orderDetail->product->auction_product == 1)
                                                <strong>
                                                    <a href="{{ route('auction-product', $orderDetail->product->slug) }}" target="_blank"
                                                        class="text-muted">
                                                        {{ $orderDetail->product->getTranslation('name') }}
                                                    </a>
                                                </strong>
                                            @else
                                                <strong>{{ translate('Product Unavailable') }}</strong>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($order->shipping_type != null && $order->shipping_type == 'home_delivery')
                                                {{ translate('Home Delivery') }}
                                            @elseif ($order->shipping_type == 'pickup_point')
                                                @if ($order->pickup_point != null)
                                                    {{ $order->pickup_point->getTranslation('name') }}
                                                    ({{ translate('Pickup Point') }})
                                                @else
                                                    {{ translate('Pickup Point') }}
                                                @endif
                                            @elseif($order->shipping_type == 'carrier')
                                                @if ($order->carrier != null)
                                                    {{ $order->carrier->name }} ({{ translate('Carrier') }})
                                                    <br>
                                                    {{ translate('Transit Time').' - '.$order->carrier->transit_time }}
                                                @else
                                                    {{ translate('Carrier') }}
                                                @endif
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            {{ $orderDetail->quantity }}
                                        </td>
                                        <td class="text-center">
                                            {{ single_price($orderDetail->price / $orderDetail->quantity) }}
                                        </td>
                                        <td class="text-center">
                                            {{ single_price($orderDetail->price) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Totals --}}
                    <div class="ap-order-totals ml-auto">
                        <table class="table mb-0">
                            <tbody>
                                <tr>
                                    <td>
                                        <strong class="text-muted">{{ translate('Sub Total') }} :</strong>
                                    </td>
                                    <td class="text-right">
                                        {{ single_price($order->orderDetails->sum('price')) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong class="text-muted">{{ translate('Tax') }} :</strong>
                                    </td>
                                    <td class="text-right">
                                        {{ single_price($order->orderDetails->sum('tax')) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong class="text-muted">{{ translate('Shipping') }} :</strong>
                                    </td>
                                    <td class="text-right">
                                        {{ single_price($order->orderDetails->sum('shipping_cost')) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong class="text-muted">{{ translate('Coupon') }} :</strong>
                                    </td>
                                    <td class="text-right">
                                        {{ single_price($order->coupon_discount) }}
                                    </td>
                                </tr>
                                <tr class="ap-order-grand">
                                    <td>
                                        <strong class="text-muted">{{ translate('TOTAL') }} :</strong>
                                    </td>
                                    <td class="text-right text-muted h5 mb-0">
                                        {{ single_price($order->grand_total) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= Right: management, customer, summary ================= --}}
        <div class="col-lg-4">

            {{-- Order management. The IDs below are bound by the script block at
                 the foot of this file — they must not be renamed. --}}
            @if ($order->seller_id == $admin_user_id || $order->seller_id === null || get_setting('product_manage_by_admin') == 1)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 h6">{{ translate('Order Management') }}</h5>
                    </div>
                    <div class="card-body">
                        @if (addon_is_activated('delivery_boy'))
                            <div class="form-group">
                                <label for="assign_deliver_boy">{{ translate('Assign Deliver Boy') }}</label>
                                @if (($delivery_status == 'pending' || $delivery_status == 'confirmed' || $delivery_status == 'picked_up') && auth()->user()->can('assign_delivery_boy_for_orders'))
                                    <select class="form-control aiz-selectpicker" data-live-search="true"
                                        data-minimum-results-for-search="Infinity" id="assign_deliver_boy">
                                        <option value="">{{ translate('Select Delivery Boy') }}</option>
                                        @foreach ($delivery_boys as $delivery_boy)
                                            <option value="{{ $delivery_boy->id }}"
                                                @if ($order->assign_delivery_boy == $delivery_boy->id) selected @endif>
                                                {{ $delivery_boy->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text" class="form-control" value="{{ optional($order->delivery_boy)->name }}"
                                        disabled>
                                @endif
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="update_payment_status">{{ translate('Payment Status') }}</label>
                            @if (auth()->user()->can('update_order_payment_status'))
                                <select class="form-control aiz-selectpicker" data-minimum-results-for-search="Infinity"
                                    id="update_payment_status">
                                    <option value="unpaid" @if ($payment_status == 'unpaid') selected @endif>
                                        {{ translate('Unpaid') }}
                                    </option>
                                    <option value="paid" @if ($payment_status == 'paid') selected @endif>
                                        {{ translate('Paid') }}
                                    </option>
                                </select>
                            @else
                                <input type="text" class="form-control" value="{{ $payment_status }}" disabled>
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="update_delivery_status">{{ translate('Delivery Status') }}</label>
                            @if (auth()->user()->can('update_order_delivery_status') && $delivery_status != 'delivered' && $delivery_status != 'cancelled')
                                <select class="form-control aiz-selectpicker" data-minimum-results-for-search="Infinity"
                                    id="update_delivery_status">
                                    <option value="pending" @if ($delivery_status == 'pending') selected @endif>
                                        {{ translate('Pending') }}
                                    </option>
                                    <option value="confirmed" @if ($delivery_status == 'confirmed') selected @endif>
                                        {{ translate('Confirmed') }}
                                    </option>
                                    <option value="picked_up" @if ($delivery_status == 'picked_up') selected @endif>
                                        {{ translate('Picked Up') }}
                                    </option>
                                    <option value="on_the_way" @if ($delivery_status == 'on_the_way') selected @endif>
                                        {{ translate('On The Way') }}
                                    </option>
                                    <option value="delivered" @if ($delivery_status == 'delivered') selected @endif>
                                        {{ translate('Delivered') }}
                                    </option>
                                    <option value="cancelled" @if ($delivery_status == 'cancelled') selected @endif>
                                        {{ translate('Cancel') }}
                                    </option>
                                </select>
                            @else
                                <input type="text" class="form-control" value="{{ $delivery_status }}" disabled>
                            @endif
                        </div>

                        <div class="form-group mb-0">
                            <label for="update_tracking_code">
                                {{ translate('Tracking Code (optional)') }}
                            </label>
                            <input type="text" class="form-control" id="update_tracking_code"
                                value="{{ $order->tracking_code }}">
                        </div>
                    </div>
                </div>
            @endif

            {{-- Summary --}}
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{ translate('Summary') }}</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm mb-3 w-100">
                        <tbody>
                            <tr>
                                <td class="text-main text-bold pl-0">{{ translate('Order #') }}</td>
                                <td class="text-info text-bold text-right pr-0"> {{ $order->code }}</td>
                            </tr>
                            <tr>
                                <td class="text-main text-bold pl-0">{{ translate('Order Status') }}</td>
                                <td class="text-right pr-0">
                                    @if ($delivery_status == 'delivered')
                                        <span class="badge badge-inline badge-success">
                                            {{ translate(ucfirst(str_replace('_', ' ', $delivery_status))) }}
                                        </span>
                                    @else
                                        <span class="badge badge-inline badge-info">
                                            {{ translate(ucfirst(str_replace('_', ' ', $delivery_status))) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-main text-bold pl-0">{{ translate('Order Date') }} </td>
                                <td class="text-right pr-0">{{ date('d-m-Y h:i A', $order->date) }}</td>
                            </tr>
                            <tr>
                                <td class="text-main text-bold pl-0">
                                    {{ translate('Total amount') }}
                                </td>
                                <td class="text-right pr-0">
                                    {{ single_price($order->grand_total) }}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-main text-bold pl-0">{{ translate('Payment method') }}</td>
                                <td class="text-right pr-0">
                                    {{ translate(ucfirst(str_replace('_', ' ', $order->payment_type))) }}</td>
                            </tr>
                            <tr>
                                <td class="text-main text-bold pl-0">{{ translate('Additional Info') }}</td>
                                <td class="text-right pr-0">{{ $order->additional_info }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="text-center">
                        {!! str_replace($removedXML, '', QrCode::size(100)->generate($order->code)) !!}
                    </div>
                </div>
            </div>

            {{-- Customer and shipping --}}
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{ translate('Customer') }}</h5>
                </div>
                <div class="card-body">
                    @if ($order->user != null)
                        <div class="d-flex align-items-center mb-3">
                            <span class="mr-2" style="width:44px;height:44px;border-radius:50%;overflow:hidden;display:inline-block;flex:0 0 44px;">
                                @if ($order->user->avatar_original != null)
                                    <img src="{{ uploaded_asset($order->user->avatar_original) }}" style="width:100%;height:100%;object-fit:cover;" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}';">
                                @else
                                    <span class="d-flex align-items-center justify-content-center h-100 w-100 text-white fw-700" style="background: {{ name_to_color($order->user->name) }};">{{ name_initial($order->user->name) }}</span>
                                @endif
                            </span>
                            <div class="lh-sm">
                                <strong class="text-main d-block">{{ $order->user->name }}</strong>
                                <span class="text-muted fs-12">{{ $order->user->email }}</span>
                            </div>
                        </div>
                    @endif

                    @if(json_decode($order->shipping_address))
                        <address class="mb-0">
                            <strong class="text-main">
                                {{ json_decode($order->shipping_address)->name }}
                            </strong><br>
                            {{ json_decode($order->shipping_address)->email }}<br>
                            {{ json_decode($order->shipping_address)->phone }}<br>
                            {{ json_decode($order->shipping_address)->address }}, {{ json_decode($order->shipping_address)->city }}, @if(isset(json_decode($order->shipping_address)->state)) {{ json_decode($order->shipping_address)->state }} - @endif {{ json_decode($order->shipping_address)->postal_code }}<br>
                            {{ json_decode($order->shipping_address)->country }}
                        </address>
                    @else
                        <address class="mb-0">
                            <strong class="text-main">
                                {{ $order->user->name }}
                            </strong><br>
                            {{ $order->user->email }}<br>
                            {{ $order->user->phone }}<br>
                        </address>
                    @endif

                    @if ($order->manual_payment && is_array(json_decode($order->manual_payment_data, true)))
                        <hr>
                        <strong class="text-main">{{ translate('Payment Information') }}</strong><br>
                        {{ translate('Name') }}: {{ json_decode($order->manual_payment_data)->name }},
                        {{ translate('Amount') }}:
                        {{ single_price(json_decode($order->manual_payment_data)->amount) }},
                        {{ translate('TRX ID') }}: {{ json_decode($order->manual_payment_data)->trx_id }}
                        <br>
                        <a href="{{ uploaded_asset(json_decode($order->manual_payment_data)->photo) }}" target="_blank">
                            <img src="{{ uploaded_asset(json_decode($order->manual_payment_data)->photo) }}" alt=""
                                height="100">
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $('#assign_deliver_boy').on('change', function() {
            var order_id = {{ $order->id }};
            var delivery_boy = $('#assign_deliver_boy').val();
            $.post('{{ route('orders.delivery-boy-assign') }}', {
                _token: '{{ @csrf_token() }}',
                order_id: order_id,
                delivery_boy: delivery_boy
            }, function(data) {
                AIZ.plugins.notify('success', '{{ translate('Delivery boy has been assigned') }}');
            });
        });
        $('#update_delivery_status').on('change', function() {
            var order_id = {{ $order->id }};
            var status = $('#update_delivery_status').val();
            $.post('{{ route('orders.update_delivery_status') }}', {
                _token: '{{ @csrf_token() }}',
                order_id: order_id,
                status: status
            }, function(data) {
                AIZ.plugins.notify('success', '{{ translate('Delivery status has been updated') }}');
            });
        });
        $('#update_payment_status').on('change', function() {
            var order_id = {{ $order->id }};
            var status = $('#update_payment_status').val();
            $.post('{{ route('orders.update_payment_status') }}', {
                _token: '{{ @csrf_token() }}',
                order_id: order_id,
                status: status
            }, function(data) {
                AIZ.plugins.notify('success', '{{ translate('Payment status has been updated') }}');
            });
        });
        $('#update_tracking_code').on('change', function() {
            var order_id = {{ $order->id }};
            var tracking_code = $('#update_tracking_code').val();
            $.post('{{ route('orders.update_tracking_code') }}', {
                _token: '{{ @csrf_token() }}',
                order_id: order_id,
                tracking_code: tracking_code
            }, function(data) {
                AIZ.plugins.notify('success', '{{ translate('Order tracking code has been updated') }}');
            });
        });
    </script>
@endsection
