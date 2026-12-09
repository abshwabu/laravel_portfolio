<div class="modal-overlay" id="project-modal" hidden>
    <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <button type="button" class="modal-close" aria-label="Close">&times;</button>
        <div class="modal-gallery" id="modal-gallery">
            <div class="modal-gallery-viewport">
                <picture class="modal-picture">
                    <source class="modal-source-avif" type="image/avif" srcset="">
                    <source class="modal-source-webp" type="image/webp" srcset="">
                    <img class="modal-image" src="" alt="Project preview" width="800" height="450" loading="lazy" decoding="async">
                </picture>
                <button type="button" class="gallery-nav gallery-prev" aria-label="Previous image" hidden>
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
                </button>
                <button type="button" class="gallery-nav gallery-next" aria-label="Next image" hidden>
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </button>
                <span class="gallery-counter" hidden></span>
            </div>
            <div class="modal-thumbnails" role="tablist" aria-label="Project images" hidden></div>
        </div>
        <h3 class="modal-title" id="modal-title"></h3>
        <div class="modal-tags"></div>
        <p class="modal-description"></p>
        <div class="modal-actions">
            <a href="#" class="btn btn-primary modal-button-live" target="_blank" rel="noopener noreferrer">
                <span>View Live</span>
                <x-app-icon name="external-link" width="16px" height="16px" />
            </a>
            <a href="#" class="btn btn-secondary modal-button-github" target="_blank" rel="noopener noreferrer">
                <x-app-icon name="github" width="16px" height="16px" />
                <span>View Code</span>
            </a>
        </div>
    </div>
</div>
