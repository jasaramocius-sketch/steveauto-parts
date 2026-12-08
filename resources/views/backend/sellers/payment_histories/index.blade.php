@extends('backend.layouts.app')

@section('content')

@include('backend.inc.page_header', [
    'title'  => translate('Seller Payouts'),
    'crumbs' => [
        translate('People')  => null,
        translate('Sellers') => route('sellers.index'),
    ],
])

<div class="row gutters-10 mb-3">
    <div class="col-md-4 mb-2">
        <div class="ap-kpi k-purple">
            <span class="ap-kpi-icon"><i class="las la-hand-holding-usd"></i></span>
            <div><div class="ap-kpi-label">{{ translate('Paid to Sellers') }}</div><div class="ap-kpi-value">{{ single_price($totals['paid_out']) }}</div></div>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <div class="ap-kpi k-green">
            <span class="ap-kpi-icon"><i class="las la-coins"></i></span>
            <div><div class="ap-kpi-label">{{ translate('Received from Sellers') }}</div><div class="ap-kpi-value">{{ single_price($totals['received']) }}</div></div>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <div class="ap-kpi">
            <span class="ap-kpi-icon"><i class="las la-receipt"></i></span>
            <div><div class="ap-kpi-label">{{ translate('Transactions') }}</div><div class="ap-kpi-value">{{ $totals['count'] }}</div></div>
        </div>
    </div>
</div>

<div class="card">
    <form action="" method="GET">
        <div class="card-header">
            <div class="row gutters-5 w-100 align-items-center">
                <div class="col-lg mb-2 mb-lg-0">
                    <nav class="ap-tabs">
                        @foreach (['' => translate('All'), 'payout' => translate('Paid to Seller'), 'received' => translate('Received from Seller')] as $key => $label)
                            <a href="{{ route('sellers.payment_histories', array_filter(['type' => $key, 'search' => $sort_search])) }}" class="{{ (string) $type === (string) $key ? 'active' : '' }}">{{ $label }}</a>
                        @endforeach
                    </nav>
                </div>
                <div class="col-lg-4 col-md-8">
                    @if ($type)<input type="hidden" name="type" value="{{ $type }}">@endif
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="search" value="{{ $sort_search }}" placeholder="{{ translate('Search seller, shop or TRX ID') }}">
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
                    <th>{{ translate('Amount') }}</th>
                    <th data-breakpoints="md">{{ translate('Type') }}</th>
                    <th data-breakpoints="lg">{{ translate('Payment Details') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $key => $payment)
                    @php
                        $seller = $payment->seller;
                        $received = $payment->payment_method == 'Seller paid to admin';
                    @endphp
                    <tr>
                        <td>{{ ($key + 1) + ($payments->currentPage() - 1) * $payments->perPage() }}</td>
                        <td class="text-nowrap">{{ $payment->created_at->format('d M Y') }}<span class="d-block fs-11 text-muted">{{ $payment->created_at->format('h:i A') }}</span></td>
                        <td>
                            @if ($seller)
                                @if ($seller->shop && !$seller->is_deleted)
                                    <a href="{{ route('sellers.show', $seller->shop->id) }}" class="ap-entity-title">{{ $seller->shop->name }}</a>
                                @else
                                    <span class="ap-entity-title">{{ optional($seller->shop)->name ?: $seller->name }}</span>
                                @endif
                                <span class="ap-entity-sub">{{ $seller->name }}@if ($seller->is_deleted) · {{ translate('deleted') }}@endif</span>
                            @else
                                <span class="text-muted">{{ translate('Unknown seller') }}</span>
                            @endif
                        </td>
                        <td class="fw-600">{{ single_price($payment->amount) }}</td>
                        <td>
                            @if ($received)
                                <span class="badge badge-inline badge-success">{{ translate('Received') }}</span>
                            @else
                                <span class="badge badge-inline badge-primary">{{ translate('Payout') }}</span>
                            @endif
                        </td>
                        <td>
                            {{ $received ? translate('Seller paid to admin') : translate(ucfirst(str_replace('_', ' ', $payment->payment_method))) }}
                            @if ($payment->txn_code)<span class="d-block fs-11 text-muted">{{ translate('TRX ID') }}: {{ $payment->txn_code }}</span>@endif
                        </td>
                    </tr>
                @empty
                    @include('backend.inc.empty_state', ['colspan' => 6, 'heading' => translate('No payouts yet'), 'icon' => 'las la-money-bill'])
                @endforelse
            </tbody>
        </table>
        <div class="aiz-pagination">
            {{ $payments->appends(request()->input())->links() }}
        </div>
    </div>
</div>

@endsection
