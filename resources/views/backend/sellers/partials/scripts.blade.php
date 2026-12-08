<script type="text/javascript">
    function show_seller_payment_modal(id) {
        $.post('{{ route('sellers.payment_modal') }}', {_token: '{{ csrf_token() }}', id: id}, function (data) {
            $('#payment-modal-content').html(data);
            $('#payment_modal').modal('show', {backdrop: 'static'});
        });
    }

    function update_approved(el) {
        var status = el.checked ? 1 : 0;
        $.post('{{ route('sellers.approved') }}', {_token: '{{ csrf_token() }}', id: el.value, status: status})
            .done(function (data) {
                if (data == 1) {
                    AIZ.plugins.notify('success', status ? '{{ translate('Seller approved') }}' : '{{ translate('Seller approval removed') }}');
                } else {
                    el.checked = !el.checked;
                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
                }
            })
            .fail(function () {
                el.checked = !el.checked;
                AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
            });
    }

    function confirm_ban(url) {
        $('#confirm-ban').modal('show', {backdrop: 'static'});
        document.getElementById('confirmation').setAttribute('href', url);
    }

    function confirm_unban(url) {
        $('#confirm-unban').modal('show', {backdrop: 'static'});
        document.getElementById('confirmationunban').setAttribute('href', url);
    }
</script>
