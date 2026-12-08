{{--
    Search bar for list pages that had no way to filter at all.

    Self-contained: it carries its own GET form, so it can be dropped straight
    after a card's opening tag without having to wrap the table in a form.

        @include('backend.inc.list_filter', [
            'placeholder' => translate('Type name & hit Enter'),
        ])

    The matching controller does:

        $sort_search = null;
        $items = Model::query();
        if ($request->filled('search')) {
            $sort_search = $request->search;
            $items = $items->where('name', 'like', '%' . $sort_search . '%');
        }
        $items = $items->paginate(15);

    Options:
        placeholder (optional) string — input placeholder
        label       (optional) string — field label, defaults to "Search"
--}}
@php
    $lf_placeholder = $placeholder ?? translate('Type & hit Enter');
    $lf_label       = $label       ?? translate('Search');
@endphp

<div class="card-header">
    <form action="{{ url()->current() }}" method="GET" class="w-100">
        <div class="row gutters-5 w-100 align-items-end">
            <div class="col-lg-3 col-md-4 col-6 mb-2">
                <label class="fs-12 text-muted mb-1">{{ $lf_label }}</label>
                <input type="text" class="form-control form-control-sm" name="search"
                       value="{{ request('search') }}" placeholder="{{ $lf_placeholder }}">
            </div>
            <div class="col-lg-auto col-md-4 col-6 mb-2 ml-lg-auto d-flex align-items-end">
                <button type="submit" class="btn btn-primary btn-sm btn-block">{{ translate('Filter') }}</button>
            </div>
            @if (request()->filled('search'))
                <div class="col-lg-auto col-md-4 col-6 mb-2 d-flex align-items-end">
                    <a href="{{ url()->current() }}" class="btn btn-sm btn-soft-danger btn-block"
                       title="{{ translate('Clear all filters') }}">
                        <i class="las la-times"></i> {{ translate('Clear') }}
                    </a>
                </div>
            @endif
        </div>
    </form>
</div>
