{{--
    Empty-state row for admin list tables.

    Before this, a filter that matched nothing rendered an empty white box that
    read as a broken page. Use inside a @forelse's @empty branch:

        @forelse ($products as $product)
            <tr>...</tr>
        @empty
            @include('backend.inc.empty_state', ['colspan' => 13])
        @endforelse

    Options (all optional):
        colspan  int    — number of columns to span. Defaults to 100, which
                          browsers clamp to the real column count.
        heading  string — main line. Defaults to "No records found".
        message  string — supporting line.
        icon     string — Line Awesome class.

    When the request carries query parameters, a "Clear Filters" button is shown
    so a user who filtered themselves into an empty list can get back out.
--}}
@php
    $es_colspan = $colspan ?? 100;
    $es_heading = $heading ?? translate('No records found');
    $es_message = $message ?? null;
    $es_icon    = $icon    ?? 'las la-folder-open';
    $es_filtered = !empty(request()->getQueryString());
@endphp

<tr class="ap-empty-row">
    <td colspan="{{ $es_colspan }}">
        <div class="ap-empty">
            <span class="ap-empty-icon"><i class="{{ $es_icon }}"></i></span>
            <p class="ap-empty-heading">{{ $es_heading }}</p>
            @if ($es_message)
                <p class="ap-empty-message">{{ $es_message }}</p>
            @elseif ($es_filtered)
                <p class="ap-empty-message">{{ translate('No results match the current filters.') }}</p>
            @endif
            @if ($es_filtered)
                <a href="{{ url()->current() }}" class="btn btn-sm btn-soft-primary">
                    <i class="las la-times"></i> {{ translate('Clear Filters') }}
                </a>
            @endif
        </div>
    </td>
</tr>
