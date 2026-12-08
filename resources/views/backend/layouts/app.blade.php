<!doctype html>
@if(\App\Models\Language::where('code', Session::get('locale', Config::get('app.locale')))->first()->rtl == 1)
<html dir="rtl" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@else
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@endif
<head>
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta name="app-url" content="{{ getBaseURL() }}">
	<meta name="file-base-url" content="{{ getFileBaseURL() }}">

	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="robots" content="noindex, nofollow">

	<!-- Favicon -->
	<link rel="icon" href="{{ uploaded_asset(get_setting('site_icon')) }}">
	<title>{{ get_setting('website_name').' | '.get_setting('site_motto') }}</title>

	<!-- google font (non-blocking) -->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&display=swap" media="print" onload="this.media='all'">
	<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&display=swap"></noscript>

	<!-- aiz core css -->
	<link rel="stylesheet" href="{{ static_asset('assets/css/vendors.css') }}">
    @if(\App\Models\Language::where('code', Session::get('locale', Config::get('app.locale')))->first()->rtl == 1)
    <link rel="stylesheet" href="{{ static_asset('assets/css/bootstrap-rtl.min.css') }}">
    @endif
	<link rel="stylesheet" href="{{ static_asset('assets/css/aiz-core.css') }}">

    {{-- Admin theme (tokens, shell, cards, tables). Must load last so it wins the cascade.
         Versioned by file mtime so browsers pick up edits without a hard refresh. --}}
    <link rel="stylesheet" href="{{ static_asset('assets/css/admin-custom.css') }}?v={{ @filemtime(public_path('assets/css/admin-custom.css')) }}">
	<script>
    	var AIZ = AIZ || {};
        AIZ.local = {
            nothing_selected: '{!! translate('Nothing selected', null, true) !!}',
            nothing_found: '{!! translate('Nothing found', null, true) !!}',
            choose_file: '{{ translate('Choose file') }}',
            file_selected: '{{ translate('File selected') }}',
            files_selected: '{{ translate('Files selected') }}',
            add_more_files: '{{ translate('Add more files') }}',
            adding_more_files: '{{ translate('Adding more files') }}',
            drop_files_here_paste_or: '{{ translate('Drop files here, paste or') }}',
            browse: '{{ translate('Browse') }}',
            upload_complete: '{{ translate('Upload complete') }}',
            upload_paused: '{{ translate('Upload paused') }}',
            resume_upload: '{{ translate('Resume upload') }}',
            pause_upload: '{{ translate('Pause upload') }}',
            retry_upload: '{{ translate('Retry upload') }}',
            cancel_upload: '{{ translate('Cancel upload') }}',
            uploading: '{{ translate('Uploading') }}',
            processing: '{{ translate('Processing') }}',
            complete: '{{ translate('Complete') }}',
            file: '{{ translate('File') }}',
            files: '{{ translate('Files') }}',
        }
	</script>

</head>
<body class="">

	<div class="aiz-main-wrapper">
        @include('backend.inc.admin_sidenav')
		<div class="aiz-content-wrapper">
            @include('backend.inc.admin_nav')
			<div class="aiz-main-content">
				<div class="px-15px px-lg-25px">
                    @yield('content')
				</div>
				<div class="bg-white text-center py-2 px-15px px-lg-25px mt-auto">
					<p class="mb-0">&copy; {{ get_setting('site_name') }} v{{ get_setting('current_version') }}</p>
				</div>
			</div><!-- .aiz-main-content -->
		</div><!-- .aiz-content-wrapper -->
	</div><!-- .aiz-main-wrapper -->

    @yield('modal')


	<script src="{{ static_asset('assets/js/vendors.js') }}" ></script>
	<script src="{{ static_asset('assets/js/aiz-core.js') }}" ></script>

    <script type="text/javascript">
        // Links marked data-method="post" (state-changing confirmations such as
        // ban/unban and restore) submit as a POST form with the CSRF token, so a
        // crafted link, crawler or prefetch can't trigger them.
        document.addEventListener('click', function (e) {
            var link = e.target.closest('a[data-method="post"]');
            if (!link || !link.getAttribute('href') || link.getAttribute('href') === '#') return;
            e.preventDefault();
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = link.getAttribute('href');
            form.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}">';
            document.body.appendChild(form);
            form.submit();
        });
    </script>

    <script type="text/javascript">
        // Category pickers (select.ajax-category-select) render only the selected
        // categories; matches load from categories.options as the admin types,
        // instead of shipping all ~21k categories in the page.
        (function () {
            var url = '{{ route('categories.options') }}';
            var timers = {};

            function load($select, q) {
                $.get($select.data('ajax-url') || url, { q: q, exclude: $select.data('exclude') || [] }, function (items) {
                    var keep = {};
                    // Keep placeholder options ('' / 0) and current selections.
                    $select.find('option').each(function () {
                        var v = this.value;
                        if (v === '' || v === '0' || this.selected) { keep[v] = true; } else { $(this).remove(); }
                    });
                    $.each(items, function (i, item) {
                        if (!keep[String(item.id)]) {
                            $select.append($('<option>', { value: item.id, text: item.text }));
                        }
                    });
                    $select.selectpicker('refresh');
                });
            }

            // Also used by other large pickers (select.ajax-select with data-ajax-url, e.g. states).
            $(document).on('shown.bs.select', 'select.ajax-category-select, select.ajax-select', function () {
                var $select = $(this);
                if (!$select.data('ajaxLoaded')) {
                    $select.data('ajaxLoaded', true);
                    load($select, '');
                }
            });

            $(document).on('input', '.bootstrap-select .bs-searchbox input', function () {
                var $select = $(this).closest('.bootstrap-select').find('select.ajax-category-select, select.ajax-select');
                if (!$select.length) { return; }
                var q = this.value, key = $select.attr('name');
                clearTimeout(timers[key]);
                timers[key] = setTimeout(function () { load($select, q); }, 250);
            });
        })();
    </script>

    @yield('script')

    <script type="text/javascript">
	    @foreach (session('flash_notification', collect())->toArray() as $message)
	        AIZ.plugins.notify('{{ $message['level'] }}', '{{ $message['message'] }}');
	    @endforeach

        // Inline validation errors.
        // Validation failures previously showed only as one red list at the top
        // of the page, leaving the user to work out which field was wrong. This
        // attaches each message to its own input by matching the field name, so
        // every admin form gets inline errors without touching form markup.
        @if (isset($errors) && $errors->any())
        (function () {
            var errors = {!! json_encode($errors->messages()) !!};
            var first  = null;

            Object.keys(errors).forEach(function (field) {
                var message = [].concat(errors[field])[0];
                if (!message) return;

                // Laravel reports nested fields as "a.b"; forms name them "a[b]".
                var selectors = [
                    '[name="' + field + '"]',
                    '[name="' + field + '[]"]',
                    '[name="' + field.split('.').shift() + '"]'
                ];
                var $field = $();
                for (var i = 0; i < selectors.length && !$field.length; i++) {
                    try { $field = $(selectors[i]).first(); } catch (e) { /* invalid selector */ }
                }
                if (!$field.length) return;   // falls back to the summary at top

                $field.addClass('is-invalid');

                // Anchor the message after the visible control, not a hidden input.
                var $anchor = $field.closest('.input-group');
                if (!$anchor.length) $anchor = $field;
                if ($anchor.next('.invalid-feedback').length) return;
                $anchor.after(
                    $('<div class="invalid-feedback d-block"></div>').text(message)
                );

                if (!first) first = $field;
            });

            if (first) {
                // Deferred: form_tabs builds its sections on a 0ms timer that is
                // queued earlier, so apRevealPane exists by the time this runs.
                setTimeout(function () {
                    var $pane = first.closest('.tab-pane');
                    if ($pane.length && !$pane.hasClass('active')) {
                        $('a[href="#' + $pane.attr('id') + '"]').tab('show');
                    }
                    if (typeof window.apRevealPane === 'function') {
                        window.apRevealPane(first);
                    }
                    $('html, body').animate({ scrollTop: Math.max(0, first.offset().top - 140) }, 250);
                    first.trigger('focus');
                }, 0);
            }
        })();
        @endif

        // Double-submit guard.
        // Nothing stopped a second click while a form was posting, so an
        // impatient double-click could create two records.
        //
        // The button is deliberately NOT disabled: a disabled control is left
        // out of the submitted data, and the product form depends on its
        // submitter's name="button" value="publish|unpublish" to decide what to
        // do. Blocking happens on the form instead, with pointer-events off on
        // the button, so the submitter is sent exactly as the browser intended.
        $(document).on('submit', 'form', function (e) {
            var $form = $(this);
            if ($form.data('ap-no-guard')) return;

            if ($form.data('ap-submitting')) {   // second attempt — drop it
                e.preventDefault();
                return false;
            }
            $form.data('ap-submitting', true);

            $form.find('button[type="submit"]').each(function () {
                var $btn = $(this);
                if ($btn.prop('disabled') || $btn.hasClass('ap-btn-loading')) return;
                $btn.addClass('ap-btn-loading')
                    .prepend('<span class="ap-spinner" aria-hidden="true"></span>');
            });
            $form.find('input[type="submit"]').addClass('ap-btn-loading');
        });

        // Reset when returning to a cached page, so the form is usable again.
        $(window).on('pageshow', function (e) {
            if (!e.originalEvent || !e.originalEvent.persisted) return;
            $('form').removeData('ap-submitting');
            $('.ap-btn-loading').removeClass('ap-btn-loading');
            $('.ap-spinner').remove();
        });

        // Icon-only buttons carry a title but no accessible name; mirror it.
        $('a.btn-icon[title], button.btn-icon[title]').each(function () {
            if (!this.getAttribute('aria-label')) {
                this.setAttribute('aria-label', this.getAttribute('title'));
            }
        });

        if ($('#lang-change').length > 0) {
            $('#lang-change .dropdown-menu a').each(function() {
                $(this).on('click', function(e){
                    e.preventDefault();
                    var $this = $(this);
                    var locale = $this.data('flag');
                    $.post('{{ route('language.change') }}',{_token:'{{ csrf_token() }}', locale:locale}, function(data){
                        location.reload();
                    });

                });
            });
        }
        // Sidebar menu search.
        // Submenus are collapsed with `visibility:hidden; height:0`, so .innerText
        // returns '' for every child link — .textContent is used instead. Parent
        // items (href="#") aren't navigable, so their label is folded into the
        // child's haystack: typing "blog" matches "Blog System > All Posts".
        function menuSearch(){
            var filter    = ($("#menu-search").val() || '').trim().toUpperCase();
            var $main     = $("#main-menu");
            var $results  = $("#search-menu");

            if (filter === '') {
                $main.removeClass('d-none');
                $results.empty();
                return;
            }

            function esc(s) {
                return $('<div>').text(s == null ? '' : s).html();
            }

            var seen    = {};
            var matches = [];

            $main.find('a.aiz-side-nav-link').each(function () {
                var $a   = $(this);
                var href = $a.attr('href');
                if (!href || href === '#') return;   // group headers aren't navigable

                var label = ($a.find('.aiz-side-nav-text').text() || '').trim();
                if (!label) return;

                // Nearest submenu wrapper's preceding <a> is this item's group label.
                var $group = $a.closest('ul.level-2, ul.level-3').prev('a.aiz-side-nav-link');
                var group  = ($group.find('.aiz-side-nav-text').text() || '').trim();

                if ((group + ' ' + label).toUpperCase().indexOf(filter) === -1) return;

                var key = href + '|' + label;
                if (seen[key]) return;
                seen[key] = true;

                matches.push({ href: href, label: label, group: group });
            });

            $main.addClass('d-none');

            if (!matches.length) {
                $results.html('<li class="aiz-side-nav-item"><span class="text-center text-muted d-block py-2">{{ translate('Nothing Found') }}</span></li>');
                return;
            }

            var html = '';
            matches.forEach(function (m) {
                html += '<li class="aiz-side-nav-item">'
                      +   '<a href="' + esc(m.href) + '" class="aiz-side-nav-link">'
                      +     '<i class="las la-angle-right aiz-side-nav-icon"></i>'
                      +     '<span class="aiz-side-nav-text ap-search-hit">'
                      +       (m.group ? '<span class="ap-search-group">' + esc(m.group) + '</span>' : '')
                      +       '<span>' + esc(m.label) + '</span>'
                      +     '</span>'
                      +   '</a>'
                      + '</li>';
            });
            $results.html(html);
        }
    </script>

</body>
</html>
