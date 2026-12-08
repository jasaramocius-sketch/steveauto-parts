@extends('backend.layouts.app')

@section('content')

<div class="mb-3 text-right">
    <a href="{{ route('blog-category.index') }}" class="btn btn-soft-primary">
        <i class="las la-angle-left"></i> {{ translate('Back to Blog Categories') }}
    </a>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
@include('backend.inc.page_header', [
    'title'  => translate('Blog Category Information'),
    'crumbs' => [ translate('Content & Marketing') => null ],
])

        <div class="card">
            <div class="card-body">
                <form id="add_form" class="form-horizontal" action="{{ route('blog-category.update', $cateogry->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{translate('Name')}}</label>
                        <div class="col-md-9">
                            <input type="text" placeholder="{{translate('Name')}}" id="category_name" name="category_name" value="{{ $cateogry->category_name }}" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="form-group mb-0 text-right">
                        <button type="submit" class="btn btn-primary">
                            {{translate('Save')}}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
