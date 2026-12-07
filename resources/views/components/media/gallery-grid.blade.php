{{-- resources/views/components/media/gallery-grid.blade.php --}}
{{--
    Galeria de média em grelha com suporte a lightbox, reordenação e upload inline.

    Uso:
        <x-media.gallery-grid
            :items="$item->mediaFiles"
            :uploadUrl="route('users.media.store', $item)"
            :sortUrl="route('users.media.reorder', $item)"
            :deleteUrl="route('users.media.destroy', [$item, ':id'])"
            :sortable="true"
            :uploadable="true"
        />

    Cada item deve ter:
        $file->id
        $file->file_name      — nome do ficheiro
        $file->mime_type      — ex: image/jpeg
        $file->url            — URL público
        $file->size           — tamanho em bytes
--}}
@props([
    'items'      => collect(),
    'uploadUrl'  => null,
    'sortUrl'    => null,
    'deleteUrl'  => null,   {{-- deve ter :id como placeholder, ex: route('...', [$item, ':id']) --}}
    'sortable'   => false,
    'uploadable' => false,
    'columns'    => 4,      {{-- colunas no grid: 2|3|4|6 --}}
    'galleryId'  => 'media-gallery-' . uniqid(),
])

@php
    $colClass = match((int)$columns) {
        2       => 'col-sm-6',
        3       => 'col-sm-6 col-md-4',
        6       => 'col-sm-4 col-md-2',
        default => 'col-sm-6 col-md-3',
    };
@endphp

<div id="{{ $galleryId }}">

    {{-- Upload zone inline --}}
    @if($uploadable && $uploadUrl)
        
        <x-media.media-upload-zone
            :url="$uploadUrl"
            :galleryId="$galleryId"
            class="mb-4"
        />
    @endif

    {{-- Grid de ficheiros --}}
    @if($items->isEmpty())
        <x-ui.empty-state
            icon="bx bx-images"
            title="Sem ficheiros"
            description="Ainda não foram adicionados ficheiros a este registo."
            size="sm"
        />
    @else
        <div class="row g-3" id="{{ $galleryId }}-grid">
            @foreach($items as $file)
                <div class="{{ $colClass }}" data-id="{{ $file->id }}">
                    <x-media.media-item
                        :file="$file"
                        :deleteUrl="$deleteUrl ? str_replace(':id', $file->id, $deleteUrl) : null"
                        :galleryId="$galleryId"
                        :sortable="$sortable"
                    />
                </div>
            @endforeach
        </div>
    @endif

</div>

@if($sortable && $sortUrl && !$items->isEmpty())
    @push('scripts')
    <script>
    (function () {
        const grid = document.getElementById('{{ $galleryId }}-grid');
        if (!grid || typeof Sortable === 'undefined') return;

        Sortable.create(grid, {
            animation: 150,
            handle: '.media-sort-handle',
            onEnd: function () {
                const ids = Array.from(grid.querySelectorAll('[data-id]'))
                    .map(el => el.dataset.id);

                fetch('{{ $sortUrl }}', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ ids }),
                }).then(() => {
                    if (typeof showToast === 'function') showToast('Ordem guardada.', 'success');
                });
            }
        });
    })();
    </script>
    @endpush
@endif
