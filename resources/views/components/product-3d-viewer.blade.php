<div id="productModelModal" class="model-modal" hidden aria-hidden="true">
    <div class="model-modal__backdrop" data-viewer-close></div>
    <section class="model-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="productModelTitle">
        <header class="model-modal__header">
            <div>
                <span class="eyebrow">Interactive preview</span>
                <h2 id="productModelTitle">3D product viewer</h2>
            </div>
            <button type="button" class="icon-button" data-viewer-close aria-label="Close 3D viewer">&times;</button>
        </header>

        <div id="productModelStage" class="model-stage">
            <model-viewer
                id="productModelViewer"
                camera-controls
                auto-rotate
                ar
                ar-modes="webxr scene-viewer quick-look"
                ar-scale="auto"
                shadow-intensity="1"
                exposure="1"
                environment-image="neutral"
                interaction-prompt="auto"
                loading="eager">
                <button type="button" slot="ar-button" class="button button--ar is-hidden" data-ar-button>
                    View in Your Space
                </button>
            </model-viewer>

            <div class="model-loader" data-viewer-loader role="status">
                <span class="spinner"></span>
                <span>Loading 3D model…</span>
            </div>
            <div class="model-error is-hidden" data-viewer-error role="alert"></div>
            <button type="button" class="button model-stage__fullscreen" data-viewer-action="fullscreen">Full screen</button>
        </div>

        <div class="model-controls" aria-label="3D viewer controls">
            <div class="control-group">
                <span class="control-label">Zoom</span>
                <button type="button" class="control-button" data-viewer-action="zoom-out" aria-label="Zoom out">−</button>
                <button type="button" class="control-button" data-viewer-action="zoom-in" aria-label="Zoom in">+</button>
            </div>
            <div class="control-group">
                <span class="control-label">Model size</span>
                <button type="button" class="control-button" data-viewer-action="scale-down" aria-label="Decrease model size">−</button>
                <output class="scale-output" data-scale-output>1.0×</output>
                <button type="button" class="control-button" data-viewer-action="scale-up" aria-label="Increase model size">+</button>
            </div>
            <button type="button" class="button button--secondary" data-viewer-action="reset">Reset view</button>
        </div>
        <p class="ar-message is-hidden" data-ar-message></p>
    </section>
</div>
