@extends('backend.layouts.app')

@section('content')

@include('backend.inc.page_header', [
    'title'  => translate('Commission History report'),
    'crumbs' => [ translate('Files & Reports') => null ],
])

<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            @include('backend.reports.partials.commission_history_section')
        </div>
    </div>
</div>

@endsection