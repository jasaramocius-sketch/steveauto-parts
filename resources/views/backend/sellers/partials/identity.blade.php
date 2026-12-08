{{-- Avatar + shop name + owner. Expects $shop, $user. Optional $size ('lg'). --}}
@php
    $id_initial = mb_substr(trim($shop->name ?: $user->name), 0, 1) ?: '?';
    $id_logo = $shop->logo ?: $user->avatar_original;
@endphp
<div class="ap-entity">
    <span class="ap-avatar {{ ($size ?? null) == 'lg' ? 'ap-avatar-lg' : '' }}">
        @if ($id_logo)
            <img src="{{ uploaded_asset($id_logo) }}" alt="" onerror="this.remove()">
        @endif
        {{ $id_initial }}
    </span>
    <span class="ap-entity-text">
        @if (($size ?? null) == 'lg')
            <span class="ap-entity-title fs-18">{{ $shop->name ?: translate('Unnamed shop') }}</span>
        @else
            <a href="{{ route('sellers.show', $shop->id) }}" class="ap-entity-title">{{ $shop->name ?: translate('Unnamed shop') }}</a>
        @endif
        <span class="ap-entity-sub">{{ $user->name }}</span>
    </span>
</div>
