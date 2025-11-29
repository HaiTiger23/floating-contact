jQuery(document).ready(function ($) {
    var $list = $('#floco-items-list');
    var $previewList = $('.floco-preview-list');
    var $previewWrapper = $('.floco-preview-wrapper');
    var $iconModal = $('#floco-icon-modal');
    var $iconGrid = $('#floco-icon-grid');
    var currentIconInput = null;
    var currentIconPreview = null;

    // Initialize Color Picker
    function initColorPicker(context) {
        $(context).find('.floco-color-picker').wpColorPicker({
            change: function (event, ui) {
                setTimeout(updatePreview, 100);
            }
        });
    }
    initColorPicker(document);

    // Initialize Sortable
    $list.sortable({
        handle: '.floco-item-header',
        update: function () {
            updatePreview();
        }
    });

    // Add New Item
    $('#floco-add-item').on('click', function () {
        var template = $('#floco-item-template').html();
        var index = new Date().getTime();
        var itemHtml = template.replace(/{{INDEX}}/g, index);
        var $newItem = $(itemHtml);
        $list.append($newItem);

        initColorPicker($newItem);
        updatePreview();
    });

    // Remove Item
    $list.on('click', '.floco-remove-item', function () {
        if (confirm('Are you sure you want to remove this item?')) {
            $(this).closest('.floco-item').remove();
            updatePreview();
        }
    });

    // Toggle Item
    $list.on('click', '.floco-toggle-item, .floco-item-header', function (e) {
        if ($(e.target).closest('.floco-remove-item').length) return;

        var $item = $(this).closest('.floco-item');
        $item.toggleClass('expanded');
        var $icon = $item.find('.floco-toggle-item .dashicons');
        if ($item.hasClass('expanded')) {
            $icon.removeClass('dashicons-arrow-down-alt2').addClass('dashicons-arrow-up-alt2');
        } else {
            $icon.removeClass('dashicons-arrow-up-alt2').addClass('dashicons-arrow-down-alt2');
        }
    });

    // Icon Picker Logic
    function renderIcons(filter = '') {
        $iconGrid.empty();
        var icons = flocoData.icons; // Passed from PHP

        // Merge arrays
        var allIcons = [];
        if (icons.dashicons) allIcons = allIcons.concat(icons.dashicons);
        if (icons.fontawesome) allIcons = allIcons.concat(icons.fontawesome);

        allIcons.forEach(function (iconClass) {
            if (filter && iconClass.indexOf(filter) === -1) return;

            var $iconOption = $('<div class="floco-icon-option"><i class="' + iconClass + '"></i></div>');
            $iconOption.on('click', function () {
                if (currentIconInput) {
                    currentIconInput.val(iconClass);
                    currentIconPreview.html('<i class="' + iconClass + '"></i>');
                    updatePreview();
                    closeModal();
                }
            });
            $iconGrid.append($iconOption);
        });
    }

    $(document).on('click', '.floco-icon-picker-trigger', function () {
        currentIconInput = $(this).siblings('.floco-icon-input');
        currentIconPreview = $(this).find('.floco-icon-preview');
        $iconModal.addClass('open');
        renderIcons();
    });

    $('.floco-close-modal').on('click', closeModal);

    function closeModal() {
        $iconModal.removeClass('open');
        currentIconInput = null;
        currentIconPreview = null;
    }

    $('#floco-icon-search').on('input', function () {
        renderIcons($(this).val().toLowerCase());
    });

    // Media Uploader Logic
    $(document).on('click', '.floco-upload-image', function (e) {
        e.preventDefault();
        var $button = $(this);
        var $wrapper = $button.closest('.floco-icon-picker-wrapper');
        var $input = $wrapper.find('.floco-icon-input');
        var $preview = $wrapper.find('.floco-icon-preview');

        var frame = wp.media({
            title: 'Select or Upload Image',
            button: {
                text: 'Use this image'
            },
            multiple: false
        });

        frame.on('select', function () {
            var attachment = frame.state().get('selection').first().toJSON();
            $input.val(attachment.url);
            $preview.html('<img src="' + attachment.url + '" style="width:20px;height:20px;">');
            updatePreview();
        });

        frame.open();
    });

    // Update Label on typing
    $list.on('input', '.floco-input-label', function () {
        var val = $(this).val();
        $(this).closest('.floco-item').find('.floco-item-title').text(val ? val : 'New Item');
        updatePreview();
    });

    // Update Preview on any input change
    $('form').on('change input', 'input, select, textarea', function () {
        updatePreview();
    });

    // Toggle Preview List (Click Mode Simulation)
    $('.floco-preview-btn').on('click', function () {
        $previewWrapper.toggleClass('open');
    });

    // Initial Preview Update
    updatePreview();

    /**
     * Update Live Preview
     */
    function updatePreview() {
        // 1. Update Global Settings
        var position = $('select[name*="[position]"]').val();
        var displayMode = $('select[name*="[display_mode]"]').val();
        var template = $('select[name*="[template]"]').val();
        var direction = $('select[name*="[direction]"]').val();
        var fontSize = $('input[name*="[font_size]"]').val();
        var borderRadius = $('input[name*="[border_radius]"]').val();
        var itemPadding = $('input[name*="[item_padding]"]').val();
        var itemGap = $('input[name*="[item_gap]"]').val();
        var borderWidth = $('input[name*="[border_width]"]').val();
        var borderColor = $('input[name*="[border_color]"]').val();
        var offsetX = $('input[name*="[offset_x]"]').val();
        var offsetY = $('input[name*="[offset_y]"]').val();

        var mainIcon = $('input[name*="[main_icon]"]').val();
        var mainBg = $('input[name*="[main_bg_color]"]').val();
        var mainColor = $('input[name*="[main_text_color]"]').val();

        // Reset classes
        $previewWrapper.removeClass('floco-tpl-default floco-tpl-card floco-tpl-sidebar');
        $previewWrapper.addClass('floco-tpl-' + template);

        $previewWrapper.removeClass('floco-pos-bottom-right floco-pos-bottom-left floco-pos-top-right floco-pos-top-left');
        $previewWrapper.addClass('floco-pos-' + position);

        $previewWrapper.removeClass('floco-dir-vertical floco-dir-horizontal');
        $previewWrapper.addClass('floco-dir-' + direction);

        // Base Position & Offsets
        var cssProps = {
            'bottom': offsetY + 'px', 'right': offsetX + 'px', 'left': 'auto', 'top': 'auto',
            'align-items': 'flex-end', 'flex-direction': 'column',
            'gap': itemGap + 'px'
        };

        if (position === 'bottom-left') {
            cssProps.right = 'auto'; cssProps.left = offsetX + 'px'; cssProps.alignItems = 'flex-start';
        } else if (position === 'top-right') {
            cssProps.bottom = 'auto'; cssProps.top = offsetY + 'px'; cssProps.flexDirection = 'column-reverse';
        } else if (position === 'top-left') {
            cssProps.bottom = 'auto'; cssProps.top = offsetY + 'px'; cssProps.right = 'auto'; cssProps.left = offsetX + 'px'; cssProps.flexDirection = 'column-reverse'; cssProps.alignItems = 'flex-start';
        }

        // Direction Overrides
        if (direction === 'horizontal') {
            cssProps.flexDirection = 'row-reverse'; // Button right, items left
            cssProps.alignItems = 'center';

            if (position.indexOf('left') !== -1) {
                cssProps.flexDirection = 'row'; // Button left, items right
            }
        }

        // Sidebar Overrides
        if (template === 'sidebar') {
            cssProps.right = (position.indexOf('right') !== -1) ? '0' : 'auto';
            cssProps.left = (position.indexOf('left') !== -1) ? '0' : 'auto';
            cssProps.gap = '0';
        }

        $previewWrapper.css(cssProps);

        // Main Button Styles
        var btnRadius = borderRadius + '%';
        if (template === 'sidebar') btnRadius = '0';

        var btnStyle = {
            'border-radius': btnRadius,
            'background-color': mainBg,
            'color': mainColor
        };
        $('.floco-preview-btn').css(btnStyle);

        if (mainIcon.indexOf('http') !== -1) {
            $('.floco-preview-main-icon').html('<img src="' + mainIcon + '" style="width:30px;height:30px;object-fit:contain;">');
        } else {
            $('.floco-preview-main-icon').html('<i class="' + mainIcon + '"></i>');
        }

        // Display Mode
        if (displayMode === 'always') {
            $previewWrapper.addClass('open');
            $('.floco-preview-btn').hide();
        } else {
            $('.floco-preview-btn').show();
        }

        // 2. Rebuild Items List
        $previewList.empty();

        // List Styles based on Template
        $previewList.removeAttr('style'); // Reset
        if (template === 'card') {
            $previewList.css({
                'background': '#fff',
                'padding': '10px',
                'border-radius': '8px',
                'box-shadow': '0 5px 15px rgba(0,0,0,0.15)',
                'display': 'flex',
                'gap': '5px',
                'flex-direction': (direction === 'horizontal') ? 'row' : 'column'
            });
        } else if (template === 'sidebar') {
            $previewList.css({
                'gap': '0',
                'display': 'flex',
                'flex-direction': 'column'
            });
        } else {
            $previewList.css({
                'display': 'flex',
                'gap': itemGap + 'px',
                'flex-direction': (direction === 'horizontal') ? 'row' : 'column'
            });
        }

        $('.floco-item').each(function () {
            var $row = $(this);
            var label = $row.find('input[name*="[label]"]').val();
            var icon = $row.find('input[name*="[icon]"]').val();
            var bg = $row.find('input[name*="[bg_color]"]').val();

            // Create Preview Item Structure
            var $item = $('<div class="floco-preview-item"></div>');

            // Template specific item styling
            if (template === 'card') {
                $item.css({
                    'width': '100%',
                    'padding': '5px',
                    'border-radius': '4px',
                    'display': 'flex',
                    'align-items': 'center',
                    'gap': '10px'
                });
            } else if (template === 'sidebar') {
                $item.css({
                    'width': '50px',
                    'height': '50px',
                    'justify-content': 'center',
                    'background': '#fff',
                    'border-bottom': '1px solid #eee'
                });
            } else {
                // Default
                $item.css({
                    'display': 'flex',
                    'align-items': 'center',
                    'gap': '10px',
                    'padding-right': (position.indexOf('right') !== -1 && direction === 'vertical') ? '10px' : '0',
                    'padding-left': (position.indexOf('left') !== -1 && direction === 'vertical') ? '10px' : '0',
                    'flex-direction': (position.indexOf('left') !== -1 && direction === 'vertical') ? 'row-reverse' : 'row'
                });
            }

            // Label
            if (label && template !== 'sidebar') {
                var $labelDiv = $('<div class="floco-preview-item-label">' + label + '</div>');
                if (template === 'card') {
                    $labelDiv.css({ 'box-shadow': 'none', 'padding': '0', 'background': 'transparent' });
                } else {
                    // Apply user styling
                    $labelDiv.css({
                        'padding': itemPadding + 'px',
                        'border-radius': borderRadius + '%',
                        'border': borderWidth + 'px solid ' + borderColor,
                        'font-size': fontSize + 'px'
                    });
                }
                $item.append($labelDiv);
            }

            // Icon Container
            var $iconContainer = $('<div class="floco-preview-item-icon"></div>');

            if (template === 'card') {
                $iconContainer.css({
                    'background-color': bg,
                    'width': '30px', 'height': '30px', 'box-shadow': 'none', 'border-radius': '50%',
                    'display': 'flex', 'align-items': 'center', 'justify-content': 'center', 'color': '#fff'
                });
            } else if (template === 'sidebar') {
                $iconContainer.css({
                    'background-color': 'transparent',
                    'color': '#333',
                    'width': '100%', 'height': '100%', 'box-shadow': 'none',
                    'display': 'flex', 'align-items': 'center', 'justify-content': 'center'
                });
            } else {
                $iconContainer.css({
                    'background-color': bg,
                    'width': '40px', 'height': '40px',
                    'border-radius': borderRadius + '%',
                    'border': borderWidth + 'px solid ' + borderColor,
                    'display': 'flex', 'align-items': 'center', 'justify-content': 'center', 'color': '#fff',
                    'box-shadow': '0 2px 5px rgba(0,0,0,0.1)'
                });
            }

            if (icon) {
                if (icon.indexOf('http') !== -1) {
                    $iconContainer.html('<img src="' + icon + '" style="width:20px;height:20px;object-fit:contain;">');
                } else {
                    $iconContainer.html('<i class="' + icon + '"></i>');
                }
            }

            // Append Icon (Order depends on layout, simplified here for preview)
            if (template !== 'card' && position.indexOf('left') !== -1 && direction === 'vertical') {
                $item.prepend($iconContainer); // Icon first for left
            } else {
                $item.append($iconContainer); // Icon last (default right) or Card (flex order handles it)
            }

            if (template === 'card') {
                // Card: Icon | Label
                $item.empty().append($iconContainer).append($labelDiv);
            }

            $previewList.append($item);
        });
    }
});
