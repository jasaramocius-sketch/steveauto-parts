@extends('backend.layouts.app')

@section('content')

@include('backend.inc.page_header', [
    'title'  => translate('Flash Deal Information'),
    'crumbs' => [
        translate('Content & Marketing') => null,
        translate('Flash Deals') => route('flash_deals.index'),
    ],
])

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card">
            <div class="card-body p-0">
              {{-- Language tabs hidden: the store runs in English only. Un-comment this block to bring them back. --}}
              {{--
              <ul class="nav nav-tabs nav-fill border-light">
                @foreach (\App\Models\Language::all() as $key => $language)
                  <li class="nav-item">
                    <a class="nav-link text-reset @if ($language->code == $lang) active @else bg-soft-dark border-light border-left-0 @endif py-3" href="{{ route('flash_deals.edit', ['id'=>$flash_deal->id, 'lang'=> $language->code] ) }}">
                      <img src="{{ static_asset('assets/img/flags/'.$language->code.'.png') }}" height="11" class="mr-1">
                      <span>{{$language->name}}</span>
                    </a>
                  </li>
                 @endforeach
              </ul>
              --}}
              <form class="p-4" action="{{ route('flash_deals.update', $flash_deal->id) }}" method="POST">
                @csrf
                  <input type="hidden" name="_method" value="PATCH">
                  <input type="hidden" name="lang" value="{{ $lang }}">

                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label" for="name">{{translate('Title')}} <i class="las la-language text-danger" title="{{translate('Translatable')}}"></i></label>
                        <div class="col-sm-9">
                            <input type="text" placeholder="{{translate('Title')}}" id="name" name="title" value="{{ $flash_deal->getTranslation('title', $lang) }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label" for="background_color">{{translate('Background Color')}}<small>({{ translate('Hexa-code') }})</small></label>
                        <div class="col-sm-9">
                            <input type="text" placeholder="{{translate('#0000ff')}}" id="background_color" name="background_color" value="{{ $flash_deal->background_color }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-lg-3 col-from-label" for="text_color">{{translate('Text Color')}}</label>
                        <div class="col-lg-9">
                            <select name="text_color" id="text_color" class="form-control demo-select2" required>
                                <option value="">Select One</option>
                                <option value="white" @if ($flash_deal->text_color == 'white') selected @endif>{{translate('White')}}</option>
                                <option value="dark" @if ($flash_deal->text_color == 'dark') selected @endif>{{translate('Dark')}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label" for="signinSrEmail">{{translate('Banner')}}</label>
                        <div class="col-md-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
                                </div>
                                <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                                <input type="hidden" name="banner" value="{{ $flash_deal->banner }}" class="selected-files">
                            </div>
                            <div class="file-preview box sm">
                            </div>
                        </div>
                    </div>

                    @php
                      $start_date = date('d-m-Y H:i:s', $flash_deal->start_date);
                      $end_date = date('d-m-Y H:i:s', $flash_deal->end_date);
                    @endphp

                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label" for="start_date">{{translate('Date')}}</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control aiz-date-range" value="{{ $start_date.' to '.$end_date }}" name="date_range" placeholder="{{ translate('Select Date') }}" data-time-picker="true" data-format="DD-MM-Y HH:mm:ss" data-separator=" to " autocomplete="off" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label" for="products">{{translate('Products')}}</label>
                        <div class="col-sm-9">
                            @php
                                $selected_ids = $flash_deal->flash_deal_products->pluck('product_id')->toArray();
                                $selected_products = \App\Models\Product::whereIn('id', $selected_ids)->get(['id', 'name']);
                            @endphp
                            <select name="products[]" id="products" class="d-none" multiple>
                                @foreach($selected_products as $product)
                                    <option value="{{ $product->id }}" selected>{{ $product->getTranslation('name') }}</option>
                                @endforeach
                            </select>
                            <div class="position-relative">
                                <input type="text" id="product_search" class="form-control" autocomplete="off" placeholder="{{ translate('Type at least 2 characters to search products') }}">
                                <div id="product_search_results" class="list-group position-absolute w-100 shadow-sm" style="display:none; z-index:1000; max-height:260px; overflow-y:auto;"></div>
                            </div>
                            <div id="selected_products" class="d-flex flex-wrap mt-2">
                                @foreach($selected_products as $product)
                                    <span class="badge badge-soft-primary p-2 mr-2 mb-2 d-inline-flex align-items-center" data-id="{{ $product->id }}">{{ $product->getTranslation('name') }}<a href="javascript:void(0)" class="ml-2 text-reset remove-product">&times;</a></span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-danger">
                        {{ translate('If any product has discount or exists in another flash deal, the discount will be replaced by this discount & time limit.') }}
                    </div>

                    <br>
                    <div class="form-group" id="discount_table">

                    </div>

                    <div class="form-group mb-0 text-right">
                        <button type="submit" class="btn btn-primary">{{translate('Save')}}</button>
                    </div>
                  </form>
              </div>
        </div>
    </div>
</div>

@endsection

@section('script')
    <script type="text/javascript">
        $(document).ready(function(){
            var searchUrl   = '{{ route('flash_deals.search_products') }}';
            var discountUrl = '{{ route('flash_deals.product_discount_edit') }}';
            var flashDealId = {{ $flash_deal->id }};
            var csrf        = '{{ csrf_token() }}';
            var searchTimer = null;

            function refreshDiscountTable(){
                var product_ids = $('#products').val() || [];
                if(product_ids.length > 0){
                    $.post(discountUrl, {_token: csrf, product_ids: product_ids, flash_deal_id: flashDealId}, function(data){
                        $('#discount_table').html(data);
                        AIZ.plugins.fooTable();
                    });
                } else {
                    $('#discount_table').html(null);
                }
            }

            function addProduct(id, text){
                if($('#products option[value="'+id+'"]').length > 0){ return; }
                $('#products').append($('<option>', {value: id, text: text, selected: true}));
                var chip = $('<span class="badge badge-soft-primary p-2 mr-2 mb-2 d-inline-flex align-items-center"></span>')
                    .attr('data-id', id).text(text);
                $('<a href="javascript:void(0)" class="ml-2 text-reset remove-product">&times;</a>').appendTo(chip);
                $('#selected_products').append(chip);
                refreshDiscountTable();
            }

            $('#selected_products').on('click', '.remove-product', function(){
                var chip = $(this).closest('[data-id]');
                var id = chip.attr('data-id');
                $('#products option[value="'+id+'"]').remove();
                chip.remove();
                refreshDiscountTable();
            });

            $('#product_search').on('keyup', function(){
                var term = $(this).val().trim();
                clearTimeout(searchTimer);
                if(term.length < 2){ $('#product_search_results').hide().empty(); return; }
                searchTimer = setTimeout(function(){
                    $.get(searchUrl, {q: term}, function(data){
                        var box = $('#product_search_results').empty();
                        if(!data.results || data.results.length === 0){
                            box.append('<span class="list-group-item text-muted">{{ translate('No products found') }}</span>');
                        } else {
                            $.each(data.results, function(i, item){
                                $('<a href="javascript:void(0)" class="list-group-item list-group-item-action"></a>')
                                    .text(item.text).attr('data-id', item.id).attr('data-text', item.text).appendTo(box);
                            });
                        }
                        box.show();
                    });
                }, 300);
            });

            $('#product_search_results').on('click', 'a', function(){
                addProduct($(this).attr('data-id'), $(this).attr('data-text'));
                $('#product_search').val('');
                $('#product_search_results').hide().empty();
            });

            $(document).on('click', function(e){
                if(!$(e.target).closest('#product_search, #product_search_results').length){
                    $('#product_search_results').hide();
                }
            });

            // Load discount rows for products already in this deal
            refreshDiscountTable();
        });
    </script>
@endsection
