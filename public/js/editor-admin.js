(function ($) {
    'use strict';

    function initRichTextEditors() {
        if (!$.fn || typeof $.fn.summernote !== 'function') {
            return;
        }

        $('textarea').each(function () {
            var $textarea = $(this);

            if ($textarea.data('summernote')) {
                return;
            }

            var rows = parseInt($textarea.attr('rows'), 10) || 12;
            var editorHeight = Math.max(220, Math.min(650, rows * 12));

            $textarea.summernote({
                height: editorHeight,
                minHeight: 180,
                dialogsInBody: true,
                disableDragAndDrop: false,
                toolbar: [
                    ['history', ['undo', 'redo']],
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['insert', ['link', 'picture', 'video', 'table']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });

        $('form').on('submit.summernoteSync', function () {
            $(this).find('textarea').each(function () {
                var $textarea = $(this);
                if ($textarea.data('summernote')) {
                    $textarea.val($textarea.summernote('code'));
                }
            });
        });
    }

    $(initRichTextEditors);
})(jQuery);
