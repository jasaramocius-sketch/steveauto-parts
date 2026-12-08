@extends('backend.layouts.app')

@section('content')

@include('backend.inc.page_header', [
    'title'  => translate('Add New Seller'),
    'crumbs' => [
        translate('People')  => null,
        translate('Sellers') => route('sellers.index'),
    ],
])

<form action="{{ route('sellers.store') }}" method="POST" autocomplete="off">
    @csrf
    @include('backend.sellers.partials.form', ['shop' => null])
</form>

@endsection
