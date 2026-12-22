(function () {
    const widths = {
        desktop: { viewport: 1440, box: 636 },
        tablet: { viewport: 800, box: 336 },
        phone: { viewport: 375, box: 343 }
    };
    let panel;
    let frame;
    let mode = 'desktop';
    let currentHtml = '';
    let updateTimer;
    let sizeObserver;

    function escapeAttribute(value) {
        return value.replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');
    }

    function previewContent(html) {
        const template = document.createElement('template');
        template.innerHTML = (html || '').replace(/\u00e2\u02c6\u0161/g, '\u221a');

        template.content.querySelectorAll('table').forEach(function (table, index) {
            if (table.closest('.product-table-scroll')) return;

            const scrollRegion = document.createElement('div');
            scrollRegion.className = 'product-table-scroll';
            scrollRegion.setAttribute('role', 'region');
            scrollRegion.setAttribute('aria-label', 'Scrollable product table ' + (index + 1));
            scrollRegion.tabIndex = 0;
            table.parentNode.insertBefore(scrollRegion, table);
            scrollRegion.appendChild(table);
        });

        return template.innerHTML;
    }

    function measureFrame() {
        const box = frame.contentDocument && frame.contentDocument.querySelector('.salient-features');
        if (!box) return;

        const height = Math.max(120, Math.ceil(box.getBoundingClientRect().height) + 4);
        panel.querySelector('.preview-viewport').style.height = height + 'px';
        frame.style.height = height + 'px';
    }

    function render() {
        if (!panel) return;

        const size = widths[mode];
        panel.querySelector('.preview-viewport').style.width = size.box + 'px';
        frame.style.width = size.viewport + 'px';

        if (sizeObserver) sizeObserver.disconnect();
        frame.onload = function () {
            measureFrame();
            const box = frame.contentDocument.querySelector('.salient-features');
            if (box && window.ResizeObserver) {
                sizeObserver = new ResizeObserver(measureFrame);
                sizeObserver.observe(box);
            }
            frame.contentDocument.querySelectorAll('img').forEach(function (img) {
                img.addEventListener('load', measureFrame);
            });
        };

        const links = ['bootstrapCss', 'fontsCss', 'styleCss', 'salientCss'].map(function (name) {
            return '<link rel="stylesheet" href="' + escapeAttribute(frame.dataset[name]) + '">';
        }).join('') +
            '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans&amp;family=Overpass&amp;display=swap">';

        frame.srcdoc = '<!doctype html><html lang="en"><head><meta charset="utf-8">' +
            '<meta name="viewport" content="width=device-width, initial-scale=1">' +
            '<base href="' + escapeAttribute(frame.dataset.baseUrl) + '">' + links +
            '<style>html,body{margin:0;background:#fff} .product-description{width:' + size.box + 'px}</style>' +
            '</head><body><div class="product-description salient-features"><h4>Salient Features</h4>' +
            previewContent(currentHtml) + '</div></body></html>';
    }

    window.updateSalientFeaturesPreview = function (html) {
        currentHtml = html;
        clearTimeout(updateTimer);
        if ($('#salientPreviewModal').hasClass('show')) {
            updateTimer = setTimeout(render, 100);
        }
    };

    window.initSalientFeaturesPreview = function () {
        panel = document.getElementById('salientPreviewPanel');
        if (!panel) return;
        frame = panel.querySelector('iframe');

        panel.querySelectorAll('[data-preview-mode]').forEach(function (button) {
            button.addEventListener('click', function () {
                mode = button.dataset.previewMode;
                panel.querySelectorAll('[data-preview-mode]').forEach(function (other) {
                    other.setAttribute('aria-pressed', other === button ? 'true' : 'false');
                });
                render();
            });
        });

        currentHtml = $('#productSpecifications').summernote('code');
        $('#salientPreviewModal').on('shown.bs.modal', function () {
            currentHtml = $('#productSpecifications').summernote('code');
            render();
        }).on('hidden.bs.modal', function () {
            clearTimeout(updateTimer);
            if (sizeObserver) sizeObserver.disconnect();
        });
    };
})();
