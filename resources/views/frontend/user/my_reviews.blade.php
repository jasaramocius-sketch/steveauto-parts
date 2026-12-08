@extends('frontend.layouts.user_panel')

@section('panel_content')
    <!-- Titlebar -->
    <div class="aiz-titlebar mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="fs-20 fw-700 text-dark">{{ translate('Reviews') }}</h1>
            </div>
        </div>
    </div>

    <div class="card rounded-0 shadow-none border">
        <div class="card-header">
            {{-- Filter tabs --}}
            <ul class="nav nav-tabs border-0">
                <li class="nav-item">
                    <a class="nav-link {{ $filter == 'all' ? 'active fw-700' : '' }}" href="{{ route('my_reviews.index', ['filter' => 'all']) }}">
                        {{ translate('All') }} <span class="badge badge-inline badge-primary">{{ $counts['all'] }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $filter == 'pending' ? 'active fw-700' : '' }}" href="{{ route('my_reviews.index', ['filter' => 'pending']) }}">
                        {{ translate('Pending') }} <span class="badge badge-inline badge-warning">{{ $counts['pending'] }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $filter == 'reviewed' ? 'active fw-700' : '' }}" href="{{ route('my_reviews.index', ['filter' => 'reviewed']) }}">
                        {{ translate('Reviewed') }} <span class="badge badge-inline badge-success">{{ $counts['reviewed'] }}</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="card-body">
            @if (count($products) > 0)
                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ translate('Product') }}</th>
                            <th data-breakpoints="md">{{ translate('Your Rating') }}</th>
                            <th data-breakpoints="lg">{{ translate('Your Review') }}</th>
                            <th class="text-right">{{ translate('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $key => $product)
                            @php $review = $reviews->get($product->id); @endphp
                            <tr>
                                <td>{{ ($key + 1) + ($products->currentPage() - 1) * $products->perPage() }}</td>
                                <td>
                                    <a href="{{ route('product', $product->slug) }}" target="_blank" class="text-reset">
                                        {{ $product->getTranslation('name') }}
                                    </a>
                                </td>
                                <td>
                                    @if ($review != null)
                                        <span class="rating rating-sm">
                                            @for ($i = 0; $i < $review->rating; $i++)
                                                <i class="las la-star active text-warning"></i>
                                            @endfor
                                            @for ($i = 0; $i < 5 - $review->rating; $i++)
                                                <i class="las la-star text-secondary"></i>
                                            @endfor
                                        </span>
                                    @else
                                        <span class="badge badge-inline badge-warning">{{ translate('Pending') }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($review != null)
                                        <span class="text-secondary">{{ \Illuminate\Support\Str::limit($review->comment, 60) }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    @if ($review != null)
                                        <a href="javascript:void(0);" onclick="product_review('{{ $product->id }}')"
                                            class="btn btn-soft-primary btn-sm rounded-0">{{ translate('View Review') }}</a>
                                    @else
                                        <a href="javascript:void(0);" onclick="product_review('{{ $product->id }}')"
                                            class="btn btn-primary btn-sm rounded-0">{{ translate('Review') }}</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center p-4">
                    <img class="mw-100 h-150px" src="{{ static_asset('assets/img/nothing.svg') }}" alt="Image">
                    <h5 class="mb-0 h6 mt-3">{{ translate("Nothing to show here") }}</h5>
                </div>
            @endif

            <div class="aiz-pagination mt-3">
                {{ $products->appends(request()->input())->links() }}
            </div>
        </div>
    </div>
@endsection

@section('modal')
    <!-- Product Review Modal -->
    <div class="modal fade" id="product-review-modal">
        <div class="modal-dialog">
            <div class="modal-content" id="product-review-modal-content">
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        function product_review(product_id) {
            $.post('{{ route('product_review_modal') }}', {
                _token: '{{ csrf_token() }}',
                product_id: product_id
            }, function(data) {
                $('#product-review-modal-content').html(data);
                $('#product-review-modal').modal('show', {
                    backdrop: 'static'
                });
                AIZ.extra.inputRating();
            });
        }
    </script>
@endsection
