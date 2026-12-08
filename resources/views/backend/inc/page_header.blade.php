{{--
    Shared admin page header — breadcrumb, title, optional actions.

    Replaces the three competing patterns that were in use (.aiz-titlebar,
    a card-header <h5>, and bare <h1 class="h6">) with one component, and
    replaces the JS back-arrow hack in layouts/app.blade.php with a real link.

    Usage:

        @include('backend.inc.page_header', [
            'title'  => translate('Add New Product'),
            'crumbs' => [
                translate('Catalog')  => null,                  // plain text
                translate('Products') => route('products.all'), // link
            ],
        ])

    Primary actions ("Add New X") go beside the title via a section, which must
    be declared BEFORE the include so Blade has collected it:

        @section('page_actions')
            <a href="{{ route('brands.create') }}" class="btn btn-primary btn-sm">
                <i class="las la-plus"></i> {{ translate('Add New Brand') }}
            </a>
        @endsection

        @include('backend.inc.page_header', [...])

    Table-scoped controls (bulk action, clear filter, export) stay in the card
    header with the table they operate on.

    Options:
        title    (required) string  — page title, also the final breadcrumb
        crumbs   (optional) array   — [label => url|null], ordered ancestor first
        actions  (optional) string  — raw HTML right of the title; alternative
                                      to the 'page_actions' section
        back     (optional) string  — back-arrow URL; defaults to the last
                                      linked crumb. Pass false to suppress.
--}}
@php
    $ph_crumbs  = $crumbs  ?? [];
    $ph_back    = $back    ?? null;

    // Actions come from the 'page_actions' section, or an explicit HTML string.
    $ph_actions = $actions ?? null;
    if ($ph_actions === null) {
        $ph_section = trim($__env->yieldContent('page_actions'));
        $ph_actions = $ph_section !== '' ? $ph_section : null;
    }

    // Default the back arrow to the nearest linked ancestor, so drill-down
    // pages get a real parent link instead of window.history.back().
    if ($ph_back === null) {
        foreach ($ph_crumbs as $ph_label => $ph_url) {
            if (!empty($ph_url)) {
                $ph_back = $ph_url;
            }
        }
    }
@endphp

<div class="ap-page-header">
    @if (!empty($ph_crumbs))
        <nav class="ap-breadcrumb" aria-label="{{ translate('Breadcrumb') }}">
            @foreach ($ph_crumbs as $ph_label => $ph_url)
                @if (!empty($ph_url))
                    <a href="{{ $ph_url }}">{{ $ph_label }}</a>
                @else
                    <span>{{ $ph_label }}</span>
                @endif
                <span class="sep" aria-hidden="true">/</span>
            @endforeach
            <span class="current" aria-current="page">{{ $title }}</span>
        </nav>
    @endif

    <div class="ap-page-header-row">
        <h1 class="ap-page-title">
            @if (!empty($ph_back))
                <a href="{{ $ph_back }}" class="ap-back-link" title="{{ translate('Back') }}" aria-label="{{ translate('Back') }}">
                    <i class="las la-arrow-left"></i>
                </a>
            @endif
            <span>{{ $title }}</span>
        </h1>

        @if (!empty($ph_actions))
            <div class="ap-page-actions">{!! $ph_actions !!}</div>
        @endif
    </div>
</div>
