@props([
    'entity'     => null,
    'uploadUrl'  => null,
    'deleteUrl'  => null,
    'sortUrl'    => null,
    'col'        => 'col-12',
    'maxFiles'   => 20,
    'maxSize'    => 10,
    'accept'     => 'image/*,application/pdf',
    'sortable'   => true,
    'columns'    => 3,
])

@php
    $galleryId = 'media_gallery_' . uniqid();
    $mediaItems = $entity?->mediaFiles ?? collect();
@endphp

<div class="{{ $col }} mb-3">
    <label class="form-label">
        <i class="ri-image-line me-1"></i> Ficheiros de média
    </label>

    {{-- Grid de ficheiros existentes --}}
    @if($mediaItems->isNotEmpty())
        <div
            id="{{ $galleryId }}_existing"
            class="row g-2 mb-3"
            @if($sortable && $sortUrl) data-sort-url="{{ $sortUrl }}" @endif
        >
            @foreach($mediaItems as $media)
                <div class="col-{{ intdiv(12, $columns) }} media-item-wrapper" data-id="{{ $media->id }}">
                    <div class="card border position-relative h-100">
                        @if($sortable && $sortUrl)
                            <span class="position-absolute top-0 start-0 m-1 text-muted" style="cursor:grab;">
                                <i class="ri-drag-move-fill"></i>
                            </span>
                        @endif

                        <div class="card-body p-2 text-center">
                            @if(Str::startsWith($media->mime_type ?? '', 'image/'))
                                <img
                                    src="{{ Storage::url($media->path) }}"
                                    class="img-fluid rounded"
                                    style="max-height:100px;object-fit:cover;width:100%;"
                                    data-bs-toggle="modal"
                                    data-bs-target="#lightboxModal"
                                    data-src="{{ Storage::url($media->path) }}"
                                    data-caption="{{ $media->name ?? '' }}"
                                    style="cursor:zoom-in"
                                />
                            @else
                                <div class="py-3">
                                    <i class="ri-file-line fs-1 text-primary"></i>
                                </div>
                            @endif

                            <p class="small text-truncate mb-1 mt-1">{{ $media->name ?? basename($media->path) }}</p>
                        </div>

                        @if($deleteUrl)
                        <div class="card-footer p-1 text-center">
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-danger w-100 btn-delete-media"
                                data-url="{{ str_replace(':id', $media->id, $deleteUrl) }}"
                                data-wrapper="#{{ $galleryId }}_existing [data-id='{{ $media->id }}']"
                            >
                                <i class="ri-delete-bin-line me-1"></i> Remover
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Zona de upload --}}
    @if($uploadUrl)
        <div
            id="{{ $galleryId }}_dropzone"
            class="dropzone border rounded p-3 text-center bg-body-secondary"
            style="min-height:120px;cursor:pointer;"
        >
            <div class="dz-message">
                <i class="ri-upload-cloud-2-line fs-2 text-primary mb-2 d-block"></i>
                <span class="text-muted">Arraste ficheiros aqui ou clique para seleccionar</span>
                <br>
                <small class="text-muted">Máx. {{ $maxFiles }} ficheiros · {{ $maxSize }}MB cada</small>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
(function () {
    @if($uploadUrl)
    if (typeof Dropzone !== 'undefined') {
        Dropzone.autoDiscover = false;

        const dz = new Dropzone('#{{ $galleryId }}_dropzone', {
            url:            '{{ $uploadUrl }}',
            maxFiles:       {{ $maxFiles }},
            maxFilesize:    {{ $maxSize }},
            acceptedFiles:  '{{ $accept }}',
            headers:        { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '' },
            addRemoveLinks: true,
            dictDefaultMessage: '',
            success: function (file, response) {
                showToast('Ficheiro enviado com sucesso.', 'success');
            },
            error: function (file, message) {
                showToast(typeof message === 'string' ? message : 'Erro ao enviar ficheiro.', 'danger');
            },
        });
    }
    @endif

    @if($sortable && $sortUrl)
    const grid = document.getElementById('{{ $galleryId }}_existing');
    if (grid && typeof Sortable !== 'undefined') {
        Sortable.create(grid, {
            handle: '.ri-drag-move-fill',
            animation: 150,
            onEnd: function () {
                const order = [...grid.querySelectorAll('[data-id]')].map(el => el.dataset.id);
                fetch('{{ $sortUrl }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                    },
                    body: JSON.stringify({ order }),
                });
            },
        });
    }
    @endif

    // Eliminar media existente
    document.querySelectorAll('.btn-delete-media').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!confirm('Remover este ficheiro?')) return;
            const url     = this.dataset.url;
            const wrapper = document.querySelector(this.dataset.wrapper);
            fetch(url, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '' },
            }).then(r => {
                if (r.ok) { wrapper?.remove(); showToast('Ficheiro removido.', 'success'); }
                else       { showToast('Erro ao remover ficheiro.', 'danger'); }
            });
        });
    });
})();
</script>
@endpush
