@extends('backend.layouts.app')


@section('content')
    @section('page_actions')
    <a href="{{ route('zones.create') }}" class="btn btn-primary">
        <span>{{ translate('Add New Zone') }}</span>
    </a>
@endsection

@include('backend.inc.page_header', [
    'title'  => translate('All Zones'),
    'crumbs' => [ translate('Settings') => null ],
])

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header row gutters-5">
                    <div class="col text-center text-md-left">
                        <h5 class="mb-md-0 h6">{{ translate('Zones') }}</h5>
                    </div>
                </div>
                @include('backend.inc.list_filter', ['placeholder' => translate('Type zone name & hit Enter')])

                <div class="card-body">
                    <table class="table aiz-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ translate('Name') }}</th>
                                <th>{{ translate('Status') }}</th>
                                <th style="text-align: right;">{{ translate('Options') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($zones as $key => $zone)
                                <tr>
                                    <td>{{ $zones->firstItem() + $key }}</td>
                                    <td>{{ $zone->name }}</td>
                                    <td>
                                        <label class="aiz-switch aiz-switch-success mb-0">
                                            <input onchange="update_status(this)" value="{{ $zone->id }}" type="checkbox" <?php if($zone->status == 1) echo "checked";?> >
                                            <span class="slider round"></span>
                                        </label>
                                    </td>
                                    <td style="text-align: right;">
                                        <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{ route('zones.edit', $zone->id) }}" title="{{ translate('Edit') }}">
                                            <i class="las la-edit"></i>
                                        </a>
                                        <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('zones.destroy', $zone->id)}}" title="{{ translate('Delete') }}">
                                            <i class="las la-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                @include('backend.inc.empty_state', ['colspan' => 4])
                            @endforelse
                        </tbody>
                    </table>
                    <div class="aiz-pagination">
                        {{ $zones->appends(request()->input())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
