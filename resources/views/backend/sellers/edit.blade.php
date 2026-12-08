@extends('backend.layouts.app')

@section('content')

@include('backend.inc.page_header', [
    'title'  => translate('Edit Seller'),
    'crumbs' => [
        translate('People')  => null,
        translate('Sellers') => route('sellers.index'),
        ($shop->name ?: $shop->user->name) => route('sellers.show', $shop->id),
    ],
])

<form action="{{ route('sellers.update', $shop->id) }}" method="POST" autocomplete="off">
    @csrf
    @method('PATCH')
    @include('backend.sellers.partials.form', ['shop' => $shop])
</form>

@endsection
