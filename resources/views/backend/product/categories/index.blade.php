@extends('backend.layouts.app')

@section('content')

@php
    CoreComponentRepository::instantiateShopRepository();
    CoreComponentRepository::initializeCache();
@endphp

@include('backend.inc.page_header', [
    'title'  => translate('Categories'),
    'crumbs' => [ translate('Catalog') => null ],
])

<div class="card">
    <form class="" id="sort_categories" action="" method="GET">
        <div class="card-header">
            <div class="row align-items-center gutters-5 w-100 justify-content-end">
                @can('add_product_category')
                    <div class="col-auto">
                        <a href="{{ route('categories.create') }}" class="btn btn-sm btn-primary">
                            <span>{{translate('Add New category')}}</span>
                        </a>
                    </div>
                @endcan
                @if(request('search') || request('category_filter'))
                    <div class="col-auto">
                        <a href="{{ url()->current() }}" class="btn btn-sm btn-soft-danger" title="{{ translate('Clear all filters') }}">
                            <i class="las la-times"></i> {{ translate('Clear Filter') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="card-header">
            <div class="row gutters-5 w-100 align-items-end">
                <div class="col-lg-3 col-md-4 col-6 mb-2">
                    <label class="fs-12 text-muted mb-1">{{ translate('Category Type') }}</label>
                    <select class="form-control form-control-sm" name="category_filter" onchange="document.getElementById('sort_categories').submit()">
                        <option value="">{{ translate('All Categories') }}</option>
                        <option value="parent" @if(request('category_filter') == 'parent') selected @endif>{{ translate('Parent Categories') }}</option>
                        <option value="sub" @if(request('category_filter') == 'sub') selected @endif>{{ translate('Sub Categories') }}</option>
                    </select>
                </div>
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
                    <th data-breakpoints="lg">#</th>
                    <th>{{translate('Name')}}</th>
                    <th data-breakpoints="lg">{{ translate('Parent Category') }}</th>
                    <th data-breakpoints="lg">{{ translate('Level') }}</th>
                    <th width="10%" class="text-right">{{translate('Options')}}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $key => $category)
                    <tr>
                        <td>{{ ($key+1) + ($categories->currentPage() - 1)*$categories->perPage() }}</td>
                        <td>{{ $category->getTranslation('name') }}</td>
                        <td>
                            @php
                                $parent = \App\Models\Category::where('id', $category->parent_id)->first();
                            @endphp
                            @if ($parent != null)
                                {{ $parent->getTranslation('name') }}
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $category->level }}</td>
                        <td class="text-right">
                            @can('edit_product_category')
                                <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('categories.edit', ['id'=>$category->id, 'lang'=>env('DEFAULT_LANGUAGE')] )}}" title="{{ translate('Edit') }}">
                                    <i class="las la-edit"></i>
                                </a>
                            @endcan
                            @can('delete_product_category')
                                @php
                                    // Hide delete when this category (or any of its
                                    // subcategories) still has products assigned.
                                    $catIds = \App\Utility\CategoryUtility::children_ids($category->id);
                                    $catIds[] = $category->id;
                                    $catHasProducts = \App\Models\Product::whereIn('category_id', $catIds)->exists();
                                @endphp
                                @if(!$catHasProducts)
                                    <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('categories.destroy', $category->id)}}" title="{{ translate('Delete') }}">
                                        <i class="las la-trash"></i>
                                    </a>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    @include('backend.inc.empty_state', ['colspan' => 11])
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


@section('script')
    <script type="text/javascript">
        function update_featured(el){
            if(el.checked){
                var status = 1;
            }
            else{
                var status = 0;
            }
            $.post('{{ route('categories.featured') }}', {_token:'{{ csrf_token() }}', id:el.value, status:status}, function(data){
                if(data == 1){
                    AIZ.plugins.notify('success', '{{ translate('Featured categories updated successfully') }}');
                }
                else{
                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
                }
            });
        }
    </script>
@endsection
