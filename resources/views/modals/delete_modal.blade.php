<!-- delete Modal -->
<div id="delete-modal" class="modal fade">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title h6">{{translate('Delete Confirmation')}}</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mt-1 fs-14">{{translate('Are you sure to delete this?')}}</p>
                <button type="button" class="btn btn-secondary rounded-0 mt-2" data-dismiss="modal">{{translate('Cancel')}}</button>
                <a href="" id="delete-link" class="btn btn-primary rounded-0 mt-2">{{translate('Delete')}}</a>
            </div>
        </div>
    </div>
</div><!-- /.modal -->
<script>
    // Deletes are POST requests (with the CSRF token), never plain links, so a
    // crafted link, crawler or prefetch can't delete anything. The Delete button
    // keeps its href (set by AIZ.extra.deleteConfirm) and submits it as a form.
    if (!window.aizDeletePostBound) {
        window.aizDeletePostBound = true;
        document.addEventListener('click', function (e) {
            var link = e.target.closest('#delete-link');
            if (!link || !link.getAttribute('href')) return;
            e.preventDefault();
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = link.getAttribute('href');
            form.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}">';
            document.body.appendChild(form);
            form.submit();
        });
    }
</script>
