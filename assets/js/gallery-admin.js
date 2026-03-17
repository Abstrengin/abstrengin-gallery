/**
 * Abstrengin Gallery Admin JS — media picker + sortable images.
 */
(function ($) {
    'use strict';

    var $list = $('#abstrengin-gallery-image-list');
    var $input = $('#abstrengin-gallery-image-ids');

    function updateInput() {
        var ids = [];
        $list.find('li').each(function () {
            ids.push($(this).data('id'));
        });
        $input.val(ids.join(','));
    }

    // Make the list sortable.
    $list.sortable({
        placeholder: 'ui-sortable-placeholder',
        tolerance: 'pointer',
        update: updateInput,
    });

    // Add images button.
    $('#abstrengin-add-images').on('click', function (e) {
        e.preventDefault();

        var frame = wp.media({
            title: 'Select Gallery Images',
            button: { text: 'Add to Gallery' },
            multiple: true,
            library: { type: 'image' },
        });

        frame.on('select', function () {
            var attachments = frame.state().get('selection').toJSON();
            attachments.forEach(function (att) {
                // Skip if already in gallery.
                if ($list.find('li[data-id="' + att.id + '"]').length) {
                    return;
                }
                var thumb =
                    att.sizes && att.sizes.thumbnail
                        ? att.sizes.thumbnail.url
                        : att.url;
                var $li = $(
                    '<li data-id="' +
                        att.id +
                        '">' +
                        '<img src="' +
                        thumb +
                        '" alt="" />' +
                        '<button type="button" class="abstrengin-remove-image" title="Remove">&times;</button>' +
                        '</li>'
                );
                $list.append($li);
            });
            updateInput();
        });

        frame.open();
    });

    // Remove image.
    $list.on('click', '.abstrengin-remove-image', function (e) {
        e.preventDefault();
        $(this).closest('li').remove();
        updateInput();
    });
})(jQuery);
