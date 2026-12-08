@extends('backend.layouts.app')

@section('content')

@include('backend.inc.page_header', [
    'title'  => translate('Deleted Sellers'),
    'crumbs' => [
        translate('People')  => null,
        translate('Sellers') => route('sellers.index'),
    ],
])

<div class="card">
    <form id="sort_sellers" action="" method="GET">
        <div class="card-header">
            <div class="row gutters-5 w-100 align-items-center">
                <div class="col">
                    <span class="text-muted fs-12">{{ translate('Deleted sellers cannot log in. Restoring an account does not re-approve the shop.') }}</span>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="search" value="{{ $sort_search }}" placeholder="{{ translate('Search name or email') }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit"><i class="las la-search"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <table class="table aiz-table mb-0">
                <thead>
                    <tr>
                        <th>{{ translate('Seller') }}</th>
                        <th data-breakpoints="md">{{ translate('Email Address') }}</th>
                        <th data-breakpoints="lg">{{ translate('Phone') }}</th>
                        <th data-breakpoints="lg">{{ translate('Deleted At') }}</th>
                        <th class="text-right">{{ translate('Options') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <span class="ap-entity-title">{{ optional($user->shop)->name ?: translate('No shop') }}</span>
                                <span class="ap-entity-sub">{{ $user->name }}</span>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?: '—' }}</td>
                            <td>{{ $user->deleted_at ? \Carbon\Carbon::parse($user->deleted_at)->format('d M Y, h:i A') : '—' }}</td>
                            <td class="text-right">
                                <a href="#" class="btn btn-soft-success btn-icon btn-circle btn-sm confirm-restore" data-href="{{ route('sellers.restore', $user->id) }}" title="{{ translate('Restore') }}">
                                    <i class="las la-trash-restore"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        @include('backend.inc.empty_state', ['colspan' => 5, 'heading' => translate('No deleted sellers')])
                    @endforelse
                </tbody>
            </table>
            <div class="aiz-pagination">
                {{ $users->appends(request()->input())->links() }}
            </div>
        </div>
    </form>
</div>

@endsection

@section('modal')
    <div class="modal fade" id="confirm-restore">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h6">{{ translate('Restore Seller') }}</h5>
                    <button type="button" class="close" data-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">{{ translate('Do you really want to restore this seller account?') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">{{ translate('Cancel') }}</button>
                    <a href="#" id="restore-confirmation" data-method="post" class="btn btn-primary">{{ translate('Restore') }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $(document).on('click', '.confirm-restore', function (e) {
            e.preventDefault();
            $('#confirm-restore').modal('show', {backdrop: 'static'});
            document.getElementById('restore-confirmation').setAttribute('href', $(this).data('href'));
        });
    </script>
@endsection
