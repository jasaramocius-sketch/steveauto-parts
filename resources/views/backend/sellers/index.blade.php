@extends('backend.layouts.app')

@section('content')

@section('page_actions')
    @can('delete_seller')
        <a href="{{ route('sellers.deleted') }}" class="btn btn-sm btn-soft-secondary">
            <i class="las la-trash-restore"></i> {{ translate('Deleted Accounts') }}
        </a>
    @endcan
    @can('edit_seller')
        <a href="{{ route('sellers.create') }}" class="btn btn-sm btn-primary">
            <i class="las la-plus"></i> {{ translate('Add New Seller') }}
        </a>
    @endcan
@endsection

@include('backend.inc.page_header', [
    'title'  => translate('Sellers'),
    'crumbs' => [ translate('People') => null ],
])

@if (get_setting('vendor_system_activation') != 1)
    <div class="ap-notice mb-3" role="alert">
        <i class="las la-info-circle"></i>
        <div>
            {{ translate('Seller self-registration is turned off (Vendor System is disabled), so new sellers can only be added here.') }}
        </div>
    </div>
@endif

{{-- KPI tiles double as quick filters --}}
<div class="row gutters-10 mb-3">
    <div class="col-xl col-md-4 col-6 mb-2">
        <a href="{{ route('sellers.index') }}" class="ap-kpi">
            <span class="ap-kpi-icon"><i class="las la-store"></i></span>
            <div><div class="ap-kpi-label">{{ translate('Total Sellers') }}</div><div class="ap-kpi-value">{{ $stats['total'] }}</div></div>
        </a>
    </div>
    <div class="col-xl col-md-4 col-6 mb-2">
        <a href="{{ route('sellers.index', ['status' => 'approved']) }}" class="ap-kpi k-green">
            <span class="ap-kpi-icon"><i class="las la-check-circle"></i></span>
            <div><div class="ap-kpi-label">{{ translate('Approved') }}</div><div class="ap-kpi-value">{{ $stats['approved'] }}</div></div>
        </a>
    </div>
    <div class="col-xl col-md-4 col-6 mb-2">
        <a href="{{ route('sellers.index', ['status' => 'pending']) }}" class="ap-kpi k-blue">
            <span class="ap-kpi-icon"><i class="las la-user-clock"></i></span>
            <div><div class="ap-kpi-label">{{ translate('Pending Verification') }}</div><div class="ap-kpi-value">{{ $stats['pending'] }}</div></div>
        </a>
    </div>
    <div class="col-xl col-md-6 col-6 mb-2">
        <a href="{{ route('sellers.index', ['status' => 'banned']) }}" class="ap-kpi k-red">
            <span class="ap-kpi-icon"><i class="las la-user-slash"></i></span>
            <div><div class="ap-kpi-label">{{ translate('Banned') }}</div><div class="ap-kpi-value">{{ $stats['banned'] }}</div></div>
        </a>
    </div>
    <div class="col-xl col-md-6 col-12 mb-2">
        <div class="ap-kpi k-amber">
            <span class="ap-kpi-icon"><i class="las la-wallet"></i></span>
            <div><div class="ap-kpi-label">{{ translate('Due to Sellers') }}</div><div class="ap-kpi-value">{{ single_price($stats['due']) }}</div></div>
        </div>
    </div>
</div>

<div class="card">
    <form id="sort_sellers" action="" method="GET">
        @if ($status)
            <input type="hidden" name="status" value="{{ $status }}">
        @endif

        <div class="card-header">
            <div class="row gutters-5 w-100 align-items-center">
                <div class="col-lg mb-2 mb-lg-0">
                    @php
                        $tabs = [
                            ''             => [translate('All'), $stats['total']],
                            'approved'     => [translate('Approved'), $stats['approved']],
                            'pending'      => [translate('Pending Verification'), $stats['pending']],
                            'not_approved' => [translate('Not Approved'), $stats['total'] - $stats['approved']],
                            'banned'       => [translate('Banned'), $stats['banned']],
                        ];
                    @endphp
                    <nav class="ap-tabs">
                        @foreach ($tabs as $key => [$label, $count])
                            <a href="{{ route('sellers.index', array_filter(['status' => $key, 'search' => $sort_search])) }}" class="{{ (string) $status === (string) $key ? 'active' : '' }}">
                                {{ $label }} <span class="count">{{ $count }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>
                <div class="col-lg-4 col-md-8 col">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="search" value="{{ $sort_search }}" placeholder="{{ translate('Search name, shop, email or phone') }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit"><i class="las la-search"></i></button>
                        </div>
                    </div>
                </div>
                @can('delete_seller')
                    <div class="col-auto">
                        <div class="dropdown">
                            <button class="btn btn-sm border dropdown-toggle" type="button" data-toggle="dropdown">
                                {{ translate('Bulk Action') }}
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="#" onclick="bulk_delete(); return false;">{{ translate('Delete selection') }}</a>
                            </div>
                        </div>
                    </div>
                @endcan
            </div>
        </div>

        <div class="card-body">
            <table class="table aiz-table mb-0">
                <thead>
                    <tr>
                        <th width="40">
                            @can('delete_seller')
                                <div class="form-group mb-0">
                                    <div class="aiz-checkbox-inline">
                                        <label class="aiz-checkbox">
                                            <input type="checkbox" class="check-all">
                                            <span class="aiz-square-check"></span>
                                        </label>
                                    </div>
                                </div>
                            @else
                                #
                            @endcan
                        </th>
                        <th>{{ translate('Seller') }}</th>
                        <th data-breakpoints="md">{{ translate('Contact') }}</th>
                        <th data-breakpoints="md">{{ translate('Status') }}</th>
                        <th data-breakpoints="lg" class="text-center">{{ translate('Orders') }}</th>
                        <th data-breakpoints="lg">{{ translate('Due to Seller') }}</th>
                        <th data-breakpoints="lg">{{ translate('Approved') }}</th>
                        <th data-breakpoints="lg">{{ translate('Joined') }}</th>
                        <th class="text-right">{{ translate('Options') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($shops as $key => $shop)
                        @php $user = $shop->user; @endphp
                        <tr>
                            <td>
                                @can('delete_seller')
                                    <div class="form-group mb-0">
                                        <div class="aiz-checkbox-inline">
                                            <label class="aiz-checkbox">
                                                <input type="checkbox" class="check-one" name="id[]" value="{{ $shop->id }}">
                                                <span class="aiz-square-check"></span>
                                            </label>
                                        </div>
                                    </div>
                                @else
                                    {{ ($key + 1) + ($shops->currentPage() - 1) * $shops->perPage() }}
                                @endcan
                            </td>
                            <td>
                                @include('backend.sellers.partials.identity', ['shop' => $shop, 'user' => $user])
                            </td>
                            <td>
                                <span class="d-block">{{ $user->email }}</span>
                                <span class="d-block fs-12 text-muted">{{ $user->phone ?: ($shop->phone ?: '—') }}</span>
                            </td>
                            <td>
                                @include('backend.sellers.partials.status_badges', ['shop' => $shop, 'user' => $user])
                            </td>
                            <td class="text-center">{{ $shop->orders_count }}</td>
                            <td>
                                @if ($shop->admin_to_pay >= 0)
                                    <span class="fw-600">{{ single_price($shop->admin_to_pay) }}</span>
                                @else
                                    <span class="fw-600 text-danger">{{ single_price(abs($shop->admin_to_pay)) }}</span>
                                    <span class="d-block fs-11 text-muted">{{ translate('Due to Admin') }}</span>
                                @endif
                            </td>
                            <td>
                                <label class="aiz-switch aiz-switch-success mb-0" title="{{ translate('Approve / disapprove this seller') }}">
                                    <input type="checkbox" value="{{ $shop->id }}"
                                        @can('approve_seller') onchange="update_approved(this)" @else disabled @endcan
                                        @if ($shop->verification_status == 1) checked @endif>
                                    <span class="slider round"></span>
                                </label>
                            </td>
                            <td class="text-nowrap">
                                <span title="{{ $shop->created_at }}">{{ optional($shop->created_at)->format('d M Y') }}</span>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('sellers.show', $shop->id) }}" class="btn btn-soft-primary btn-icon btn-circle btn-sm" title="{{ translate('View Details') }}">
                                    <i class="las la-eye"></i>
                                </a>
                                @can('edit_seller')
                                    <a href="{{ route('sellers.edit', encrypt($shop->id)) }}" class="btn btn-soft-info btn-icon btn-circle btn-sm" title="{{ translate('Edit') }}">
                                        <i class="las la-edit"></i>
                                    </a>
                                @endcan
                                @include('backend.sellers.partials.actions_menu', ['shop' => $shop, 'user' => $user])
                            </td>
                        </tr>
                    @empty
                        @include('backend.inc.empty_state', ['colspan' => 9, 'icon' => 'las la-store'])
                    @endforelse
                </tbody>
            </table>
            <div class="aiz-pagination">
                {{ $shops->appends(request()->input())->links() }}
            </div>
        </div>
    </form>
</div>

@endsection

@section('modal')
    @include('modals.delete_modal')
    @include('backend.sellers.partials.modals')
@endsection

@section('script')
    @include('backend.sellers.partials.scripts')
    <script type="text/javascript">
        $(document).on('change', '.check-all', function () {
            $('.check-one:checkbox').prop('checked', this.checked);
        });

        function bulk_delete() {
            var ids = $('.check-one:checked').map(function () { return this.value; }).get();
            if (!ids.length) {
                AIZ.plugins.notify('warning', '{{ translate('Select at least one seller first') }}');
                return;
            }
            if (!confirm('{{ translate('Delete the selected sellers? Their accounts can be restored from Deleted Accounts.') }}')) {
                return;
            }
            $.post('{{ route('bulk-seller-delete') }}', {_token: '{{ csrf_token() }}', id: ids}, function (response) {
                if (response == 1) {
                    location.reload();
                }
            });
        }
    </script>
@endsection
