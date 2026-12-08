@php
    $shop = $user->shop;
    $due = (float) $shop->admin_to_pay;
    $suggested = min((float) $seller_withdraw_request->amount, $due);
@endphp
<form action="{{ route('commissions.pay_to_seller') }}" method="POST">
    @csrf
    <input type="hidden" name="shop_id" value="{{ $shop->id }}">
    <input type="hidden" name="payment_withdraw" value="withdraw_request">
    <input type="hidden" name="withdraw_request_id" value="{{ $seller_withdraw_request->id }}">
    <div class="modal-header">
        <h5 class="modal-title h6">{{ translate('Pay Withdraw Request') }} — {{ $shop->name }}</h5>
        <button type="button" class="close" data-dismiss="modal"></button>
    </div>
    <div class="modal-body">
        <dl class="ap-dl mb-3">
            <div><dt>{{ translate('Requested Amount') }}</dt><dd>{{ single_price($seller_withdraw_request->amount) }}</dd></div>
            <div><dt>{{ translate('Due to seller') }}</dt><dd>{{ single_price($due) }}</dd></div>
            @if ($shop->bank_name || $shop->bank_acc_no)
                <div><dt>{{ translate('Bank Name') }}</dt><dd>{{ $shop->bank_name ?: '—' }}</dd></div>
                <div><dt>{{ translate('Account Name') }}</dt><dd>{{ $shop->bank_acc_name ?: '—' }}</dd></div>
                <div><dt>{{ translate('Account Number') }}</dt><dd>{{ $shop->bank_acc_no ?: '—' }}</dd></div>
                <div><dt>{{ translate('Routing Number') }}</dt><dd>{{ $shop->bank_routing_no ?: '—' }}</dd></div>
            @endif
        </dl>

        @if ($seller_withdraw_request->amount > $due)
            <div class="ap-notice mb-3">
                <i class="las la-exclamation-triangle"></i>
                <div>{{ translate('The request is more than the seller is owed, so the amount is capped at the current due.') }}</div>
            </div>
        @endif

        <div class="form-group">
            <label for="wr_amount">{{ translate('Amount') }}</label>
            <input type="number" lang="en" min="0.01" max="{{ $due }}" step="0.01" name="amount" id="wr_amount" value="{{ $suggested }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="wr_payment_option">{{ translate('Payment Method') }}</label>
            <select name="payment_option" id="wr_payment_option" class="form-control aiz-selectpicker" required>
                <option value="cash">{{ translate('Cash') }}</option>
                <option value="bank_payment" @if ($shop->bank_payment_status == 1) selected @endif>{{ translate('Bank Payment') }}</option>
            </select>
        </div>
        <div class="form-group mb-0" id="wr_txn_div">
            <label for="wr_txn_code">{{ translate('Transaction ID / Reference') }}</label>
            <input type="text" name="txn_code" id="wr_txn_code" class="form-control" maxlength="100">
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-light" data-dismiss="modal">{{ translate('Cancel') }}</button>
        <button type="submit" class="btn btn-primary">{{ translate('Record Payment') }}</button>
    </div>
</form>

<script>
    (function () {
        function toggleTxn() { $('#wr_txn_div').toggle($('#wr_payment_option').val() === 'bank_payment'); }
        $('#wr_payment_option').on('change', toggleTxn);
        toggleTxn();
        AIZ.plugins.bootstrapSelect('refresh');
    })();
</script>
