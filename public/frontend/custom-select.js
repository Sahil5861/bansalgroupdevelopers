(function ($) {

    function initCustomSelects() {

        $('.custom-select').each(function () {

            let select = this;

            // Prevent duplicate initialization
            if ($(select).data('customInitialized')) {
                return;
            }

            $(select).data('customInitialized', true);

            let $select = $(select);

            let placeholder = $select.data('placeholder') || 'Select an option';

            let searchable = $select.data('search') === true ||
                             $select.data('search') === 'true';

            let $wrapper = $('<div class="custom-select-wrapper"></div>');

            $select
                .addClass('custom-select-source')
                .after($wrapper);

            $wrapper.append($select);

            let $trigger = $(`
                <button type="button"
                    class="custom-select-trigger"
                    aria-haspopup="listbox"
                    aria-expanded="false">

                    <span class="custom-select-value"></span>

                    <i class="bi bi-chevron-down custom-select-arrow"></i>
                </button>
            `);

            let $dropdown = $(`
                <div class="custom-select-dropdown">
                    ${searchable ? `
                        <input type="text"
                            class="custom-select-search"
                            placeholder="Search options..."
                            autocomplete="off">
                    ` : ''}

                    <div class="custom-select-options" role="listbox"></div>
                </div>
            `);

            $wrapper.append($trigger, $dropdown);

            let $value = $trigger.find('.custom-select-value');
            let $optionsContainer = $dropdown.find('.custom-select-options');
            let $search = $dropdown.find('.custom-select-search');

            // Build dropdown options
            function buildOptions() {

                $optionsContainer.empty();

                $select.children().each(function () {

                    let $element = $(this);

                    if (this.tagName === 'OPTGROUP') {

                        let $group = $('<div class="custom-select-group"></div>')
                            .text($element.attr('label'));

                        $optionsContainer.append($group);

                        $element.find('option').each(function () {
                            addOption(this);
                        });

                    } else if (this.tagName === 'OPTION') {

                        addOption(this);

                    }

                });

                updateSelected();
            }

            // Add individual option
            function addOption(option) {

                if (option.hidden) return;

                let $option = $(option);

                let $button = $('<button type="button" class="custom-select-option"></button>');

                $button
                    .text(option.text)
                    .attr('data-value', option.value)
                    .prop('disabled', option.disabled);

                $button.on('click', function () {

                    if (option.disabled) return;

                    $select.val(option.value).trigger('change');

                    closeDropdown();

                });

                $optionsContainer.append($button);
            }

            // Update selected option
            function updateSelected() {

                let selected = select.options[select.selectedIndex];

                if (selected) {
                    $value.text(selected.text).removeClass('placeholder');
                } else {
                    $value.text(placeholder).addClass('placeholder');
                }

                $optionsContainer.find('.custom-select-option').each(function () {

                    let isSelected = $(this).attr('data-value') === select.value;

                    $(this)
                        .toggleClass('selected', isSelected)
                        .attr('aria-selected', isSelected);

                    $(this).find('i').remove();

                    if (isSelected) {
                        $(this).append('<i class="bi bi-check2"></i>');
                    }

                });

                $wrapper.toggleClass('disabled', select.disabled);

                $trigger.prop('disabled', select.disabled);
            }

            // Open dropdown
            function openDropdown() {

                if (select.disabled) return;

                $('.custom-select-wrapper.open')
                    .not($wrapper)
                    .each(function () {
                        $(this).removeClass('open')
                            .find('.custom-select-trigger')
                            .attr('aria-expanded', 'false');
                    });

                $wrapper.addClass('open');

                $trigger.attr('aria-expanded', 'true');

                if (searchable) {
                    $search.val('');
                    filterOptions('');
                    setTimeout(() => $search.trigger('focus'), 50);
                }
            }

            // Close dropdown
            function closeDropdown() {

                $wrapper.removeClass('open');

                $trigger.attr('aria-expanded', 'false');
            }

            // Search options
            function filterOptions(value) {

                value = value.toLowerCase().trim();

                $optionsContainer.find('.custom-select-option').each(function () {

                    let text = $(this).text().toLowerCase();

                    $(this).toggle(text.includes(value));

                });

                // Hide empty optgroup headings
                $optionsContainer.find('.custom-select-group').each(function () {

                    let $next = $(this).nextUntil('.custom-select-group');

                    $(this).toggle($next.filter('.custom-select-option:visible').length > 0);

                });

                let hasOptions = $optionsContainer
                    .find('.custom-select-option:visible').length > 0;

                $optionsContainer.find('.custom-select-empty').remove();

                if (!hasOptions) {
                    $optionsContainer.append(`
                        <div class="custom-select-empty">
                            No options found
                        </div>
                    `);
                }
            }

            // Events
            $trigger.on('click', function () {

                if ($wrapper.hasClass('open')) {
                    closeDropdown();
                } else {
                    openDropdown();
                }

            });

            $search.on('input', function () {
                filterOptions($(this).val());
            });

            // Sync if original select changes
            $select.on('change', function () {
                updateSelected();
            });

            // Close when clicking outside
            $(document).on('click.customSelect', function (e) {

                if (!$(e.target).closest('.custom-select-wrapper').length) {
                    closeDropdown();
                }

            });

            // Initial setup
            buildOptions();

        });

    }

    // Initialize all custom selects
    $(document).ready(function () {
        initCustomSelects();
    });

    // Refresh function for AJAX/dynamic options
    window.refreshCustomSelects = function () {

        $('.custom-select').each(function () {

            let $select = $(this);

            if (!$select.data('customInitialized')) return;

            let $wrapper = $select.closest('.custom-select-wrapper');

            let $options = $wrapper.find('.custom-select-options');

            $options.empty();

            $select.children().each(function () {

                if (this.tagName === 'OPTGROUP') {

                    let $group = $('<div class="custom-select-group"></div>')
                        .text($(this).attr('label'));

                    $options.append($group);

                    $(this).find('option').each(function () {
                        addDynamicOption(this, $options);
                    });

                } else if (this.tagName === 'OPTION') {

                    addDynamicOption(this, $options);

                }

            });

            $select.trigger('change');

        });

    };

    function addDynamicOption(option, $container) {

        if (option.hidden) return;

        let $button = $('<button type="button" class="custom-select-option"></button>');

        $button
            .text(option.text)
            .attr('data-value', option.value)
            .prop('disabled', option.disabled);

        $button.on('click', function () {

            let $wrapper = $(this).closest('.custom-select-wrapper');
            let $select = $wrapper.find('select.custom-select');

            $select.val(option.value).trigger('change');

            $wrapper.removeClass('open');

        });

        $container.append($button);

    }

})(jQuery);