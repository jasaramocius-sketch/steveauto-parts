{{-- Live refresh for #messages (customer and admin chat pages). Needs $conversation. --}}
<script type="text/javascript">
    (function () {
        var box = document.getElementById('messages');
        if (!box) return;
        var lastHtml = box.innerHTML;

        function nearBottom() {
            return box.scrollHeight - box.scrollTop - box.clientHeight < 80;
        }
        function toBottom() {
            box.scrollTop = box.scrollHeight;
        }

        toBottom();

        function refreshMessages() {
            $.post('{{ route('conversations.refresh') }}', {
                _token: '{{ csrf_token() }}',
                id: '{{ encrypt($conversation->id) }}'
            }, function (html) {
                if (html === lastHtml) return; // nothing new: don't touch the DOM
                var stick = nearBottom();
                box.innerHTML = html;
                lastHtml = html;
                if (stick) toBottom(); // keep the reader's position if they scrolled up
            });
        }

        setInterval(refreshMessages, 4000);
    })();
</script>
