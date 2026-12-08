@extends('backend.layouts.app')

@section('content')

@include('backend.inc.page_header', [
    'title'  => translate('Deleted Accounts'),
    'crumbs' => [
        translate('People') => null,
        translate('Customers') => route('customers.index'),
    ],
])


<div class="card">
    <form class="" id="sort_customers" action="" method="GET">
        <div class="card-header row gutters-5">
            <div class="col">
                <h5 class="mb-0 h6">{{translate('Deleted Customers')}}</h5>
            </div>

            <div class="col-md-3">
                <div class="form-group mb-0">
                    <input type="text" class="form-control" id="search" name="search"@isset($sort_search) value="{{ $sort_search }}" @endisset placeholder="{{ translate('Type email or name & Enter') }}">
                </div>
            </div>
        </div>

        <div class="card-body">
            <table class="table aiz-table mb-0">
                <thead>
                    <tr>
                        <th>{{translate('Name')}}</th>
                        <th data-breakpoints="lg">{{translate('Email Address')}}</th>
                        <th data-breakpoints="lg">{{translate('Phone')}}</th>
                        <th data-breakpoints="lg">{{translate('Deleted At')}}</th>
                        <th class="text-right">{{translate('Options')}}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $key => $user)
                        @if ($user != null)
                            <tr>
                                <td>{{$user->name}}</td>
                                <td>{{$user->email}}</td>
                                <td>{{$user->phone}}</td>
                                <td>{{ $user->deleted_at }}</td>
                                <td class="text-right">
                                    @can('delete_customer')
                                        <a href="#" class="btn btn-soft-success btn-icon btn-circle btn-sm confirm-restore" data-href="{{route('customers.restore', $user->id)}}" title="{{ translate('Restore') }}">
                                            <i class="las la-trash-restore"></i>
                                        </a>
                                    @endcan
                                </td>
                            </tr>
                        @endif
                    @empty
                        @include('backend.inc.empty_state', ['colspan' => 5])
                    @endforelse
                </tbody>
            </table>
            <div class="aiz-pagination">
                {{ $users->appends(request()->input())->links() }}
            </div>
        </div>
    </form>
</div>

<div class="modal fade" id="confirm-restore">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title h6">{{translate('Confirmation')}}</h5>
                <button type="button" class="close" data-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>{{translate('Do you really want to restore this account?')}}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">{{translate('Cancel')}}</button>
                <a type="button" id="restore-confirmation" data-method="post" class="btn btn-primary">{{translate('Proceed!')}}</a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
    <script type="text/javascript">
        function sort_customers(el){
            $('#sort_customers').submit();
        }

        $(document).on('click', '.confirm-restore', function(e){
            e.preventDefault();
            var url = $(this).data('href');
            $('#confirm-restore').modal('show', {backdrop: 'static'});
            document.getElementById('restore-confirmation').setAttribute('href', url);
        });
    </script>
@endsection
