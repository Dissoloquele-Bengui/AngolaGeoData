{{-- resources/views/components/ui/version-list.blade.php --}}
{{--
    Lista de versões para entidades com capability `versioned`.
    Cada versão tem botão de restaurar com confirmação.

    Uso:
        <x-ui.version-list :versions="$item->versions" :item="$item" />

    Cada versão deve ter:
        $version->id
        $version->version_number   — número da versão (1, 2, 3...)
        $version->created_at       — data de criação
        $version->user->name       — utilizador que criou
        $version->is_current       — se é a versão activa
        $version->vc_change_note   — nota da alteração (opcional)
--}}
@props([
    'versions'     => collect(),
    'item',
    'restoreRoute' => null,   {{-- route('entity.versions.restore', [$item, $version]) --}}
    'diffRoute'    => null,   {{-- route('entity.versions.diff', [$item, $version]) --}}
    'emptyMessage' => 'Sem versões anteriores.',
])

@if($versions->isEmpty())
    <p class="text-muted small mb-0">{{ $emptyMessage }}</p>
@else
    <ul class="list-group list-group-flush">
        @foreach($versions as $version)
            @php $isCurrent = $version->is_current ?? false; @endphp
            <li class="list-group-item px-0 py-3 {{ $isCurrent ? 'bg-label-primary rounded' : '' }}">
                <div class="d-flex align-items-start justify-content-between gap-3">

                    {{-- Info da versão --}}
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar avatar-sm {{ $isCurrent ? 'bg-primary' : 'bg-label-secondary' }} rounded-circle">
                            <span class="text-{{ $isCurrent ? 'white' : 'body' }} fw-bold small">
                                v{{ $version->version_number }}
                            </span>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-medium small">
                                    Versão {{ $version->version_number }}
                                </span>
                                @if($isCurrent)
                                    <span class="badge bg-label-primary">Actual</span>
                                @endif
                            </div>
                            <div class="text-muted small">
                                {{ $version->created_at->format('d/m/Y H:i') }}
                                @if(optional($version->user)->name)
                                    · {{ $version->user->name }}
                                @endif
                            </div>
                            @if($version->vc_change_note)
                                <p class="mb-0 small text-body mt-1 fst-italic">
                                    {{ $version->vc_change_note }}
                                </p>
                            @endif
                        </div>
                    </div>

                    {{-- Acções --}}
                    @if(!$isCurrent)
                        <div class="d-flex gap-2 flex-shrink-0">
                            @if($diffRoute)
                                <a
                                    href="{{ route($diffRoute, [$item, $version]) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="Ver diferenças"
                                >
                                    <i class="icon-base bx bx-git-compare"></i>
                                </a>
                            @endif

                            @if($restoreRoute)
                                @can('restore-version', $item)
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#confirmRestoreVersionModal"
                                        data-action="{{ route($restoreRoute, [$item, $version]) }}"
                                        data-version="{{ $version->version_number }}"
                                    >
                                        <i class="icon-base bx bx-undo me-1"></i> Restaurar
                                    </button>
                                @endcan
                            @endif
                        </div>
                    @endif
                </div>
            </li>
        @endforeach
    </ul>

    {{-- Modal de confirmação de restauro --}}
    <div class="modal fade" id="confirmRestoreVersionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Restaurar versão</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="icon-base bx bx-undo bx-lg text-primary mb-3 d-block"></i>
                    <p class="mb-0">
                        Tem a certeza que deseja restaurar a
                        <strong id="restore-version-label">versão</strong>?
                        A versão actual passará a ser a versão anterior.
                    </p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <form id="restore-version-form" method="POST" class="d-inline">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-primary">
                            <i class="icon-base bx bx-undo me-1"></i> Restaurar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('confirmRestoreVersionModal');
        if (!modal) return;
        modal.addEventListener('show.bs.modal', function (e) {
            const btn = e.relatedTarget;
            document.getElementById('restore-version-form').action = btn.dataset.action;
            document.getElementById('restore-version-label').textContent = 'versão ' + btn.dataset.version;
        });
    });
    </script>
    @endpush
@endif
