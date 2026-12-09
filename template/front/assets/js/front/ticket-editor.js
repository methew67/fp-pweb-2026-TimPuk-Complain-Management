(() => {
    'use strict';

    function initializeTicketEditor() {
        const textarea = document.getElementById('ticket-reply');
        if (!textarea || !window.Jodit || typeof window.Jodit.make !== 'function') return;
        if (window.Jodit.instances?.[textarea.id]) return;

        const initialValue = textarea.value;
        const originalStyle = textarea.getAttribute('style');
        let editor;

        try {
            editor = window.Jodit.make(textarea, {
                language: 'en',
                height: 'auto',
                minHeight: 240,
                toolbarAdaptive: true,
                toolbarSticky: false,
                buttons: [
                    'bold', 'italic', 'underline', 'strikethrough', '|',
                    'brush', 'paragraph', '|', 'ul', 'ol', '|',
                    'align', 'indent', 'outdent', '|',
                    'link', 'image', 'video', 'table', 'hr', '|',
                    'undo', 'redo', 'source'
                ],
                buttonsMD: ['bold', 'italic', 'underline', 'brush', 'paragraph', '|', 'ul', 'ol', 'link', 'table', '|', 'undo', 'redo', 'dots'],
                buttonsSM: ['bold', 'italic', 'underline', '|', 'ul', 'ol', 'link', '|', 'undo', 'redo', 'dots'],
                buttonsXS: ['bold', 'italic', 'ul', 'link', 'undo', 'dots'],
                // The plain source editor needs no Ace or HTML-beautifier CDN.
                sourceEditor: 'area',
                beautifyHTML: false,
                spellcheck: true,
                placeholder: 'Write your reply…',
                showXPathInStatusbar: false,
                showCharsCounter: false,
                showWordsCounter: true,
                // This static project has no file service. URL insertion stays available.
                enableDragAndDropFileToEditor: false,
                disablePlugins: ['file', 'dragAndDrop'],
                uploader: {
                    url: '',
                    insertImageAsBase64URI: false,
                    showTabInFileSelector: false
                },
                filebrowser: {
                    ajax: { url: '' },
                    items: { url: '' }
                }
            });

            const syncTextarea = (value) => {
                textarea.value = typeof value === 'string' ? value : editor.value;
            };

            editor.editor.setAttribute('aria-label', 'Reply message');
            editor.editor.setAttribute('aria-multiline', 'true');
            editor.editor.setAttribute('role', 'textbox');
            editor.events.on('change', syncTextarea);
            textarea.form?.addEventListener('submit', () => {
                editor.synchronizeValues();
                syncTextarea();
            });
            syncTextarea();
            window.TDeskEditor = editor;
        } catch (error) {
            // Restore the original field if the optional editor cannot initialize.
            const partial = editor || window.Jodit.instances?.[textarea.id];
            let retainedValue = textarea.value || initialValue;
            try {
                if (partial && typeof partial.value === 'string') retainedValue = partial.value;
                partial?.destruct();
            } catch {
                // A partially constructed editor may not support destruction yet.
            }
            if (originalStyle === null) textarea.removeAttribute('style');
            else textarea.setAttribute('style', originalStyle);
            textarea.hidden = false;
            textarea.removeAttribute('aria-hidden');
            textarea.value = retainedValue;
            console.error('The rich text editor could not start. The reply field remains available.', error);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeTicketEditor, { once: true });
    } else {
        initializeTicketEditor();
    }
})();
