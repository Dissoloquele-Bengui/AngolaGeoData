{{-- resources/views/components/media/media-item.blade.php --}}
{{--
    Card individual de um ficheiro de média — usado dentro do gallery-grid.

    Uso:
        <x-media.media-item
            :file="$file"
            :deleteUrl="route('users.media.destroy', [$item, $file])"
            galleryId="media-gallery-xyz"
        />
--}}
@props([
    'file',
    'deleteUrl' => null,
    'galleryId' => null,
    'sortable'  => false,
])

@php
    $isImage  = str_starts_with($file->mime_type ?? '', 'image/');
    $isVideo  = str_starts_with($file->mime_type ?? '', 'video/');
    $ext      = strtoupper(pathinfo($file->file_name ?? '', PATHINFO_EXTENSION));
    $fileIcon = match(true) {
        $isImage                                                 => null,
        str_contains($file->mime_type ?? '', 'pdf')             => 'bx bxs-file-pdf text-danger',
        str_contains($file->mime_type ?? '', 'word')            => 'bx bxs-file-doc text-primary',
        str_contains($file->mime_type ?? '', 'sheet')           => 'bx bxs-spreadsheet text-success',
        $isVideo                                                 => 'bx bx-video text-info',
        default                                                  => 'bx bx-file text-secondary',
    };
    $size = isset($file->size)
        ? ($file->size >= 1048576
            ? round($file->size / 1048576, 1) . ' MB'
            : round($file->size / 1024, 0) . ' KB')
        : '';
@endphp

<div class="card border h-100 media-item" data-id="{{ $file->id }}">

    {{-- Thumbnail / Preview --}}
    <div class="position-relative overflow-hidden bg-light" style="height:140px">

        @if($sortable)
            <span
                class="media-sort-handle position-absolute top-0 start-0 p-2 z-1"
                style="cursor:grab"
                title="Arrastar para reordenar"
            >
                <i class="icon-base bx bx-menu text-white" style="text-shadow:0 1px 3px rgba(0,0,0,.5)"></i>
            </span>
        @endif

        @if($isImage)
            <img
                src="{{ $file->url }}"
                alt="{{ $file->file_name }}"
                class="w-100 h-100"
                style="object-fit:cover; cursor:pointer"
                @if($galleryId)
                    data-bs-toggle="modal"
                    data-bs-target="#lightboxModal"
                    data-src="{{ $file->url }}"
                    data-caption="{{ $file->file_name }}"
                    data-gallery="{{ $galleryId }}"
                @endif
            />
        @elseif($isVideo)
            <video
                src="{{ $file->url }}"
                class="w-100 h-100"
                style="object-fit:cover"
                muted
            ></video>
            <div class="position-absolute top-50 start-50 translate-middle">
                <i class="icon-base bx bx-play-circle bx-lg text-white" style="text-shadow:0 2px 6px rgba(0,0,0,.6)"></i>
            </div>
        @else
            <div class="d-flex align-items-center justify-content-center h-100">
                <i class="icon-base {{ $fileIcon }} bx-lg"></i>
            </div>
        @endif

        {{-- Overlay de acções ao hover --}}
        <div
            class="position-absolute bottom-0 end-0 p-1 d-flex gap-1 media-overlay"
            style="opacity:0; transition:opacity .2s"
        >
            <a
                href="{{ $file->url }}"
                target="_blank"
                class="btn btn-sm btn-icon bg-white rounded-circle shadow-sm"
                title="Ver / Descarregar"
                download
            >
                <i class="icon-base bx bx-download text-dark icon-xs"></i>
            </a>

            @if($deleteUrl)
                <button
                    type="button"
                    class="btn btn-sm btn-icon bg-white rounded-circle shadow-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#confirmDeleteModal"
                    data-action="{{ $deleteUrl }}"
                    data-item-name="{{ $file->file_name }}"
                    title="Eliminar"
                >
                    <i class="icon-base bx bx-trash text-danger icon-xs"></i>
                </button>
            @endif
        </div>
    </div>

    {{-- Nome e tamanho --}}
    <div class="card-body p-2">
        <p class="mb-0 small fw-medium text-truncate" title="{{ $file->file_name }}">
            {{ $file->file_name }}
        </p>
        @if($size)
            <small class="text-muted">{{ $size }}</small>
        @endif
    </div>

</div>

@once
    @push('scripts')
    <script>
    // Mostrar overlay ao hover nos media items
    document.addEventListener('mouseover', function (e) {
        const item = e.target.closest('.media-item');
        if (item) item.querySelector('.media-overlay').style.opacity = '1';
    });
    document.addEventListener('mouseout', function (e) {
        const item = e.target.closest('.media-item');
        if (item) item.querySelector('.media-overlay').style.opacity = '0';
    });
    </script>
    @endpush
@endonce
