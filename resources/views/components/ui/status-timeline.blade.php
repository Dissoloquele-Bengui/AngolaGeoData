{{-- resources/views/components/ui/status-timeline.blade.php --}}
@props([
    'logs',
    'colorMap'     => [],   {{-- opcional: ['pending' => 'warning', ...] passado pelo controller --}}
    'emptyMessage' => 'Sem transições registadas.',
])

@php
    // Mapa de fallback — sobreposto pelo colorMap passado via prop
    $defaultColors = [
        'pending'    => 'warning',
        'confirmed'  => 'primary',
        'shipped'    => 'info',
        'delivered'  => 'success',
        'cancelled'  => 'danger',
        'active'     => 'success',
        'inactive'   => 'secondary',
        'draft'      => 'secondary',
        'submitted'  => 'info',
        'approved'   => 'success',
        'rejected'   => 'danger',
        'completed'  => 'primary',
        'archived'   => 'dark',
    ];
    $resolvedColors = array_merge($defaultColors, $colorMap);
@endphp

@if($logs->isEmpty())
    <x-ui.empty-state
        icon="bx bx-time-five"
        title="Sem histórico"
        :description="$emptyMessage"
        size="sm"
    />
@else
    <ul class="timeline mb-0 ps-1">
        @foreach($logs as $log)
            @php
                $statusTo   = strtolower($log->vc_to   ?? '');
                $statusFrom = strtolower($log->vc_from ?? '');
                $color      = $resolvedColors[$statusTo] ?? 'secondary';
                $colorFrom  = $resolvedColors[$statusFrom] ?? 'secondary';
            @endphp
            <li class="timeline-item timeline-item-transparent">
                <span class="timeline-point timeline-point-{{ $color }}"></span>
                <div class="timeline-event">

                    {{-- Cabeçalho: transição de → para --}}
                    <div class="flex-wrap gap-2 mb-1 timeline-header d-flex align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            @if($statusFrom)
                                <span class="badge bg-label-{{ $colorFrom }}">
                                    {{ ucfirst(str_replace('_', ' ', $statusFrom)) }}
                                </span>
                                <i class="bx bx-right-arrow-alt text-muted"></i>
                            @endif
                            <span class="badge bg-label-{{ $color }}">
                                {{ ucfirst(str_replace('_', ' ', $statusTo)) }}
                            </span>
                        </div>
                        <small class="text-muted ms-auto">
                            {{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i') }}
                        </small>
                    </div>

                    {{-- Utilizador responsável --}}
                    @if($log->vc_username ?? $log->user ?? null)
                        <div class="gap-1 mb-2 d-flex align-items-center">
                            <i class="bx bx-user text-muted" style="font-size:.85rem"></i>
                            <small class="fw-medium text-muted">
                                {{ $log->vc_username ?? ($log->user->name ?? 'Sistema') }}
                            </small>
                        </div>
                    @endif

                    {{-- Comentário (quando existe) --}}
                    @if($log->vc_comment ?? null)
                        <div class="p-2 rounded bg-light border-start border-3 border-{{ $color }}">
                            <p class="mb-0 small text-body">
                                <i class="bx bxs-quote-alt-left text-muted me-1"></i>
                                {{ $log->vc_comment }}
                            </p>
                        </div>
                    @endif

                </div>
            </li>
        @endforeach
    </ul>
@endif