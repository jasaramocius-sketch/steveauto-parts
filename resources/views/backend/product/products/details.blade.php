@extends('backend.layouts.app')

@section('content')


@include('backend.inc.page_header', [
    'title'  => translate('Product Details'),
    'crumbs' => [
        translate('Catalog') => null,
        translate('Products') => route('products.all'),
    ],
])
@php
    $imgList = collect(product_image_list($product));
    $mainImg = $imgList->first();
@endphp

{{-- =================== Scoped details styles =================== --}}
<style>
    :root{
        --pd-navy:#2c4a7c;
        --pd-navy-dark:#1f3658;
        --pd-ink:#2b3445;
        --pd-muted:#8a93a6;
        --pd-border:#eaecf1;
        --pd-bg:#f6f8fb;
    }
    .pd-wrap{ color:var(--pd-ink); }
    .pd-head{
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:12px; margin-bottom:20px;
    }
    .pd-head h1{ font-size:1.5rem; font-weight:700; margin:0; color:var(--pd-ink); }
    .pd-head .breadcrumb-mini{ font-size:.8rem; color:var(--pd-muted); margin-top:2px; }
    .pd-card{
        background:#fff; border:1px solid var(--pd-border); border-radius:14px;
        box-shadow:0 4px 18px rgba(44,74,124,.06); overflow:hidden; margin-bottom:22px;
    }
    .pd-card-head{
        padding:16px 20px; border-bottom:1px solid var(--pd-border);
        font-weight:700; font-size:1rem; color:var(--pd-navy-dark);
        display:flex; align-items:center; gap:8px;
    }
    .pd-card-body{ padding:20px; }
    .pd-gallery-main{
        width:100%; border:1px solid var(--pd-border); border-radius:12px;
        background:var(--pd-bg); aspect-ratio:1/1; object-fit:contain; padding:10px;
    }
    .pd-thumbs{ display:flex; flex-wrap:wrap; gap:8px; margin-top:12px; }
    .pd-thumbs img{
        width:60px; height:60px; object-fit:cover; border-radius:8px; cursor:pointer;
        border:2px solid transparent; background:var(--pd-bg);
    }
    .pd-thumbs img.active{ border-color:var(--pd-navy); }
    .pd-info-table{ width:100%; }
    .pd-info-table td{ padding:9px 0; vertical-align:top; border-bottom:1px dashed var(--pd-border); }
    .pd-info-table tr:last-child td{ border-bottom:none; }
    .pd-info-table .lbl{ color:var(--pd-muted); font-weight:600; width:42%; font-size:.85rem; }
    .pd-info-table .val{ font-weight:600; color:var(--pd-ink); }
    .pd-badges{ display:flex; flex-wrap:wrap; gap:8px; margin-top:6px; }
    .pd-price{ font-size:1.6rem; font-weight:800; color:var(--pd-navy); }
    .pd-editcard .form-label{ font-weight:600; color:var(--pd-ink); margin-bottom:6px; }
    .pd-desc{ line-height:1.7; color:#4a5568; }
</style>

<div class="pd-wrap">

    {{-- ============ Header ============ --}}
    <div class="pd-head">
        <div>
            <h1>{{ $product->getTranslation('name') }}</h1>
            <div class="breadcrumb-mini">
                <a href="{{ route('products.all') }}">{{ translate('Products') }}</a>
                <span class="mx-1">/</span> {{ translate('Product Details') }}
            </div>
        </div>
        <div class="d-flex align-items-center" style="gap:8px;">
            <a href="{{ route('products.all') }}" class="btn btn-soft-secondary btn-sm">
                <i class="las la-arrow-left"></i> {{ translate('Back') }}
            </a>
            @can('product_edit')
                <a href="{{ route('products.admin.edit', ['id'=>$product->id, 'lang'=>env('DEFAULT_LANGUAGE')]) }}" class="btn btn-primary btn-sm">
                    <i class="las la-edit"></i> {{ translate('Edit Product') }}
                </a>
            @endcan
            @can('product_delete')
                <a href="#" class="btn btn-soft-danger btn-sm confirm-delete" data-href="{{ route('products.destroy', $product->id) }}" title="{{ translate('Delete') }}">
                    <i class="las la-trash"></i> {{ translate('Delete') }}
                </a>
            @endcan
        </div>
    </div>

    <div class="row">
        {{-- ============ Left: gallery ============ --}}
        <div class="col-lg-5">
            <div class="pd-card">
                <div class="pd-card-head"><i class="las la-image"></i> {{ translate('Product Images') }}</div>
                <div class="pd-card-body">
                    <img id="pdMainImg" class="pd-gallery-main"
                        src="{{ $mainImg ? product_asset($mainImg) : static_asset('assets/img/placeholder.jpg') }}"
                        alt="{{ $product->getTranslation('name') }}"
                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                    @if($imgList->count() > 1)
                        <div class="pd-thumbs">
                            @foreach($imgList as $idx => $img)
                                <img src="{{ product_asset($img) }}"
                                    class="{{ $idx === 0 ? 'active' : '' }}"
                                    onclick="pdSwapImg(this, '{{ product_asset($img) }}')"
                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- ============ Editable: Quantity & Commission ============ --}}
            <div class="pd-card pd-editcard">
                <div class="pd-card-head"><i class="las la-sliders-h"></i> {{ translate('Stock & Commission') }}</div>
                <div class="pd-card-body">
                    <div class="form-group">
                        <label class="form-label">{{ translate('Quantity') }} ({{ translate('Stock') }})</label>
                        <input type="number" min="0" id="pdQuantity" class="form-control"
                            value="{{ $product->vendor_stock }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ translate('Commission') }} (%)</label>
                        <div class="input-group">
                            <input type="number" step="0.01" min="0" id="pdCommission" class="form-control"
                                value="{{ $product->commission }}">
                            <div class="input-group-append"><span class="input-group-text">%</span></div>
                        </div>
                    </div>
                    <button type="button" id="pdSaveBtn" class="btn btn-primary btn-block">
                        <i class="las la-save"></i> {{ translate('Save Changes') }}
                    </button>
                </div>
            </div>
        </div>

        {{-- ============ Right: info ============ --}}
        <div class="col-lg-7">
            <div class="pd-card">
                <div class="pd-card-head"><i class="las la-info-circle"></i> {{ translate('Product Information') }}</div>
                <div class="pd-card-body">
                    <div class="pd-price mb-1">{{ single_price($product->unit_price) }}</div>
                    <div class="pd-badges mb-3">
                        <span class="badge badge-inline {{ $product->published ? 'badge-success' : 'badge-secondary' }}">
                            {{ $product->published ? translate('Published') : translate('Unpublished') }}
                        </span>
                        <span class="badge badge-inline {{ $product->approved ? 'badge-success' : 'badge-warning' }}">
                            {{ $product->approved ? translate('Approved') : translate('Pending') }}
                        </span>
                        @if($product->featured)
                            <span class="badge badge-inline badge-info">{{ translate('Featured') }}</span>
                        @endif
                        @if($product->vendor_stock <= $product->low_stock_quantity)
                            <span class="badge badge-inline badge-danger">{{ translate('Low Stock') }}</span>
                        @endif
                    </div>

                    <table class="pd-info-table">
                        <tr><td class="lbl">{{ translate('Category') }}</td><td class="val">{{ optional($product->category)->getTranslation('name') ?? '—' }}</td></tr>
                        <tr><td class="lbl">{{ translate('Brand') }}</td><td class="val">{{ optional($product->brand)->getTranslation('name') ?? '—' }}</td></tr>
                        <tr><td class="lbl">{{ translate('Part Number') }}</td><td class="val">{{ $product->part_number ?: '—' }}</td></tr>
                        <tr><td class="lbl">{{ translate('Base Price') }}</td><td class="val">{{ single_price($product->unit_price) }}</td></tr>
                        <tr><td class="lbl">{{ translate('Core Price') }}</td><td class="val">{{ $product->core_price !== null ? single_price($product->core_price) : '—' }}</td></tr>
                        <tr><td class="lbl">{{ translate('Cost') }}</td><td class="val">{{ $product->cost !== null ? single_price($product->cost) : '—' }}</td></tr>
                        <tr><td class="lbl">{{ translate('Quantity') }} ({{ translate('Stock') }})</td><td class="val">{{ $product->vendor_stock }}</td></tr>
                        <tr><td class="lbl">{{ translate('Weight') }}</td><td class="val">{{ $product->weight ?: '—' }}</td></tr>
                        <tr><td class="lbl">{{ translate('Num of Sale') }}</td><td class="val">{{ $product->num_of_sale }} {{ translate('times') }}</td></tr>
                        <tr><td class="lbl">{{ translate('Rating') }}</td><td class="val">{{ $product->rating }}</td></tr>
                        <tr><td class="lbl">{{ translate('Added By') }}</td><td class="val">{{ ucfirst($product->added_by) }} {{ optional($product->user)->name ? '('.optional($product->user)->name.')' : '' }}</td></tr>
                    </table>
                </div>
            </div>

            @if($product->getTranslation('description'))
            <div class="pd-card">
                <div class="pd-card-head"><i class="las la-align-left"></i> {{ translate('Description') }}</div>
                <div class="pd-card-body">
                    <div class="pd-desc">{!! $product->getTranslation('description') !!}</div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection

@section('script')
<script type="text/javascript">
    function pdSwapImg(el, src){
        document.getElementById('pdMainImg').src = src;
        document.querySelectorAll('.pd-thumbs img').forEach(function(t){ t.classList.remove('active'); });
        el.classList.add('active');
    }

    $(document).on('click', '#pdSaveBtn', function(){
        var $btn = $(this);
        var quantity = $('#pdQuantity').val();
        var commission = $('#pdCommission').val();
        $btn.prop('disabled', true);

        var reqQty = $.post('{{ route('products.update_quantity') }}', {
            _token: '{{ csrf_token() }}', id: {{ $product->id }}, quantity: quantity
        });
        var reqComm = $.post('{{ route('products.update_commission') }}', {
            _token: '{{ csrf_token() }}', id: {{ $product->id }}, commission: commission
        });

        $.when(reqQty, reqComm).done(function(){
            AIZ.plugins.notify('success', '{{ translate('Product updated successfully') }}');
        }).fail(function(){
            AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
        }).always(function(){
            $btn.prop('disabled', false);
        });
    });
</script>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
