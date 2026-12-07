{{-- resources/views/components/media/lightbox.blade.php --}}
{{--
    Modal lightbox para visualização de imagens em tamanho completo.
    Incluir UMA VEZ no layout (app.blade.php) ou por página.
    As imagens disparam o lightbox via data attributes.

    Uso no layout:
        <x-media.lightbox />

    Cada imagem que deve abrir o lightbox precisa de:
        data-bs-toggle="modal"
        data-bs-target="#lightboxModal"
        data-src="{{ $url }}"
        data-caption="{{ $caption }}"       ← opcional
        data-gallery="{{ $galleryId }}"     ← opcional, para navegação entre imagens

    O componente media-item já inclui estes atributos automaticamente.
--}}

<div
    class="modal fade"
    id="lightboxModal"
    tabindex="-1"
    aria-hidden="true"
    data-bs-backdrop="true"
>
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-transparent border-0 shadow-none">

            {{-- Botão fechar --}}
            <button
                type="button"
                class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3"
                data-bs-dismiss="modal"
                aria-label="Fechar"
                style="filter: drop-shadow(0 1px 3px rgba(0,0,0,.8))"
            ></button>

            {{-- Botão anterior --}}
            <button
                type="button"
                id="lightbox-prev"
                class="btn btn-icon bg-white rounded-circle shadow position-absolute start-0 top-50 translate-middle-y ms-3 z-3 d-none"
                onclick="lightboxNavigate(-1)"
            >
                <i class="icon-base bx bx-chevron-left icon-lg"></i>
            </button>

            {{-- Imagem --}}
            <div class="modal-body p-0 text-center">
                <img
                    id="lightbox-img"
                    src=""
                    alt=""
                    class="img-fluid rounded"
                    style="max-height:85vh; object-fit:contain"
                />
            </div>

            {{-- Caption + contador --}}
            <div class="modal-footer border-0 justify-content-center pt-2 pb-3">
                <div class="text-center text-white">
                    <p id="lightbox-caption" class="mb-1 small"></p>
                    <small id="lightbox-counter" class="text-white-50"></small>
                </div>
            </div>

            {{-- Botão seguinte --}}
            <button
                type="button"
                id="lightbox-next"
                class="btn btn-icon bg-white rounded-circle shadow position-absolute end-0 top-50 translate-middle-y me-3 z-3 d-none"
                onclick="lightboxNavigate(1)"
            >
                <i class="icon-base bx bx-chevron-right icon-lg"></i>
            </button>

        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    let gallery      = [];
    let currentIndex = 0;

    const modal   = document.getElementById('lightboxModal');
    const img     = document.getElementById('lightbox-img');
    const caption = document.getElementById('lightbox-caption');
    const counter = document.getElementById('lightbox-counter');
    const prevBtn = document.getElementById('lightbox-prev');
    const nextBtn = document.getElementById('lightbox-next');

    if (!modal) return;

    modal.addEventListener('show.bs.modal', function (event) {
        const trigger    = event.relatedTarget;
        const src        = trigger.getAttribute('data-src');
        const cap        = trigger.getAttribute('data-caption') || '';
        const galleryId  = trigger.getAttribute('data-gallery');

        if (galleryId) {
            // Recolhe todas as imagens da mesma galeria
            gallery = Array.from(
                document.querySelectorAll(`[data-gallery="${galleryId}"][data-src]`)
            ).map(el => ({
                src: el.getAttribute('data-src'),
                caption: el.getAttribute('data-caption') || '',
            }));
            currentIndex = gallery.findIndex(item => item.src === src);
        } else {
            gallery      = [{ src, caption: cap }];
            currentIndex = 0;
        }

        updateLightbox();
    });

    function updateLightbox() {
        const item = gallery[currentIndex];
        if (!item) return;

        img.src        = item.src;
        img.alt        = item.caption;
        caption.textContent = item.caption;
        counter.textContent = gallery.length > 1
            ? `${currentIndex + 1} / ${gallery.length}`
            : '';

        const hasMultiple = gallery.length > 1;
        prevBtn.classList.toggle('d-none', !hasMultiple);
        nextBtn.classList.toggle('d-none', !hasMultiple);
    }

    window.lightboxNavigate = function (direction) {
        currentIndex = (currentIndex + direction + gallery.length) % gallery.length;
        updateLightbox();
    };

    // Navegação por teclado
    document.addEventListener('keydown', function (e) {
        if (!modal.classList.contains('show')) return;
        if (e.key === 'ArrowLeft')  lightboxNavigate(-1);
        if (e.key === 'ArrowRight') lightboxNavigate(1);
    });
})();
</script>
@endpush
