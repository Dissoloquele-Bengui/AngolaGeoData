{{-- resources/views/components/ui/approval-bar.blade.php --}}
{{--
    Barra de aprovação para entidades com capability `approvable`.
    Mostra estado actual e botões condicionais por permissão.

    Uso:
        <x-ui.approval-bar :item="$item" />

    O item deve ter:
        $item->en_approval_status  — draft | submitted | approved | rejected
        $item->vc_rejection_reason — motivo de rejeição (se rejeitado)
        $item->submittedBy         — relação com o utilizador que submeteu
        $item->approvedBy          — relação com o utilizador que aprovou
        $item->submitted_at        — timestamp de submissão
        $item->approved_at         — timestamp de aprovação
--}}
@props([
    'item',
    'submitRoute'  => null,   {{-- route('entity.submit', $item)  --}}
    'approveRoute' => null,   {{-- route('entity.approve', $item) --}}
    'rejectRoute'  => null,   {{-- route('entity.reject', $item)  --}}
])

@php
    $status = $item->en_approval_status ?? 'draft';

    $steps = [
        'draft'     => ['label' => 'Rascunho',  'color' => 'secondary', 'icon' => 'bx bx-edit',         'step' => 1],
        'submitted' => ['label' => 'Submetido', 'color' => 'info',      'icon' => 'bx bx-send',         'step' => 2],
        'approved'  => ['label' => 'Aprovado',  'color' => 'success',   'icon' => 'bx bx-check-shield', 'step' => 3],
        'rejected'  => ['label' => 'Rejeitado', 'color' => 'danger',    'icon' => 'bx bx-shield-x',     'step' => 2],
    ];

    $current = $steps[$status] ?? $steps['draft'];
@endphp

<div class="card border-0 bg-label-{{ $current['color'] }} mb-4">
    <div class="card-body py-3 px-4">

        {{-- Estado actual --}}
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar avatar-sm bg-{{ $current['color'] }} rounded-circle">
                    <i class="icon-base {{ $current['icon'] }} text-white"></i>
                </div>
                <div>
                    <div class="fw-medium">{{ $current['label'] }}</div>
                    <small class="text-muted">
                        @if($status === 'submitted' && $item->submitted_at)
                            Submetido em {{ $item->submitted_at->format('d/m/Y H:i') }}
                            @if(optional($item->submittedBy)->name)
                                por {{ $item->submittedBy->name }}
                            @endif
                        @elseif($status === 'approved' && $item->approved_at)
                            Aprovado em {{ $item->approved_at->format('d/m/Y H:i') }}
                            @if(optional($item->approvedBy)->name)
                                por {{ $item->approvedBy->name }}
                            @endif
                        @elseif($status === 'draft')
                            Ainda não submetido para aprovação
                        @endif
                    </small>
                </div>
            </div>

            {{-- Botões condicionais --}}
            <div class="d-flex gap-2 flex-wrap">
                @if($status === 'draft' && $submitRoute)
                    @can('submit', $item)
                        <form action="{{ $submitRoute }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-info">
                                <i class="icon-base bx bx-send me-1"></i> Submeter para aprovação
                            </button>
                        </form>
                    @endcan
                @endif

                @if($status === 'submitted')
                    @if($approveRoute)
                        @can('approve', $item)
                            <form action="{{ $approveRoute }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="icon-base bx bx-check me-1"></i> Aprovar
                                </button>
                            </form>
                        @endcan
                    @endif

                    @if($rejectRoute)
                        @can('reject', $item)
                            <button
                                type="button"
                                class="btn btn-sm btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#rejectFormModal"
                                data-action="{{ $rejectRoute }}"
                                data-label="Rejeitar"
                            >
                                <i class="icon-base bx bx-x me-1"></i> Rejeitar
                            </button>
                        @endcan
                    @endif
                @endif
            </div>
        </div>

        {{-- Motivo de rejeição --}}
        @if($status === 'rejected' && $item->vc_rejection_reason)
            <hr class="my-3 opacity-25">
            <div class="d-flex gap-2 align-items-start">
                <i class="icon-base bx bx-comment-error text-danger mt-1"></i>
                <div>
                    <small class="text-muted d-block mb-1">Motivo da rejeição:</small>
                    <p class="mb-0 small fst-italic">{{ $item->vc_rejection_reason }}</p>
                </div>
            </div>
        @endif

    </div>
</div>
