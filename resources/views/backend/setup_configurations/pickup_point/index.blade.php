@extends('backend.layouts.app')

@section('content')

@section('page_actions')
    <a href="{{ route('pick_up_points.create') }}" class="btn btn-sm btn-circle btn-info">
        <span>{{translate('Add New Pick-up Point')}}</span>
    </a>
@endsection

@include('backend.inc.page_header', [
    'title'  => translate('Pick-up Points'),
    'crumbs' => [ translate('Settings') => null ],
])

<div class="card">
	<form class="" id="sort_pickup_points" action="" method="GET">
		<div class="card-header">
			<div class="row gutters-5 w-100 align-items-end">
				<div class="col-lg-3 col-md-4 col-6 mb-2">
					<label class="fs-12 text-muted mb-1">{{ translate('Name') }}</label>
					<input type="text" class="form-control form-control-sm" id="search" name="search"@isset($sort_search) value="{{ $sort_search }}" @endisset placeholder="{{ translate('Type name & Enter') }}">
				</div>
				<div class="col-lg-auto col-md-4 col-6 mb-2 ml-lg-auto d-flex align-items-end">
					<button type="submit" class="btn btn-sm btn-primary btn-block">{{ translate('Filter') }}</button>
				</div>
			</div>
		</div>
	</form>

    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th data-breakpoints="lg" width="10%">#</th>
                    <th>{{translate('Name')}}</th>
                    <th data-breakpoints="lg">{{translate('Manager')}}</th>
                    <th data-breakpoints="lg">{{translate('Location')}}</th>
                    <th data-breakpoints="lg">{{translate('Pickup Station Contact')}}</th>
                    <th>{{translate('Status')}}</th>
                    <th width="10%" class="text-right">{{translate('Options')}}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pickup_points as $key => $pickup_point)
                    <tr>
						<td>{{ ($key+1) + ($pickup_points->currentPage() - 1)*$pickup_points->perPage() }}</td>
                        <td>{{$pickup_point->getTranslation('name')}}</td>
                        @if ($pickup_point->staff != null && $pickup_point->staff->user != null)
                            <td>{{$pickup_point->staff->user->name}}</td>
                        @else
                            <td><div class="badge badge-inline badge-danger">
                                {{ translate('No Manager') }}
                            </div></td>
                        @endif
                        <td>{{$pickup_point->getTranslation('address')}}</td>
                        <td>{{$pickup_point->phone}}</td>
                        <td>
                            @if ($pickup_point->pick_up_status != 1)
                                <div class="badge badge-inline badge-danger">
                                    {{ translate('Close') }}
                                </div>
                            @else
                                <div class="badge badge-inline badge-success">
                                    {{ translate('Open') }}
                                </div>
                            @endif
                        </td>
						<td class="text-right">
							<a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('pick_up_points.edit', ['id'=>$pickup_point->id, 'lang'=>env('DEFAULT_LANGUAGE')] )}}" title="{{ translate('Edit') }}">
								<i class="las la-edit"></i>
							</a>
							<a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('pick_up_points.destroy', $pickup_point->id)}}" title="{{ translate('Delete') }}">
								<i class="las la-trash"></i>
							</a>
						</td>
                    </tr>
                @empty
                    @include('backend.inc.empty_state', ['colspan' => 7])
                @endforelse
            </tbody>
        </table>
		<div class="aiz-pagination">
			{{ $pickup_points->appends(request()->input())->links() }}
		</div>
    </div>
</div>

@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection

@section('script')
    <script type="text/javascript">
        function sort_pickup_points(el){
            $('#sort_pickup_points').submit();
        }
    </script>
@endsection
