@extends('backend.layouts.app')

@section('content')

@php
    CoreComponentRepository::instantiateShopRepository();
    CoreComponentRepository::initializeCache();
@endphp

{{-- ===== Products list — shared theme is global (in layouts/app.blade.php); only page-specific bits below ===== --}}
<style>
    /* Action buttons row spacing */
    .ap-list .ap-actions { display: inline-flex; gap: 7px; justify-content: flex-end; }

    /* Bulk selection bar (products page only) */
    .ap-list #ap-bulk-bar {
        display: none;
        align-items: center;
        gap: 10px;
        background: var(--soft-primary);
        border: 1px solid rgba(44,74,124,.25);
        border-radius: 8px;
        padding: 6px 12px;
        margin-bottom: 12px;
    }
    .ap-list #ap-bulk-bar.show { display: inline-flex; }
    .ap-list #ap-selected-count { font-weight: 600; color: var(--primary); }

    /* Commission field width — the .w-95px utility ties on specificity with
       Bootstrap's .input-group { width:100% }, so use a more specific selector. */
    .ap-list td .input-group.w-95px { width: 95px; }
</style>

@include('backend.inc.page_header', [
    'title'  => translate('All Product'),
    'crumbs' => [ translate('Catalog') => null ],
])

<div class="ap-list">

<div class="card">
    <form class="" id="sort_products" action="" method="GET">
        {{-- Filter bar --}}
        <div class="card-header">
            <div class="row gutters-5 w-100 align-items-end">
                @if($type == 'Seller')
                <div class="col-lg-3 col-md-4 col-6 mb-2">
                    <label class="fs-12 text-muted mb-1">{{ translate('Seller') }}</label>
                    <select class="form-control form-control-sm aiz-selectpicker" id="user_id" name="user_id" onchange="sort_products()">
                        <option value="">{{ translate('All Sellers') }}</option>
                        @foreach (App\Models\User::where('user_type', '=', 'seller')->get() as $key => $seller)
                            <option value="{{ $seller->id }}" @if ($seller->id == $seller_id) selected @endif>
                                {{ $seller->shop->name }} ({{ $seller->name }})
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif
                @if($type == 'All')
                {{-- Seller filter hidden: catalog products have no seller (products.user_id), so it had no effect. --}}
                {{--
                <div class="col-lg-3 col-md-4 col-6 mb-2">
                    <label class="fs-12 text-muted mb-1">{{ translate('Seller') }}</label>
                    <select class="form-control form-control-sm aiz-selectpicker" id="user_id" name="user_id[]" multiple data-actions-box="true" data-selected-text-format="count > 1" data-live-search="true" title="{{ translate('All Sellers') }}">
                            @foreach (App\Models\User::where('user_type', '=', 'admin')->orWhere('user_type', '=', 'seller')->get() as $key => $seller)
                                <option value="{{ $seller->id }}" @if (in_array($seller->id, (array) request('user_id'))) selected @endif>{{ $seller->name }}</option>
                            @endforeach
                    </select>
                </div>
                --}}
                <div class="col-lg-3 col-md-4 col-6 mb-2">
                    <label class="fs-12 text-muted mb-1">{{ translate('Filter') }}</label>
                    <select class="form-control form-control-sm aiz-selectpicker" name="stock_filter[]" id="stock_filter" multiple data-actions-box="true" data-selected-text-format="count > 1" title="{{ translate('Filter') }}">
                        <option value="in_stock" @if(in_array('in_stock', (array) request('stock_filter'))) selected @endif>{{ translate('In Stock') }}</option>
                        <option value="low_stock" @if(in_array('low_stock', (array) request('stock_filter'))) selected @endif>{{ translate('Low Stock') }}</option>
                        <option value="out_of_stock" @if(in_array('out_of_stock', (array) request('stock_filter'))) selected @endif>{{ translate('Out of Stock') }}</option>
                        <option value="with_image" @if(in_array('with_image', (array) request('stock_filter'))) selected @endif>{{ translate('With Image') }}</option>
                        <option value="without_image" @if(in_array('without_image', (array) request('stock_filter'))) selected @endif>{{ translate('Without Image') }}</option>
                    </select>
                </div>
                <div class="col-lg-3 col-md-4 col-6 mb-2">
                    <label class="fs-12 text-muted mb-1">{{ translate('Category') }}</label>
                    <select class="form-control form-control-sm aiz-selectpicker ajax-category-select" name="category_id[]" id="category_id" multiple data-actions-box="true" data-selected-text-format="count > 1" data-live-search="true" title="{{ translate('All Categories') }}">
                        {!! category_selected_options_html((array) request('category_id')) !!}
                    </select>
                </div>
                @endif
                <div class="col-lg-3 col-md-4 col-6 mb-2">
                    <label class="fs-12 text-muted mb-1">{{ translate('Sort By') }}</label>
                    <select class="form-control form-control-sm aiz-selectpicker" name="type" id="type" onchange="sort_products()">
                        <option value="">{{ translate('Sort By') }}</option>
                        {{-- Hidden: products have no rating / num_of_sale columns, so these sorts crashed. --}}
                        {{--
                        <option value="rating,desc" @isset($col_name , $query) @if($col_name == 'rating' && $query == 'desc') selected @endif @endisset>{{translate('Rating (High > Low)')}}</option>
                        <option value="rating,asc" @isset($col_name , $query) @if($col_name == 'rating' && $query == 'asc') selected @endif @endisset>{{translate('Rating (Low > High)')}}</option>
                        <option value="num_of_sale,desc"@isset($col_name , $query) @if($col_name == 'num_of_sale' && $query == 'desc') selected @endif @endisset>{{translate('Num of Sale (High > Low)')}}</option>
                        <option value="num_of_sale,asc"@isset($col_name , $query) @if($col_name == 'num_of_sale' && $query == 'asc') selected @endif @endisset>{{translate('Num of Sale (Low > High)')}}</option>
                        --}}
                        <option value="unit_price,desc"@isset($col_name , $query) @if($col_name == 'unit_price' && $query == 'desc') selected @endif @endisset>{{translate('Base Price (High > Low)')}}</option>
                        <option value="unit_price,asc"@isset($col_name , $query) @if($col_name == 'unit_price' && $query == 'asc') selected @endif @endisset>{{translate('Base Price (Low > High)')}}</option>
                    </select>
                </div>
                <div class="col-lg-3 col-md-4 col-6 mb-2">
                    <label class="fs-12 text-muted mb-1">{{ translate('Search') }}</label>
                    <input type="text" class="form-control form-control-sm" id="search" name="search"@isset($sort_search) value="{{ $sort_search }}" @endisset placeholder="{{ translate('Name, part no. or slug') }}" onkeydown="if(event.key==='Enter'){event.preventDefault();document.getElementById('sort_products').submit();}">
                </div>
                <div class="col-lg-auto col-md-4 col-6 mb-2 ml-lg-auto d-flex align-items-end">
                    <button type="submit" class="btn btn-sm btn-primary btn-block">{{ translate('Filter') }}</button>
                </div>
                @if(request('stock_filter') || request('type') || request('search') || request('user_id') || request('category_id'))
                <div class="col-lg-auto col-md-4 col-6 mb-2 d-flex align-items-end">
                    <a href="{{ url()->current() }}" class="btn btn-sm btn-soft-danger btn-block" title="{{ translate('Clear all filters') }}">
                        <i class="las la-times"></i> {{ translate('Clear Filter') }}
                    </a>
                </div>
                @endif
            </div>
        </div>
    
        <div class="card-body">
            @can('product_delete')
                <div id="ap-bulk-bar">
                    <span id="ap-selected-count">0 {{ translate('selected') }}</span>
                    <button type="button" class="btn btn-sm btn-danger" onclick="bulk_delete()">
                        <i class="las la-trash"></i> {{ translate('Delete Selected') }}
                    </button>
                </div>
            @endcan
            <table class="table aiz-table mb-0">
                <thead>
                    <tr>
                        @if(auth()->user()->can('product_delete'))
                            <th>
                                <div class="form-group">
                                    <div class="aiz-checkbox-inline">
                                        <label class="aiz-checkbox">
                                            <input type="checkbox" class="check-all">
                                            <span class="aiz-square-check"></span>
                                        </label>
                                    </div>
                                </div>
                            </th>
                        @else
                            <th data-breakpoints="lg">#</th>
                        @endif
                        <th>{{translate('Name')}}</th>
                        <th data-breakpoints="md">{{translate('Category')}}</th>
                        <th data-breakpoints="sm">{{translate('Info')}}</th>
                        <th data-breakpoints="md">{{translate('Total Stock')}}</th>
                        <th data-breakpoints="md">{{translate('Quantity')}}</th>
                        <th data-breakpoints="md">{{translate('Price')}}</th>
                        <th data-breakpoints="md">{{translate('Commission')}}</th>
                        <th data-breakpoints="md">{{translate('Total')}}</th>
                        <th data-breakpoints="lg">{{translate("Today's Deal")}}</th>
                        @if(get_setting('product_approve_by_admin') == 1 && $type == 'Seller')
                            <th data-breakpoints="lg">{{translate('Approved')}}</th>
                        @endif
                        <th data-breakpoints="lg">{{translate('Featured')}}</th>
                        <th data-breakpoints="sm" class="text-right">{{translate('Action')}}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $key => $product)
                    <tr>
                        @if(auth()->user()->can('product_delete'))
                            <td>
                                <div class="form-group d-inline-block">
                                    <label class="aiz-checkbox">
                                        <input type="checkbox" class="check-one" name="id[]" value="{{$product->id}}">
                                        <span class="aiz-square-check"></span>
                                    </label>
                                </div>
                            </td>
                        @else
                            <td>{{ ($key+1) + ($products->currentPage() - 1)*$products->perPage() }}</td>
                        @endif
                        <td>
                            <div class="row gutters-5 w-200px w-md-300px mw-100">
                                <div class="col-auto">
                                    <img src="{{ product_image($product) }}" alt="Image" class="size-50px img-fit"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                </div>
                                <div class="col">
                                    <span class="text-muted text-truncate-2">{{ $product->getTranslation('name') }}</span>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->categoryname ?: (optional($product->category)->getTranslation('name') ?? '—') }}</td>
                        <td>
                            <strong>{{translate('Num of Sale')}}:</strong> {{ $product->num_of_sale }} {{translate('times')}} </br>
                            <strong>{{translate('Rating')}}:</strong> {{ $product->rating }} </br>
                        </td>
                        <td>
                            @php
                                $qty = (int) $product->vendor_stock;
                            @endphp
                            {{ $qty }}
                            {{-- Same threshold as the "Low Stock" filter in ProductController --}}
                            @if($qty <= 5)
                                <span class="badge badge-inline badge-danger">Low</span>
                            @endif
                        </td>
                        <td>
                            <input type="number" min="0" class="form-control form-control-sm w-60px"
                                value="{{ (int) $product->vendor_stock }}"
                                onchange="update_quantity(this, {{ $product->id }})"
                                title="{{ translate('Editable stock quantity') }}">
                        </td>
                        <td>{{ single_price($product->unit_price) }}</td>
                        <td>
                            <div class="input-group input-group-sm w-95px">
                                <input type="number" step="0.01" min="0" class="form-control form-control-sm"
                                    value="{{ $product->commission }}"
                                    onchange="update_commission(this, {{ $product->id }})"
                                    title="{{ translate('Editable commission %') }}">
                                <div class="input-group-append"><span class="input-group-text">%</span></div>
                            </div>
                        </td>
                        <td class="fw-600" id="product-total-{{ $product->id }}">{{ single_price(apply_commission($product, $product->unit_price)) }}</td>
                        <td>
                            <label class="aiz-switch aiz-switch-success mb-0">
                                <input onchange="update_todays_deal(this)" value="{{ $product->id }}" type="checkbox" <?php if ($product->todays_deal == 1) echo "checked"; ?> >
                                <span class="slider round"></span>
                            </label>
                        </td>
                        @if(get_setting('product_approve_by_admin') == 1 && $type == 'Seller')
                            <td>
                                <label class="aiz-switch aiz-switch-success mb-0">
                                    <input onchange="update_approved(this)" value="{{ $product->id }}" type="checkbox" <?php if ($product->approved == 1) echo "checked"; ?> >
                                    <span class="slider round"></span>
                                </label>
                            </td>
                        @endif
                        <td>
                            <label class="aiz-switch aiz-switch-success mb-0">
                                <input onchange="update_featured(this)" value="{{ $product->id }}" type="checkbox" <?php if ($product->featured == 1) echo "checked"; ?> >
                                <span class="slider round"></span>
                            </label>
                        </td>
                        <td class="text-right">
                            <div class="ap-actions">
                                <a class="btn btn-soft-info btn-icon btn-circle btn-sm"  href="{{ route('products.admin.details', $product->id) }}" title="{{ translate('View') }}">
                                    <i class="las la-eye"></i>
                                </a>
                                @can('product_edit')
                                    @if ($type == 'Seller')
                                        <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('products.seller.edit', ['id'=>$product->id, 'lang'=>env('DEFAULT_LANGUAGE')] )}}" title="{{ translate('Edit') }}">
                                            <i class="las la-edit"></i>
                                        </a>
                                    @else
                                        <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('products.admin.edit', ['id'=>$product->id, 'lang'=>env('DEFAULT_LANGUAGE')] )}}" title="{{ translate('Edit') }}">
                                            <i class="las la-edit"></i>
                                        </a>
                                    @endif
                                @endcan
                                {{-- Duplicate icon commented out per request.
                                @can('product_duplicate')
                                    <a class="btn btn-soft-warning btn-icon btn-circle btn-sm" href="{{route('products.duplicate', ['id'=>$product->id, 'type'=>$type]  )}}" title="{{ translate('Duplicate') }}">
                                        <i class="las la-copy"></i>
                                    </a>
                                @endcan
                                --}}
                                @can('product_delete')
                                    <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('products.destroy', $product->id)}}" title="{{ translate('Delete') }}">
                                        <i class="las la-trash"></i>
                                    </a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                        @include('backend.inc.empty_state', ['colspan' => 13])
                    @endforelse
                </tbody>
            </table>
            <div class="aiz-pagination">
                {{ $products->appends(request()->input())->links() }}
            </div>
        </div>
    </form>
</div>

</div>{{-- /.ap-list --}}

@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection


@section('script')
    <script type="text/javascript">
        
        $(document).on("change", ".check-all", function() {
            if(this.checked) {
                // Iterate each checkbox
                $('.check-one:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.check-one:checkbox').each(function() {
                    this.checked = false;
                });
            }
            ap_update_selection();
        });

        // Keep header checkbox + counter in sync with individual row checkboxes
        $(document).on("change", ".check-one", function() {
            var total = $('.check-one:checkbox').length;
            var checked = $('.check-one:checkbox:checked').length;
            $('.check-all').prop('checked', total > 0 && checked === total);
            ap_update_selection();
        });

        function ap_update_selection() {
            var count = $('.check-one:checkbox:checked').length;
            $('#ap-selected-count').text(count + ' {{ translate('selected') }}');
            $('#ap-bulk-bar').toggleClass('show', count > 0);
            $('#ap-bulk-action-btn').prop('disabled', count === 0);
        }

        $(document).ready(function(){
            //$('#container').removeClass('mainnav-lg').addClass('mainnav-sm');
        });

        function update_todays_deal(el){
            if(el.checked){
                var status = 1;
            }
            else{
                var status = 0;
            }
            $.post('{{ route('products.todays_deal') }}', {_token:'{{ csrf_token() }}', id:el.value, status:status}, function(data){
                if(data == 1){
                    AIZ.plugins.notify('success', '{{ translate('Todays Deal updated successfully') }}');
                }
                else{
                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
                }
            });
        }

        function update_published(el){
            if(el.checked){
                var status = 1;
            }
            else{
                var status = 0;
            }
            $.post('{{ route('products.published') }}', {_token:'{{ csrf_token() }}', id:el.value, status:status}, function(data){
                if(data == 1){
                    AIZ.plugins.notify('success', '{{ translate('Published products updated successfully') }}');
                }
                else{
                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
                }
            });
        }
        
        function update_approved(el){
            if(el.checked){
                var approved = 1;
            }
            else{
                var approved = 0;
            }
            $.post('{{ route('products.approved') }}', {
                _token      :   '{{ csrf_token() }}', 
                id          :   el.value, 
                approved    :   approved
            }, function(data){
                if(data == 1){
                    AIZ.plugins.notify('success', '{{ translate('Product approval update successfully') }}');
                }
                else{
                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
                }
            });
        }

        function update_featured(el){
            if(el.checked){
                var status = 1;
            }
            else{
                var status = 0;
            }
            $.post('{{ route('products.featured') }}', {_token:'{{ csrf_token() }}', id:el.value, status:status}, function(data){
                if(data == 1){
                    AIZ.plugins.notify('success', '{{ translate('Featured products updated successfully') }}');
                }
                else{
                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
                }
            });
        }

        function update_quantity(el, id){
            $.post('{{ route('products.update_quantity') }}', {_token:'{{ csrf_token() }}', id:id, quantity:el.value}, function(data){
                if(data == 1){
                    AIZ.plugins.notify('success', '{{ translate('Quantity updated successfully') }}');
                }
                else{
                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
                }
            });
        }

        function update_commission(el, id){
            $.post('{{ route('products.update_commission') }}', {_token:'{{ csrf_token() }}', id:id, commission:el.value}, function(data){
                if(data && data.status == 1){
                    $('#product-total-' + id).text(data.total);
                    AIZ.plugins.notify('success', '{{ translate('Commission updated successfully') }}');
                }
                else{
                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
                }
            });
        }

        function sort_products(el){
            $('#sort_products').submit();
        }
        
        function bulk_delete() {
            var data = new FormData($('#sort_products')[0]);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('bulk-product-delete')}}",
                type: 'POST',
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function (response) {
                    if(response == 1) {
                        location.reload();
                    }
                }
            });
        }

    </script>
@endsection
