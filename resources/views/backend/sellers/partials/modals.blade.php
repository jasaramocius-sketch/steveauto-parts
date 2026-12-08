{{-- Payment + ban/unban modals shared by the seller list and detail pages. --}}
<div class="modal fade" id="payment_modal">
    <div class="modal-dialog">
        <div class="modal-content" id="payment-modal-content"></div>
    </div>
</div>

<div class="modal fade" id="confirm-ban">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title h6">{{ translate('Ban Seller') }}</h5>
                <button type="button" class="close" data-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">{{ translate('A banned seller cannot log in to the seller panel. Do you really want to ban this seller?') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">{{ translate('Cancel') }}</button>
                <a href="#" class="btn btn-danger" id="confirmation" data-method="post">{{ translate('Ban Seller') }}</a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirm-unban">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title h6">{{ translate('Unban Seller') }}</h5>
                <button type="button" class="close" data-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">{{ translate('Do you really want to unban this seller?') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">{{ translate('Cancel') }}</button>
                <a href="#" class="btn btn-primary" id="confirmationunban" data-method="post">{{ translate('Unban Seller') }}</a>
            </div>
        </div>
    </div>
</div>
