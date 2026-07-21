const clamp = (value, min, max) => Math.min(max, Math.max(min, value));

export class ProductModelViewer {
    constructor() {
        this.modal = document.querySelector('#productModelModal');
        this.viewer = document.querySelector('#productModelViewer');

        if (!this.modal || !this.viewer) return;

        this.stage = this.modal.querySelector('#productModelStage');
        this.title = this.modal.querySelector('#productModelTitle');
        this.loader = this.modal.querySelector('[data-viewer-loader]');
        this.error = this.modal.querySelector('[data-viewer-error]');
        this.arButton = this.modal.querySelector('[data-ar-button]');
        this.arMessage = this.modal.querySelector('[data-ar-message]');
        this.scaleOutput = this.modal.querySelector('[data-scale-output]');
        this.defaultScale = 1;
        this.scale = 1;
        this.initialRadius = null;
        this.lastTrigger = null;
        this.openSequence = 0;
        this.modelViewerReady = null;

        this.bindEvents();
    }

    bindEvents() {
        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('.js-open-3d-viewer');
            if (trigger) {
                event.preventDefault();
                this.lastTrigger = trigger;
                this.open({
                    name: trigger.dataset.productName,
                    glbUrl: trigger.dataset.glbUrl,
                    usdzUrl: trigger.dataset.usdzUrl,
                    thumbnailUrl: trigger.dataset.thumbnailUrl,
                    defaultScale: trigger.dataset.defaultScale,
                });
                return;
            }

            if (event.target.closest('[data-viewer-close]')) this.close();

            const action = event.target.closest('[data-viewer-action]')?.dataset.viewerAction;
            if (!action) return;
            ({
                'zoom-in': () => this.zoom(0.82),
                'zoom-out': () => this.zoom(1.22),
                'scale-up': () => this.changeScale(0.1),
                'scale-down': () => this.changeScale(-0.1),
                reset: () => this.reset(),
                fullscreen: () => this.toggleFullscreen(),
            }[action]?.());
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !this.modal.hidden && !document.fullscreenElement) this.close();
        });

        this.viewer.addEventListener('load', () => this.onLoad());
        this.viewer.addEventListener('error', () => this.showError('The 3D model could not be loaded. Check the GLB file and try again.'));
        this.viewer.addEventListener('progress', (event) => {
            if (event.detail?.totalProgress < 1) this.showLoading();
        });
        this.viewer.addEventListener('ar-status', (event) => {
            if (event.detail?.status === 'failed') {
                this.showArMessage('AR could not start on this device. You can still rotate and inspect the 3D model.');
            }
        });
        document.addEventListener('fullscreenchange', () => {
            this.stage.classList.toggle('is-fullscreen', document.fullscreenElement === this.stage);
        });
    }

    async open(productData) {
        const sequence = ++this.openSequence;
        this.modal.hidden = false;
        this.modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('model-modal-open');
        this.modal.querySelector('[data-viewer-close]').focus();
        this.showLoading();

        try {
            await this.ensureModelViewer();
            if (sequence === this.openSequence) this.setModelData(productData);
        } catch (_) {
            if (sequence === this.openSequence) this.showError('The 3D viewer could not be started. Please refresh and try again.');
        }
    }

    ensureModelViewer() {
        if (window.customElements.get('model-viewer')) return Promise.resolve();
        this.modelViewerReady ??= import('@google/model-viewer');
        return this.modelViewerReady;
    }

    close() {
        this.openSequence += 1;
        this.modal.hidden = true;
        this.modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('model-modal-open');
        this.clearModelData();
        this.lastTrigger?.focus();
    }

    setModelData(productData) {
        this.clearModelData();
        this.title.textContent = productData.name || '3D product viewer';
        this.defaultScale = clamp(Number.parseFloat(productData.defaultScale) || 1, 0.2, 5);
        this.scale = this.defaultScale;
        this.updateScale();
        this.showLoading();

        if (!productData.glbUrl) {
            this.showError('No GLB model is available for this product.');
            return;
        }

        this.viewer.alt = `3D model of ${productData.name || 'product'}`;
        if (productData.thumbnailUrl) this.viewer.setAttribute('poster', productData.thumbnailUrl);
        this.viewer.setAttribute('src', productData.glbUrl);
        if (productData.usdzUrl) this.viewer.setAttribute('ios-src', productData.usdzUrl);
    }

    clearModelData() {
        this.viewer.removeAttribute('src');
        this.viewer.removeAttribute('ios-src');
        this.viewer.removeAttribute('poster');
        this.viewer.alt = '';
        this.initialRadius = null;
        this.hideLoading();
        this.error.classList.add('is-hidden');
        this.error.textContent = '';
        this.arButton.classList.add('is-hidden');
        this.arMessage.classList.add('is-hidden');
        this.arMessage.textContent = '';
    }

    onLoad() {
        this.hideLoading();
        this.error.classList.add('is-hidden');
        try {
            this.initialRadius = this.viewer.getCameraOrbit().radius;
        } catch (_) {
            this.initialRadius = null;
        }
        this.updateArAvailability();
    }

    zoom(factor) {
        try {
            const orbit = this.viewer.getCameraOrbit();
            const baseline = this.initialRadius || orbit.radius;
            const radius = clamp(orbit.radius * factor, baseline * 0.2, baseline * 5);
            this.viewer.cameraOrbit = `${orbit.theta}rad ${orbit.phi}rad ${radius}m`;
            this.viewer.jumpCameraToGoal?.();
        } catch (_) {
            this.showError('Zoom is available after the model finishes loading.');
        }
    }

    changeScale(amount) {
        this.scale = clamp(Math.round((this.scale + amount) * 10) / 10, 0.2, 5);
        this.updateScale();
    }

    updateScale() {
        this.viewer.scale = `${this.scale} ${this.scale} ${this.scale}`;
        this.scaleOutput.textContent = `${this.scale.toFixed(1)}×`;
    }

    reset() {
        this.scale = this.defaultScale;
        this.updateScale();
        this.viewer.cameraOrbit = 'auto auto auto';
        this.viewer.cameraTarget = 'auto auto auto';
        this.viewer.fieldOfView = 'auto';
        this.viewer.autoRotate = true;
        this.viewer.jumpCameraToGoal?.();
    }

    async toggleFullscreen() {
        if (!document.fullscreenEnabled || !this.stage.requestFullscreen) {
            this.showError('Full screen is not supported by this browser.');
            return;
        }

        try {
            if (document.fullscreenElement) await document.exitFullscreen();
            else await this.stage.requestFullscreen();
        } catch (_) {
            this.showError('The viewer could not enter full screen.');
        }
    }

    updateArAvailability() {
        const isAppleMobile = /iPhone|iPad|iPod/i.test(navigator.userAgent) ||
            (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
        const missingAppleModel = isAppleMobile && !this.viewer.hasAttribute('ios-src');
        const available = Boolean(this.viewer.canActivateAR) && !missingAppleModel;

        this.arButton.classList.toggle('is-hidden', !available);
        if (missingAppleModel) {
            this.showArMessage('AR on iPhone and iPad requires a USDZ model. You can still inspect this product in 3D.');
        } else if (!available) {
            this.showArMessage('AR viewing is not supported on this device. You can still rotate and inspect the 3D model.');
        }
    }

    showLoading() {
        this.loader.classList.remove('is-hidden');
    }

    hideLoading() {
        this.loader.classList.add('is-hidden');
    }

    showError(message) {
        this.hideLoading();
        this.error.textContent = message;
        this.error.classList.remove('is-hidden');
    }

    showArMessage(message) {
        this.arMessage.textContent = message;
        this.arMessage.classList.remove('is-hidden');
    }
}

const initializeProductModelViewer = () => {
    if (window.productModelViewer) return window.productModelViewer;

    const modal = document.querySelector('#productModelModal');
    const viewer = document.querySelector('#productModelViewer');
    if (!modal || !viewer) return null;

    window.productModelViewer = new ProductModelViewer();
    return window.productModelViewer;
};

// The production module is normally deferred, but waiting for the DOM also
// covers browsers and embedded webviews that evaluate it before the component
// at the end of <body> has been parsed.
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeProductModelViewer, { once: true });
} else {
    initializeProductModelViewer();
}
