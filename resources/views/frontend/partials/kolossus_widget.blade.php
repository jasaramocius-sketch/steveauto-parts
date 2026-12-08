{{-- KolossusAI chat widget. widget.js auto-initialises from the first
     [data-kolossus] element and draws its own floating bubble, so the trigger
     button itself stays hidden. Identity is signed server-side with an HMAC so
     KolossusAI can verify it: logged-in customers are sent as themselves, and
     guests (not logged in) as an IP-based guest identity. --}}
@php
    $kolossus = config('services.kolossus');
    $kolossusIdentity = null;

    if (!$kolossus['secret']) {
        $kolossusReason = 'KOLOSSUS_SECRET is empty in .env';
    } elseif (!Auth::check()) {
        // One guest identity per visitor IP (IPv6 colons/dots become dashes).
        $kolossusIdentity = [
            'email' => 'guest-' . str_replace(['.', ':'], '-', request()->ip()) . '@guest.steveautoparts.com',
            'name'  => 'Guest User',
        ];
        $kolossusReason = 'guest identity (IP based) sent';
    } elseif (Auth::user()->user_type != 'customer') {
        $kolossusReason = 'logged in as ' . Auth::user()->user_type . ' (only customers are identified)';
    } elseif (!Auth::user()->email) {
        $kolossusReason = 'account has no email';
    } else {
        $kolossusIdentity = ['email' => Auth::user()->email, 'name' => Auth::user()->name];
        $kolossusReason = 'verified identity sent';
    }

    if ($kolossusIdentity) {
        $kolossusIdentity['hash'] = hash_hmac('sha256', $kolossusIdentity['email'], $kolossus['secret']);
    }
@endphp

@if ($kolossus['enabled'] && $kolossus['widget_token'])
    <button type="button" id="kolossus-trigger" hidden
        data-kolossus="{{ $kolossus['widget_token'] }}"
        data-kolossus-position="{{ $kolossus['position'] == 'left' ? 'left' : 'right' }}"
        data-kolossus-open="closed"
        @if ($kolossusIdentity)
            data-user-email="{{ $kolossusIdentity['email'] }}"
            data-user-name="{{ $kolossusIdentity['name'] }}"
            data-user-hash="{{ $kolossusIdentity['hash'] }}"
        @endif
    >{{ Auth::check() ? 'Chat with Steve Autoparts Agent' : 'Chat with Steve Autoparts Assistant' }}</button>

    {{-- Debug: prints identity details to the browser console. Uncomment to use (with KOLOSSUS_DEBUG=true).
    @if ($kolossus['debug'])
        <script>
            console.log('[KolossusAI]', {!! json_encode([
                'identity' => $kolossusIdentity ? 'SENT' : 'NOT SENT (anonymous)',
                'reason'   => $kolossusReason,
                'email'    => $kolossusIdentity['email'] ?? null,
                'name'     => $kolossusIdentity['name'] ?? null,
                'hash'     => $kolossusIdentity['hash'] ?? null,
            ]) !!});
        </script>
    @endif --}}
   

    <script>
        // Below xl the storefront shows a fixed mobile bottom nav; lift the bubble above it.
        if (window.innerWidth < 1200) {
            document.getElementById('kolossus-trigger').setAttribute('data-kolossus-offset-y', '80');
        }

        // Restyle the launcher bubble inside the widget's open shadow root once it
        // exists: site red with a white robot icon, and no hover × (it hides the
        // bubble with no way back, since our trigger button is hidden).
        (function () {
            var robot = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='#fff' fill-rule='evenodd'>"
                + "<path d='M10.5 3.5a1.5 1.5 0 1 1 3 0a1.5 1.5 0 1 1-3 0zM11.25 5h1.5v1h-1.5z"
                + "M7 6h10a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3V9a3 3 0 0 1 3-3z"
                + "M7.5 12a1.5 1.5 0 1 0 3 0a1.5 1.5 0 1 0-3 0zM13.5 12a1.5 1.5 0 1 0 3 0a1.5 1.5 0 1 0-3 0z"
                + "M9 15.5h6V17H9zM1.5 11h2v5h-2zM20.5 11h2v5h-2z'/></svg>";
            var css = '.kolossus-bubble-close { display: none !important; }'
                + '.kolossus-bubble { background: url("data:image/svg+xml,' + encodeURIComponent(robot) + '") center / 55% no-repeat, {{ get_setting('base_color', '#e62e04') }} !important; }'
                + '.kolossus-bubble > svg { display: none !important; }'
                // The widget hides the bubble while the panel is open; keep it visible.
                + '.kolossus-bubble.hidden { display: flex !important; }';
            var styleBubble = function () {
                var host = document.getElementById('kolossus-widget-host');
                if (!host || !host.shadowRoot) return false;
                var root = host.shadowRoot;
                var style = document.createElement('style');
                style.textContent = css;
                root.appendChild(style);

                // The widget's bubble click only ever opens the panel. Make a second
                // click close it by pressing the panel's own Minimize button; this
                // capture listener runs before the widget's handler. Drags are ignored.
                var downX = 0, downY = 0;
                var userOpened = false;
                var closePanel = function (panel) {
                    var minimize = panel.querySelector('.kolossus-header-btn[aria-label="Minimize"]');
                    if (minimize) minimize.click();
                    else panel.classList.remove('open', 'maximized');
                };
                root.addEventListener('pointerdown', function (e) {
                    downX = e.clientX; downY = e.clientY;
                }, true);
                root.addEventListener('click', function (e) {
                    if (!e.target.closest || !e.target.closest('.kolossus-bubble')) return;
                    if (Math.abs(e.clientX - downX) > 5 || Math.abs(e.clientY - downY) > 5) return;
                    var panel = root.querySelector('.kolossus-panel.open');
                    if (!panel) {
                        userOpened = true;
                        return;
                    }
                    userOpened = false;
                    e.stopPropagation();
                    closePanel(panel);
                }, true);

                // The widget force-opens the panel on page load for errors and the
                // guest message limit; only let it open after a bubble click.
                new MutationObserver(function () {
                    var panel = root.querySelector('.kolossus-panel.open');
                    if (panel && !userOpened) closePanel(panel);
                }).observe(root, { subtree: true, childList: true, attributes: true, attributeFilter: ['class'] });
                return true;
            };
            var observer = new MutationObserver(function () {
                if (styleBubble()) observer.disconnect();
            });
            observer.observe(document.body, { childList: true });
        })();
    </script>
    <script src="https://engine.kolossus.ai/static/widget/widget.js" async></script>
@endif
