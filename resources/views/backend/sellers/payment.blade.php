@extends('backend.layouts.app')

@section('content')

@php $p_shop = $user->shop; @endphp

@include('backend.inc.page_header', [
    'title'  => translate('Payment History'),
    'crumbs' => array_merge(
        [translate('People') => null, translate('Sellers') => route('sellers.index')],
        ($p_shop && !$user->is_deleted) ? [($p_shop->name ?: $user->name) => route('sellers.show', $p_shop->id)] : []
    ),
])

<div class="row gutters-10 mb-3">
    <div class="col-md-6 mb-2">
        <div class="ap-kpi k-purple">
            <span class="ap-kpi-icon"><i class="las la-hand-holding-usd"></i></span>
            <div><div class="ap-kpi-label">{{ translate('Total Paid Out') }}</div><div class="ap-kpi-value">{{ single_price($total_paid) }}</div></div>
        </div>
    </div>
    <div class="col-md-6 mb-2">
        @php $p_due = (float) optional($p_shop)->admin_to_pay; @endphp
        <div class="ap-kpi {{ $p_due < 0 ? 'k-red' : 'k-amber' }}">
            <span class="ap-kpi-icon"><i class="las la-wallet"></i></span>
            <div>
                <div class="ap-kpi-label">{{ $p_due < 0 ? translate('Due to Admin') : translate('Due to Seller') }}</div>
                <div class="ap-kpi-value">{{ single_price(abs($p_due)) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0 h6">{{ $user->name }}@if ($p_shop) ({{ $p_shop->name }})@endif</h5>
    </div>
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th data-breakpoints="lg">#</th>
                    <th>{{ translate('Date') }}</th>
                    <th>{{ translate('Amount') }}</th>
                    <th data-breakpoints="lg">{{ translate('Payment Details') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $key => $payment)
                    <tr>
                        <td>{{ ($key + 1) + ($payments->currentPage() - 1) * $payments->perPage() }}</td>
                        <td>{{ $payment->created_at->format('d M Y, h:i A') }}</td>
                        <td class="fw-600">{{ single_price($payment->amount) }}</td>
                        <td>
                            {{ translate(ucfirst(str_replace('_', ' ', $payment->payment_method))) }}
                            @if ($payment->txn_code)<span class="d-block fs-11 text-muted">{{ translate('TRX ID') }}: {{ $payment->txn_code }}</span>@endif
                        </td>
                    </tr>
                @empty
                    @include('backend.inc.empty_state', ['colspan' => 4, 'heading' => translate('No payment history for this seller yet'), 'icon' => 'las la-money-bill'])
                @endforelse
            </tbody>
        </table>
        <div class="aiz-pagination">
            {{ $payments->links() }}
        </div>
    </div>
</div>

@endsection
