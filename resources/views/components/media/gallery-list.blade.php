{{-- resources/views/components/media/gallery-list.blade.php --}}
{{--
    Galeria de média em lista — mostra nome, tipo, tamanho e acções.

    Uso:
        <x-media.gallery-list
            :items="$item->mediaFiles"
            :deleteUrl="route('users.media.destroy', [$item, ':id'])"
        />
--}}
@props([
    'items'     => collect(),
    'deleteUrl' => null,
    'showSize'  => true,
    'showDate'  => true,
])

@if($items->isEmpty())
    <x-ui.empty-state
        icon="bx bx-file"
        title="Sem ficheiros"
        description="Ainda não foram adicionados ficheiros."
        size="sm"
    />
@else
    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0">
            <thead>
                <tr>
                    <th>Ficheiro</th>
                    <th>Tipo</th>
                    @if($showSize)<th>Tamanho</th>@endif
                    @if($showDate)<th>Data</th>@endif
                    <th class="text-end">Acções</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $file)
                    @php
                        $isImage = str_starts_with($file->mime_type ?? '', 'image/');
                        $icon    = match(true) {
                            $isImage                                      => 'bx bx-image',
                            str_contains($file->mime_type ?? '', 'pdf')   => 'bx bxs-file-pdf',
                            str_contains($file->mime_type ?? '', 'word')  => 'bx bxs-file-doc',
                            str_contains($file->mime_type ?? '', 'sheet') => 'bx bxs-spreadsheet',
                            str_contains($file->mime_type ?? '', 'video') => 'bx bx-video',
                            default                                       => 'bx bx-file',
                        };
                        $size = $file->size
                            ? ($file->size >= 1048576
                                ? round($file->size / 1048576, 1) . ' MB'
                                : round($file->size / 1024, 0) . ' KB')
                            : '—';
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($isImage)
                                    <img
                                        src="{{ $file->url }}"
                                        alt="{{ $file->file_name }}"
                                        class="rounded"
                                        style="width:36px;height:36px;object-fit:cover"
                                    />
                                @else
                                    <div class="avatar avatar-sm">
                                        <span class="avatar-initial rounded bg-label-secondary">
                                            <i class="icon-base {{ $icon }}"></i>
                                        </span>
                                    </div>
                                @endif
                                <span class="fw-medium small">{{ $file->file_name }}</span>
                            </div>
                        </td>
                        <td class="small text-muted">{{ strtoupper(pathinfo($file->file_name, PATHINFO_EXTENSION)) }}</td>
                        @if($showSize)<td class="small text-muted">{{ $size }}</td>@endif
                        @if($showDate)
                            <td class="small text-muted">
                                {{ optional($file->created_at)->format('d/m/Y') }}
                            </td>
                        @endif
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <a
                                    href="{{ $file->url }}"
                                    target="_blank"
                                    class="btn btn-icon btn-sm btn-text-secondary"
                                    title="Ver / Descarregar"
                                    download
                                >
                                    <i class="icon-base bx bx-download"></i>
                                </a>

                                @if($deleteUrl)
                                    <button
                                        type="button"
                                        class="btn btn-icon btn-sm btn-text-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#confirmDeleteModal"
                                        data-action="{{ str_replace(':id', $file->id, $deleteUrl) }}"
                                        data-item-name="{{ $file->file_name }}"
                                        title="Eliminar"
                                    >
                                        <i class="icon-base bx bx-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
