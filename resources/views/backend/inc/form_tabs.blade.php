{{--
    Turns a long product form into tabbed sections.

    Include inside @section('script'):

        @include('backend.inc.form_tabs', ['container' => '#choice_form .col-lg-8'])

    Why this is done in JS rather than by wrapping the Blade in tab panes:
    the product form is ~900 lines of live inputs, and re-nesting it risks
    leaving a field outside the <form>, which fails silently on save. Grouping
    the existing cards at runtime touches no markup, so every field keeps its
    exact position in the form. Hidden panes still submit — display:none does
    not exclude an input from form data.
--}}
<script type="text/javascript">
(function () {
    var CONTAINER = @json($container ?? '#choice_form .col-lg-8');

    // Deferred so the theme's own plugins (selectpicker, uploader, editor)
    // initialise while every card is still visible.
    setTimeout(function () {
        var $wrap = $(CONTAINER).first();
        if (!$wrap.length) return;

        var $cards = $wrap.children('.card');
        if ($cards.length < 3) return;          // not worth tabbing

        var tabs = [];
        $cards.each(function (i) {
            var $card  = $(this);
            var $title = $card.find('> .card-header h5, > .card-header h6').first();
            var label  = $.trim($title.text()) || ('{{ translate('Section') }} ' + (i + 1));
            $card.attr('data-ap-pane', i).addClass('ap-form-pane');
            tabs.push(label);
        });

        var $nav = $('<ul class="ap-form-tabs nav" role="tablist"></ul>');
        tabs.forEach(function (label, i) {
            $('<li></li>')
                .append(
                    $('<button type="button" class="ap-form-tab"></button>')
                        .text(label)
                        .attr('data-ap-target', i)
                )
                .appendTo($nav);
        });
        $wrap.prepend($nav);

        function activate(index) {
            $cards.each(function () {
                $(this).toggle(String($(this).attr('data-ap-pane')) === String(index));
            });
            $nav.find('.ap-form-tab').each(function () {
                $(this).toggleClass('active', String($(this).attr('data-ap-target')) === String(index));
            });
        }

        $nav.on('click', '.ap-form-tab', function () {
            activate($(this).attr('data-ap-target'));
        });

        activate(0);

        // Let the layout's validation script reveal the pane holding a bad field.
        window.apRevealPane = function ($field) {
            var $card = $field.closest('.ap-form-pane');
            if ($card.length) activate($card.attr('data-ap-pane'));
        };
    }, 0);
})();
</script>
