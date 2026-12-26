<style>
    .salient-preview-panel { padding: 16px; background: #f5f7f8; border: 1px solid #d9e1e4; border-radius: 6px; }
    .salient-preview-panel .preview-controls { display: flex; flex-wrap: wrap; gap: 8px; margin: 12px 0; }
    .salient-preview-panel .preview-controls button { border: 1px solid #b9c8ce; background: #fff; color: #34444b; border-radius: 4px; padding: 5px 10px; }
    .salient-preview-panel .preview-controls button[aria-pressed="true"] { background: #34444b; border-color: #34444b; color: #fff; }
    .salient-preview-panel .preview-scroll { max-width: 100%; overflow-x: auto; }
    .salient-preview-panel .preview-viewport { position: relative; width: 636px; height: 240px; overflow: hidden; background: #fff; }
    .salient-preview-panel iframe { position: absolute; top: 0; left: 0; width: 1440px; height: 240px; border: 0; background: #fff; }
</style>
<button type="button" class="btn btn-outline-info mt-2" data-toggle="modal" data-target="#salientPreviewModal">
    Preview Salient Features
</button>
<div class="modal fade" id="salientPreviewModal" tabindex="-1" role="dialog" aria-labelledby="salientPreviewTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="salientPreviewTitle">Salient Features product page preview</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close preview"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="salient-preview-panel" id="salientPreviewPanel">
                    <div class="text-muted small">Use the width buttons to check alignment before saving.</div>
                    <div class="preview-controls" role="group" aria-label="Preview screen width">
                        <button type="button" data-preview-mode="desktop" aria-pressed="true">Desktop (636px)</button>
                        <button type="button" data-preview-mode="tablet" aria-pressed="false">Tablet (336px)</button>
                        <button type="button" data-preview-mode="phone" aria-pressed="false">Phone (343px)</button>
                    </div>
                    <div class="preview-scroll">
                        <div class="preview-viewport">
                            <iframe title="Salient Features product page preview" sandbox="allow-same-origin"
                                data-base-url="{{ url('/') }}/"
                                data-bootstrap-css="{{ asset('frontend/css/bootstrap.min.css') }}"
                                data-fonts-css="{{ asset('frontend/css/google-fonts.css') }}"
                                data-style-css="{{ asset('frontend/css/style.css') }}"
                                data-salient-css="{{ asset('frontend/css/salient-features.css') }}?v=3"></iframe>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
