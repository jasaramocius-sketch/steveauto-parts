@extends('backend.layouts.app')

@section('content')
@section('page_actions')
    @can('add_blog_category')
        <a href="{{ url('admin/blog-category/create') }}" class="btn btn-sm btn-primary">
            <span>{{translate('Add New category')}}</span>
        </a>
    @endcan
@endsection

@include('backend.inc.page_header', [
    'title'  => translate('Blog Categories'),
    'crumbs' => [ translate('Content & Marketing') => null ],
])

<div class="card">
    <form class="" id="sort_categories" action="" method="GET">
        {{-- Filter bar --}}
        <div class="card-header">
            <div class="row gutters-5 w-100 align-items-end">
                <div class="col-lg-3 col-md-4 col-6 mb-2">
                    <label class="fs-12 text-muted mb-1">{{ translate('Search') }}</label>
                    <input type="text" class="form-control form-control-sm" id="search" name="search"@isset($sort_search) value="{{ $sort_search }}" @endisset placeholder="{{ translate('Type name & Enter') }}">
                </div>
                <div class="col-lg-auto col-md-4 col-6 mb-2 ml-lg-auto d-flex align-items-end">
                    <button type="submit" class="btn btn-primary btn-sm btn-block">{{ translate('Filter') }}</button>
                </div>
            </div>
        </div>
    </form>
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th>{{translate('Name')}}</th>
                    <th width="10%" class="text-right">{{translate('Options')}}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $key => $category)
                <tr>
                    <td>{{ ($key+1) + ($categories->currentPage() - 1)*$categories->perPage() }}</td>
                    <td>{{ $category->category_name }}</td>
                    <td class="text-right">
                        @can('edit_blog_category')
                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{url('admin/blog-category/'.$category->id.'/edit')}}" title="{{ translate('Edit') }}">
                                <i class="las la-edit"></i>
                            </a>
                        @endcan
                        @can('delete_blog_category')
                            <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('blog-category.destroy', $category->id)}}" title="{{ translate('Delete') }}">
                                <i class="las la-trash"></i>
                            </a>
                        @endcan
                    </td>
                </tr>
                @empty
                    @include('backend.inc.empty_state', ['colspan' => 3])
                @endforelse
            </tbody>
        </table>
        <div class="aiz-pagination">
            {{ $categories->appends(request()->input())->links() }}
        </div>
    </div>
</div>
@endsection


@section('modal')
@include('modals.delete_modal')
@endsection

