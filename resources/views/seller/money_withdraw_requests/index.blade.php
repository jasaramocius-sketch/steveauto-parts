@extends('seller.layouts.app')

@section('panel_content')

    @include('backend.inc.page_header', ['title' => translate('Money Withdraw'), 'back' => false])

    @php $mw_balance = (float) Auth::user()->shop->admin_to_pay; @endphp
    <div class="row gutters-10 mb-2">
        <div class="col-md-6 mb-3">
            <div class="ap-kpi {{ $mw_balance < 0 ? 'k-red' : 'k-amber' }}">
                <span class="ap-kpi-icon"><i class="las la-wallet"></i></span>
                <div>
                    <div class="ap-kpi-label">{{ $mw_balance < 0 ? translate('Due to Admin') : translate('Pending Balance') }}</div>
                    <div class="ap-kpi-value">{{ single_price(abs($mw_balance)) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <a href="javascript:void(0)" onclick="show_request_modal()" class="ap-kpi k-green">
                <span class="ap-kpi-icon"><i class="las la-plus"></i></span>
                <div>
                    <div class="ap-kpi-value fs-16">{{ translate('Send Withdraw Request') }}</div>
                    <div class="fs-12 text-muted">{{ translate('Ask the store to pay out your balance') }}</div>
                </div>
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0 h6">{{ translate('Withdraw Request history')}}</h5>
        </div>
          <div class="card-body">
              <table class="table aiz-table mb-0">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>{{ translate('Date') }}</th>
                          <th>{{ translate('Amount')}}</th>
                          <th data-breakpoints="lg">{{ translate('Status')}}</th>
                          <th data-breakpoints="lg" width="60%">{{ translate('Message')}}</th>
                      </tr>
                  </thead>
                  <tbody>
                      @foreach ($seller_withdraw_requests as $key => $seller_withdraw_request)
                          <tr>
                              <td>{{ $key+1 }}</td>
                              <td>{{ date('d-m-Y', strtotime($seller_withdraw_request->created_at)) }}</td>
                              <td>{{ single_price($seller_withdraw_request->amount) }}</td>
                              <td>
                                  @if ($seller_withdraw_request->status == 1)
                                      <span class=" badge badge-inline badge-success" >{{ translate('Paid')}}</span>
                                  @else
                                      <span class=" badge badge-inline badge-info" >{{ translate('Pending')}}</span>
                                  @endif
                              </td>
                              <td>
                                  {{ $seller_withdraw_request->message }}
                              </td>
                          </tr>
                      @endforeach
                  </tbody>
              </table>
              <div class="aiz-pagination">
                  {{ $seller_withdraw_requests->links() }}
              </div>
          </div>
    </div>
@endsection

@section('modal')
    <div class="modal fade" id="request_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">{{ translate('Send A Withdraw Request') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"></button>
                </div>
                @if (Auth::user()->shop->admin_to_pay > 5) 
                    <form class="" action="{{ route('seller.money_withdraw_request.store') }}" method="post">
                        @csrf
                        <div class="modal-body gry-bg px-3 pt-3">
                            <div class="row">
                                <div class="col-md-3">
                                    <label>{{ translate('Amount')}} <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-md-9">
                                    <input type="number" lang="en" class="form-control mb-3" name="amount" min="{{ get_setting('minimum_seller_amount_withdraw') }}" max="{{ Auth::user()->shop->admin_to_pay }}" placeholder="{{ translate('Amount') }}" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <label>{{ translate('Message')}}</label>
                                </div>
                                <div class="col-md-9">
                                    <textarea name="message" rows="8" class="form-control mb-3"></textarea>
                                </div>
                            </div>
                            <div class="form-group text-right">
                                <button type="submit" class="btn btn-sm btn-primary">{{translate('Send')}}</button>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="modal-body gry-bg px-3 pt-3">
                        <div class="p-5 heading-3">
                            {{ translate('You do not have enough balance to send withdraw request') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        function show_request_modal(){
            $('#request_modal').modal('show');
        }

        function show_message_modal(id){
            $.post('{{ route('withdraw_request.message_modal') }}',{_token:'{{ @csrf_token() }}', id:id}, function(data){
                $('#message_modal .modal-content').html(data);
                $('#message_modal').modal('show', {backdrop: 'static'});
            });
        }
    </script>
@endsection
