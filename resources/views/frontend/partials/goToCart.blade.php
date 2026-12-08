@php
    if (auth()->user() != null) {
        $cart_count = \App\Models\Cart::where('user_id', Auth::user()->id)->count();
    } else {
        $temp_user_id = Session()->get('temp_user_id');
        $cart_count = $temp_user_id
            ? \App\Models\Cart::where('temp_user_id', $temp_user_id)->count()
            : 0;
    }
@endphp
<a href="{{ route('cart') }}" class="d-flex align-items-center text-dark"
   data-toggle="tooltip" data-title="{{ translate('Cart') }}" data-placement="top">
    <span class="position-relative d-inline-block">
        <i class="las la-shopping-cart la-flip-horizontal la-2x"></i>
        <span class="badge badge-primary badge-inline badge-pill absolute-top-right--10px cart-count-badge @if($cart_count == 0) d-none @endif">
            <span class="cart-count">{{ $cart_count }}</span>
        </span>
    </span>
</a>
