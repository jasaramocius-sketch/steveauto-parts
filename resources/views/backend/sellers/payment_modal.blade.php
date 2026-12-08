{{-- Admin ⇄ seller settlement. admin_to_pay > 0: admin owes the seller;
     < 0: the seller owes the admin (commission on COD sales). --}}
@php $due = (float) $shop->admin_to_pay; @endphp
<form action="{{ route('commissions.pay_to_seller') }}" method="POST">
    @csrf
    <input type="hidden" name="shop_id" value="{{ $shop->id }}">
    <div class="modal-header">
        <h5 class="modal-title h6">{{ $due >= 0 ? translate('Pay to Seller') : translate('Clear Admin Due') }} — {{ $shop->name }}</h5>
        <button type="button" class="close" data-dismiss="modal"></button>
    </div>
    <div class="modal-body">
        <dl class="ap-dl mb-3">
            <div>
                <dt>{{ $due >= 0 ? translate('Due to seller') : translate('Due to admin') }}</dt>
                <dd class="{{ $due < 0 ? 'text-danger' : '' }}">{{ single_price(abs($due)) }}</dd>
            </div>
            @if ($shop->bank_name || $shop->bank_acc_no)
                <div><dt>{{ translate('Bank Name') }}</dt><dd>{{ $shop->bank_name ?: '—' }}</dd></div>
                <div><dt>{{ translate('Account Name') }}</dt><dd>{{ $shop->bank_acc_name ?: '—' }}</dd></div>
                <div><dt>{{ translate('Account Number') }}</dt><dd>{{ $shop->bank_acc_no ?: '—' }}</dd></div>
                <div><dt>{{ translate('Routing Number') }}</dt><dd>{{ $shop->bank_routing_no ?: '—' }}</dd></div>
            @endif
        </dl>

        @if ($due == 0)
            <div class="ap-notice ap-notice-info">
                <i class="las la-check-circle"></i>
                <div>{{ translate('Nothing is due either way. The account is settled.') }}</div>
            </div>
        @else
            <div class="form-group">
                <label for="amount">{{ translate('Amount') }}</label>
                <input type="number" lang="en" min="0.01" max="{{ abs($due) }}" step="0.01" name="amount" id="amount" value="{{ abs($due) }}" class="form-control" required>
            </div>

            @if ($due > 0)
                <div class="form-group">
                    <label for="payment_option">{{ translate('Payment Method') }}</label>
                    <select name="payment_option" id="payment_option" class="form-control aiz-selectpicker" required>
                        <option value="cash">{{ translate('Cash') }}</option>
                        <option value="bank_payment" @if ($shop->bank_payment_status == 1) selected @endif>{{ translate('Bank Payment') }}</option>
                    </select>
                </div>
            @endif

            <div class="form-group mb-0" id="txn_div">
                <label for="txn_code">{{ translate('Transaction ID / Reference') }}</label>
                <input type="text" name="txn_code" id="txn_code" class="form-control" maxlength="100">
            </div>
        @endif
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-light" data-dismiss="modal">{{ translate('Cancel') }}</button>
        @if ($due > 0)
            <button type="submit" class="btn btn-primary">{{ translate('Record Payment') }}</button>
        @elseif ($due < 0)
            <button type="submit" class="btn btn-primary">{{ translate('Record Due Cleared') }}</button>
        @endif
    </div>
</form>

<script>
    (function () {
        function toggleTxn() {
            var opt = $('#payment_option');
            $('#txn_div').toggle(!opt.length || opt.val() === 'bank_payment');
        }
        $('#payment_option').on('change', toggleTxn);
        toggleTxn();
        AIZ.plugins.bootstrapSelect('refresh');
    })();
</script>
