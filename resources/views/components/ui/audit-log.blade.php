{{-- resources/views/components/ui/audit-log.blade.php --}}
{{--
    Timeline de auditoria para entidades com capability `auditable`.

    Tabela: {entity}_histories
    Formato de js_changed_fields:
        { "dc_sale_price": { "old": 500.00, "new": 650.00 } }

    Uso:
        <x-ui.audit-log :logs="$item->histories()->with('changedBy')->latest('ts_occurred_at')->get()" />
--}}
@props([
    'logs'         => collect(),
    'emptyMessage' => 'Sem histórico de alterações.',
])

@php
    $eventConfig = [
        'created' => ['icon' => 'bx bx-plus-circle', 'color' => 'success', 'label' => 'Criado'],
        'updated' => ['icon' => 'bx bx-edit',        'color' => 'primary', 'label' => 'Editado'],
        'deleted' => ['icon' => 'bx bx-trash',       'color' => 'danger',  'label' => 'Eliminado'],
    ];
@endphp

@if($logs->isEmpty())
    <p class="text-muted small mb-0">{{ $emptyMessage }}</p>
@else
    <ul class="timeline mb-0" style="list-style:none; padding-left:0;">
        @foreach($logs as $log)
            @php
                $cfg     = $eventConfig[$log->en_action] ?? ['icon' => 'bx bx-history', 'color' => 'secondary', 'label' => ucfirst($log->en_action)];
                $changes = $log->js_changed_fields ?? [];
            @endphp
            <li class="timeline-item mb-4 pb-2">
                <span class="timeline-indicator timeline-indicator-{{ $cfg['color'] }}">
                    <i class="{{ $cfg['icon'] }}"></i>
                </span>
                <div class="timeline-event">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-medium">
                            <span class="badge bg-label-{{ $cfg['color'] }} me-1">{{ $cfg['label'] }}</span>
                            {{ optional($log->changedBy)->name ?? 'Sistema' }}
                        </span>
                        <small class="text-muted">{{ $log->ts_occurred_at->format('d/m/Y H:i') }}</small>
                    </div>

                    @if(!empty($changes))
                        <div class="mt-2">
                            @foreach($changes as $field => $diff)
                                <div class="d-flex align-items-start gap-2 mb-1 small">
                                    <span class="fw-medium text-nowrap" style="min-width:140px;">{{ $field }}</span>
                                    @if(isset($diff['old']))
                                        <span class="text-danger"><s>{{ Str::limit((string)$diff['old'], 60) }}</s></span>
                                        <i class="bx bx-right-arrow-alt text-muted" style="margin-top:2px;"></i>
                                    @endif
                                    @if(isset($diff['new']))
                                        <span class="text-success">{{ Str::limit((string)$diff['new'], 60) }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="small text-muted mb-0 mt-1">Registo {{ strtolower($cfg['label']) }}.</p>
                    @endif
                </div>
            </li>
        @endforeach
    </ul>
@endif