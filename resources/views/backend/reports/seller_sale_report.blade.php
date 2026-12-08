@extends('backend.layouts.app')

@section('content')
@include('backend.inc.page_header', [
    'title'  => translate('Seller Based Selling Report'),
    'crumbs' => [ translate('Files & Reports') => null ],
])

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('seller_sale_report.index') }}" method="GET">
                    <div class="form-group row offset-lg-2">
                        <label class="col-md-3 col-form-label">{{translate('Sort by verificarion status')}} :</label>
                        <div class="col-md-5">
                            <select class="from-control aiz-selectpicker" name="verification_status" required>
                                <option value="">{{ translate('Choose Status') }}</option>
                               <option value="1" @if($sort_by == '1') selected @endif>{{ translate('Approved') }}</option>
                               <option value="0" @if($sort_by == '0') selected @endif>{{ translate('Non Approved') }}</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary" type="submit">{{ translate('Filter') }}</button>
                        </div>
                    </div>
                </form>

                <table class="table table-bordered aiz-table mb-0">
                    <thead>
                        <tr>
                            <th>{{ translate('Seller Name') }}</th>
                            <th data-breakpoints="lg">{{ translate('Shop Name') }}</th>
                            <th data-breakpoints="lg">{{ translate('Number of Product Sale') }}</th>
                            <th>{{ translate('Order Amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sellers as $key => $seller)
                            @if($seller != null)
                                <tr>
                                    <td>{{ $seller->user->name }}</td>
                                    @if($seller->shop != null)
                                        <td>{{ $seller->name }}</td>
                                    @else
                                        <td>--</td>
                                    @endif
                                    <td>
                                        {{-- Units sold, from order lines (products carry no num_of_sale) --}}
                                        {{ (int) \App\Models\OrderDetail::where('seller_id', $seller->user->id)->sum('quantity') }}
                                    </td>
                                    <td>
                                        {{ single_price(\App\Models\OrderDetail::where('seller_id', $seller->user->id)->sum('price')) }}
                                    </td>
                                </tr>
                            @endif
                        @empty
                            @include('backend.inc.empty_state', ['colspan' => 4])
                        @endforelse
                    </tbody>
                </table>
                <div class="aiz-pagination mt-4">
                    {{ $sellers->appends(request()->input())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
