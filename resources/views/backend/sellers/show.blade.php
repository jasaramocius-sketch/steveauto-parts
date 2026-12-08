@extends('backend.layouts.app')

@section('content')

@section('page_actions')
    @can('edit_seller')
        <a href="{{ route('sellers.edit', encrypt($shop->id)) }}" class="btn btn-sm btn-soft-primary">
            <i class="las la-edit"></i> {{ translate('Edit') }}
        </a>
    @endcan
    @can('pay_to_seller')
        <a href="#" onclick="show_seller_payment_modal('{{ $shop->id }}'); return false;" class="btn btn-sm btn-primary">
            <i class="las la-money-bill"></i> {{ $shop->admin_to_pay >= 0 ? translate('Pay to Seller') : translate('Clear Admin Due') }}
        </a>
    @endcan
@endsection

@include('backend.inc.page_header', [
    'title'  => $shop->name ?: $user->name,
    'crumbs' => [
        translate('People')  => null,
        translate('Sellers') => route('sellers.index'),
    ],
])

{{-- Profile header --}}
<div class="card">
    <div class="card-body d-flex flex-wrap align-items-center justify-content-between" style="gap:16px">
        <div>
            @include('backend.sellers.partials.identity', ['shop' => $shop, 'user' => $user, 'size' => 'lg'])
            <div class="mt-2">
                @include('backend.sellers.partials.status_badges', ['shop' => $shop, 'user' => $user])
            </div>
        </div>
        <div class="d-flex align-items-center" style="gap:12px">
            @can('approve_seller')
                <label class="d-flex align-items-center mb-0 fs-13 fw-600" style="gap:8px">
                    {{ translate('Approved') }}
                    <span class="aiz-switch aiz-switch-success mb-0">
                        <input type="checkbox" value="{{ $shop->id }}" onchange="update_approved(this)" @if ($shop->verification_status == 1) checked @endif>
                        <span class="slider round"></span>
                    </span>
                </label>
            @endcan
            @include('backend.sellers.partials.actions_menu', ['shop' => $shop, 'user' => $user])
        </div>
    </div>
</div>

{{-- KPIs --}}
<div class="row gutters-10 mb-3">
    <div class="col-lg-3 col-6 mb-2">
        <div class="ap-kpi k-blue">
            <span class="ap-kpi-icon"><i class="las la-shopping-bag"></i></span>
            <div><div class="ap-kpi-label">{{ translate('Orders') }}</div><div class="ap-kpi-value">{{ $stats['orders'] }}</div></div>
        </div>
    </div>
    <div class="col-lg-3 col-6 mb-2">
        <div class="ap-kpi k-green">
            <span class="ap-kpi-icon"><i class="las la-chart-line"></i></span>
            <div><div class="ap-kpi-label">{{ translate('Paid Sales') }}</div><div class="ap-kpi-value">{{ single_price($stats['sales']) }}</div></div>
        </div>
    </div>
    <div class="col-lg-3 col-6 mb-2">
        <div class="ap-kpi {{ $shop->admin_to_pay < 0 ? 'k-red' : 'k-amber' }}">
            <span class="ap-kpi-icon"><i class="las la-wallet"></i></span>
            <div>
                <div class="ap-kpi-label">{{ $shop->admin_to_pay < 0 ? translate('Due to Admin') : translate('Due to Seller') }}</div>
                <div class="ap-kpi-value">{{ single_price(abs($shop->admin_to_pay)) }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6 mb-2">
        <div class="ap-kpi k-purple">
            <span class="ap-kpi-icon"><i class="las la-hand-holding-usd"></i></span>
            <div><div class="ap-kpi-label">{{ translate('Total Paid Out') }}</div><div class="ap-kpi-value">{{ single_price($stats['paid']) }}</div></div>
        </div>
    </div>
</div>

<div class="row gutters-10">
    {{-- Left: account, shop, payout details --}}
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><h5 class="mb-0 h6">{{ translate('Account') }}</h5></div>
            <div class="card-body">
                <dl class="ap-dl">
                    <div><dt>{{ translate('Owner Name') }}</dt><dd>{{ $user->name }}</dd></div>
                    <div><dt>{{ translate('Email') }}</dt><dd><a href="mailto:{{ $user->email }}">{{ $user->email }}</a></dd></div>
                    <div><dt>{{ translate('Phone') }}</dt><dd>{{ $user->phone ?: '—' }}</dd></div>
                    <div><dt>{{ translate('Email Verified') }}</dt><dd>{{ $user->email_verified_at ? \Carbon\Carbon::parse($user->email_verified_at)->format('d M Y') : translate('No') }}</dd></div>
                    <div><dt>{{ translate('Joined') }}</dt><dd>{{ optional($user->created_at)->format('d M Y, h:i A') }}</dd></div>
                    <div><dt>{{ translate('Wallet Balance') }}</dt><dd>{{ single_price($user->balance) }}</dd></div>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h5 class="mb-0 h6">{{ translate('Shop') }}</h5></div>
            <div class="card-body">
                <dl class="ap-dl">
                    <div><dt>{{ translate('Shop Name') }}</dt><dd>{{ $shop->name ?: '—' }}</dd></div>
                    <div><dt>{{ translate('Shop Phone') }}</dt><dd>{{ $shop->phone ?: '—' }}</dd></div>
                    <div><dt>{{ translate('Address') }}</dt><dd>{{ $shop->address ?: '—' }}</dd></div>
                    <div><dt>{{ translate('Rating') }}</dt><dd>{{ number_format((float) $shop->rating, 1) }} ({{ (int) $shop->num_of_reviews }} {{ translate('reviews') }})</dd></div>
                    @if ($shop->slug)
                        <div><dt>{{ translate('Shop Page') }}</dt><dd><a href="{{ route('shop.visit', $shop->slug) }}" target="_blank">{{ translate('Open') }} <i class="las la-external-link-alt"></i></a></dd></div>
                    @endif
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h5 class="mb-0 h6">{{ translate('Payout Settings') }}</h5></div>
            <div class="card-body">
                <dl class="ap-dl">
                    <div><dt>{{ translate('Cash Payout') }}</dt><dd>{!! $shop->cash_on_delivery_status == 1 ? '<span class="badge badge-inline badge-success">'.translate('Enabled').'</span>' : '<span class="badge badge-inline badge-secondary">'.translate('Off').'</span>' !!}</dd></div>
                    <div><dt>{{ translate('Bank Payout') }}</dt><dd>{!! $shop->bank_payment_status == 1 ? '<span class="badge badge-inline badge-success">'.translate('Enabled').'</span>' : '<span class="badge badge-inline badge-secondary">'.translate('Off').'</span>' !!}</dd></div>
                    <div><dt>{{ translate('Bank Name') }}</dt><dd>{{ $shop->bank_name ?: '—' }}</dd></div>
                    <div><dt>{{ translate('Account Name') }}</dt><dd>{{ $shop->bank_acc_name ?: '—' }}</dd></div>
                    <div><dt>{{ translate('Account Number') }}</dt><dd>{{ $shop->bank_acc_no ?: '—' }}</dd></div>
                    <div><dt>{{ translate('Routing Number') }}</dt><dd>{{ $shop->bank_routing_no ?: '—' }}</dd></div>
                </dl>
            </div>
        </div>
    </div>

    {{-- Right: verification, payouts --}}
    <div class="col-lg-7">
        <div class="card" id="verification">
            <div class="card-header">
                <h5 class="mb-0 h6">{{ translate('Verification') }}</h5>
                @if ($shop->verification_status == 1)
                    <span class="badge badge-inline badge-success">{{ translate('Approved') }}</span>
                @elseif ($verification_info)
                    <span class="badge badge-inline badge-info">{{ translate('Awaiting review') }}</span>
                @endif
            </div>
            <div class="card-body">
                @if ($verification_info)
                    <dl class="ap-dl">
                        @foreach ($verification_info as $info)
                            <div>
                                <dt>{{ $info->label ?? '' }}</dt>
                                <dd>
                                    @if (($info->type ?? '') == 'multi_select')
                                        {{ implode(', ', (array) json_decode($info->value)) }}
                                    @elseif (($info->type ?? '') == 'file')
                                        @if (!empty($info->value))
                                            <a href="{{ my_asset($info->value) }}" target="_blank" class="btn btn-xs btn-soft-primary">
                                                <i class="las la-file"></i> {{ translate('View file') }}
                                            </a>
                                        @else
                                            —
                                        @endif
                                    @else
                                        {{ $info->value ?? '—' }}
                                    @endif
                                </dd>
                            </div>
                        @endforeach
                    </dl>

                    @if ($shop->verification_status != 1)
                        @can('approve_seller')
                            <div class="d-flex justify-content-end mt-3" style="gap:8px">
                                <form action="{{ route('sellers.reject', $shop->id) }}" method="POST" onsubmit="return confirm('{{ translate('Reject this verification request? The seller will need to submit it again.') }}')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-soft-danger"><i class="las la-times"></i> {{ translate('Reject') }}</button>
                                </form>
                                <form action="{{ route('sellers.approve', $shop->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success"><i class="las la-check"></i> {{ translate('Approve Seller') }}</button>
                                </form>
                            </div>
                        @endcan
                    @endif
                @else
                    <p class="text-muted mb-0">
                        {{ $shop->verification_status == 1
                            ? translate('This seller was approved without submitting the verification form.')
                            : translate('The seller has not submitted verification info yet. You can still approve them with the switch above.') }}
                    </p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{ translate('Recent Payouts') }}</h5>
                @can('seller_payment_history')
                    <a href="{{ route('sellers.payment_history', encrypt($user->id)) }}" class="btn btn-xs btn-soft-primary">{{ translate('View all') }}</a>
                @endcan
            </div>
            <div class="card-body p-0">
                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>
                            <th>{{ translate('Date') }}</th>
                            <th>{{ translate('Amount') }}</th>
                            <th data-breakpoints="md">{{ translate('Method') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payments as $payment)
                            <tr>
                                <td>{{ $payment->created_at->format('d M Y') }}</td>
                                <td class="fw-600">{{ single_price($payment->amount) }}</td>
                                <td>
                                    {{ translate(ucfirst(str_replace('_', ' ', $payment->payment_method))) }}
                                    @if ($payment->txn_code)<span class="d-block fs-11 text-muted">{{ translate('TRX ID') }}: {{ $payment->txn_code }}</span>@endif
                                </td>
                            </tr>
                        @empty
                            @include('backend.inc.empty_state', ['colspan' => 3, 'heading' => translate('No payouts yet'), 'icon' => 'las la-money-bill'])
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{ translate('Withdraw Requests') }}</h5>
                @if ($stats['pending'] > 0)
                    <span class="badge badge-inline badge-warning">{{ single_price($stats['pending']) }} {{ translate('pending') }}</span>
                @endif
            </div>
            <div class="card-body p-0">
                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>
                            <th>{{ translate('Date') }}</th>
                            <th>{{ translate('Amount') }}</th>
                            <th data-breakpoints="md">{{ translate('Message') }}</th>
                            <th>{{ translate('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($withdraw_requests as $wr)
                            <tr>
                                <td>{{ $wr->created_at->format('d M Y') }}</td>
                                <td class="fw-600">{{ single_price($wr->amount) }}</td>
                                <td class="text-muted">{{ \Illuminate\Support\Str::limit($wr->message, 60) }}</td>
                                <td>
                                    @if ($wr->status == 1)
                                        <span class="badge badge-inline badge-success">{{ translate('Paid') }}</span>
                                    @else
                                        <span class="badge badge-inline badge-warning">{{ translate('Pending') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            @include('backend.inc.empty_state', ['colspan' => 4, 'heading' => translate('No withdraw requests'), 'icon' => 'las la-inbox'])
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@section('modal')
    @include('modals.delete_modal')
    @include('backend.sellers.partials.modals')
@endsection

@section('script')
    @include('backend.sellers.partials.scripts')
@endsection
