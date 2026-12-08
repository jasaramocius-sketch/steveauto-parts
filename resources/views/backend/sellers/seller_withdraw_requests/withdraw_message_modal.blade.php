<div class="modal-header">
    <h5 class="modal-title h6">{{ translate('Seller Message') }}</h5>
    <button type="button" class="close" data-dismiss="modal"></button>
</div>
<div class="modal-body">
    <p class="mb-0" style="white-space: pre-line">{{ $seller_withdraw_request->message ?: translate('No message') }}</p>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-light" data-dismiss="modal">{{ translate('Close') }}</button>
</div>
