(function () {
    window.handleSalientFeaturesPaste = function (event) {
        const clipboard = (event.originalEvent || event).clipboardData;
        const html = clipboard && clipboard.getData('text/html');

        // Let Summernote handle plain text and image-only clipboard content.
        if (!html) return;

        const template = document.createElement('template');
        template.innerHTML = html;

        // Office clipboard HTML can contain page-wide CSS and fixed dimensions.
        template.content.querySelectorAll('style, link, meta, script').forEach(function (node) {
            node.remove();
        });

        template.content.querySelectorAll('*').forEach(function (node) {
            node.removeAttribute('width');
            node.removeAttribute('height');
            node.removeAttribute('nowrap');

            const style = node.style;
            for (let i = style.length - 1; i >= 0; i--) {
                const property = style[i];
                if (/^mso-|^(?:min-|max-)?(?:width|height)$|^white-space$|^overflow(?:-x|-y)?$/i.test(property)) {
                    style.removeProperty(property);
                }
            }

            if (!style.length) node.removeAttribute('style');
        });

        event.preventDefault();
        $('#productSpecifications').summernote('pasteHTML', template.innerHTML);
    };
})();
