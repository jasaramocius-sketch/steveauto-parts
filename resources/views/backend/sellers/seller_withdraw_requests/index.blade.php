@extends('backend.layouts.app')

@section('content')

@include('backend.inc.page_header', [
    'title'  => translate('Payout Requests'),
    'crumbs' => [
        translate('People')  => null,
        translate('Sellers') => route('sellers.index'),
    ],
])

<div class="row gutters-10 mb-3">
    <div class="col-md-4 mb-2">
        <a href="{{ route('withdraw_requests_all', ['status' => 'pending']) }}" class="ap-kpi k-amber">
            <span class="ap-kpi-icon"><i class="las la-hourglass-half"></i></span>
            <div><div class="ap-kpi-label">{{ translate('Pending Requests') }}</div><div class="ap-kpi-value">{{ $counts['pending'] }}</div></div>
        </a>
    </div>
    <div class="col-md-4 mb-2">
        <div class="ap-kpi k-red">
            <span class="ap-kpi-icon"><i class="las la-wallet"></i></span>
            <div><div class="ap-kpi-label">{{ translate('Pending Amount') }}</div><div class="ap-kpi-value">{{ single_price($counts['pending_amount']) }}</div></div>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <a href="{{ route('withdraw_requests_all', ['status' => 'paid']) }}" class="ap-kpi k-green">
            <span class="ap-kpi-icon"><i class="las la-check-circle"></i></span>
            <div><div class="ap-kpi-label">{{ translate('Paid Requests') }}</div><div class="ap-kpi-value">{{ $counts['paid'] }}</div></div>
        </a>
    </div>
</div>

<div class="card">
    <form action="" method="GET">
        <div class="card-header">
            <div class="row gutters-5 w-100 align-items-center">
                <div class="col-lg mb-2 mb-lg-0">
                    <nav class="ap-tabs">
                        @foreach (['' => [translate('All'), $counts['all']], 'pending' => [translate('Pending'), $counts['pending']], 'paid' => [translate('Paid'), $counts['paid']]] as $key => [$label, $count])
                            <a href="{{ route('withdraw_requests_all', array_filter(['status' => $key, 'search' => $sort_search])) }}" class="{{ (string) $status === (string) $key ? 'active' : '' }}">
                                {{ $label }} <span class="count">{{ $count }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>
                <div class="col-lg-4 col-md-8">
                    @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="search" value="{{ $sort_search }}" placeholder="{{ translate('Search seller or shop') }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit"><i class="las la-search"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th data-breakpoints="lg">#</th>
                    <th>{{ translate('Date') }}</th>
                    <th>{{ translate('Seller') }}</th>
                    <th>{{ translate('Requested') }}</th>
                    <th data-breakpoints="lg">{{ translate('Current Due') }}</th>
                    <th data-breakpoints="lg">{{ translate('Message') }}</th>
                    <th data-breakpoints="md">{{ translate('Status') }}</th>
                    <th class="text-right">{{ translate('Options') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($seller_withdraw_requests as $key => $wr)
                    @php
                        $user = $wr->user;
                        $shop = optional($user)->shop;
                    @endphp
                    <tr>
                        <td>{{ ($key + 1) + ($seller_withdraw_requests->currentPage() - 1) * $seller_withdraw_requests->perPage() }}</td>
                        <td class="text-nowrap">{{ $wr->created_at->format('d M Y') }}<span class="d-block fs-11 text-muted">{{ $wr->created_at->format('h:i A') }}</span></td>
                        <td>
                            @if ($user)
                                @if ($shop && !$user->is_deleted)
                                    <a href="{{ route('sellers.show', $shop->id) }}" class="ap-entity-title">{{ $shop->name }}</a>
                                @else
                                    <span class="ap-entity-title">{{ optional($shop)->name ?: $user->name }}</span>
                                @endif
                                <span class="ap-entity-sub">{{ $user->name }}@if ($user->is_deleted) · {{ translate('deleted') }}@endif</span>
                            @else
                                <span class="text-muted">{{ translate('Unknown seller') }}</span>
                            @endif
                        </td>
                        <td class="fw-600">{{ single_price($wr->amount) }}</td>
                        <td>
                            @if ($shop)
                                {{ single_price($shop->admin_to_pay) }}
                                @if ($wr->status != 1 && $wr->amount > $shop->admin_to_pay)
                                    <span class="d-block fs-11 text-danger">{{ translate('Less than requested') }}</span>
                                @endif
                            @else
                                —
                            @endif
                        </td>
                        <td class="text-muted">{{ \Illuminate\Support\Str::limit($wr->message, 50) ?: '—' }}</td>
                        <td>
                            @if ($wr->status == 1)
                                <span class="badge badge-inline badge-success">{{ translate('Paid') }}</span>
                            @else
                                <span class="badge badge-inline badge-warning">{{ translate('Pending') }}</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @can('pay_to_seller')
                                @if ($wr->status != 1 && $shop && $shop->admin_to_pay > 0 && !$user->is_deleted)
                                    <a onclick="show_seller_payment_modal('{{ $wr->id }}');" class="btn btn-soft-success btn-icon btn-circle btn-sm" href="javascript:void(0);" title="{{ translate('Pay Now') }}">
                                        <i class="las la-money-bill"></i>
                                    </a>
                                @endif
                            @endcan
                            @if ($wr->message)
                                <a onclick="show_message_modal('{{ $wr->id }}');" class="btn btn-soft-info btn-icon btn-circle btn-sm" href="javascript:void(0);" title="{{ translate('View Message') }}">
                                    <i class="las la-comment"></i>
                                </a>
                            @endif
                            @can('seller_payment_history')
                                @if ($user)
                                    <a href="{{ route('sellers.payment_history', encrypt($user->id)) }}" class="btn btn-soft-primary btn-icon btn-circle btn-sm" title="{{ translate('Payment History') }}">
                                        <i class="las la-history"></i>
                                    </a>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    @include('backend.inc.empty_state', ['colspan' => 8, 'heading' => translate('No payout requests'), 'icon' => 'las la-inbox'])
                @endforelse
            </tbody>
        </table>
        <div class="aiz-pagination">
            {{ $seller_withdraw_requests->appends(request()->input())->links() }}
        </div>
    </div>
</div>

@endsection

@section('modal')
    <div class="modal fade" id="payment_modal">
        <div class="modal-dialog">
            <div class="modal-content" id="payment-modal-content"></div>
        </div>
    </div>
    <div class="modal fade" id="message_modal">
        <div class="modal-dialog">
            <div class="modal-content" id="message-modal-content"></div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        function show_seller_payment_modal(seller_withdraw_request_id) {
            $.post('{{ route('withdraw_request.payment_modal') }}', {_token: '{{ csrf_token() }}', seller_withdraw_request_id: seller_withdraw_request_id}, function (data) {
                $('#payment-modal-content').html(data);
                $('#payment_modal').modal('show', {backdrop: 'static'});
            });
        }

        function show_message_modal(id) {
            $.post('{{ route('withdraw_request.message_modal') }}', {_token: '{{ csrf_token() }}', id: id}, function (data) {
                $('#message-modal-content').html(data);
                $('#message_modal').modal('show', {backdrop: 'static'});
            });
        }
    </script>
@endsection
