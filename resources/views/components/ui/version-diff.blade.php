{{-- resources/views/components/ui/version-diff.blade.php --}}
{{--
    Diff side-by-side entre duas versões de uma entidade.
    Usado na página versions/show.blade.php.j2.

    Uso:
        <x-ui.version-diff :versionA="$versionA" :versionB="$versionB" />

    Cada versão deve ter:
        $version->version_number
        $version->created_at
        $version->user->name
        $version->data             — array/objeto com os campos e valores da versão
--}}
@props([
    'versionA',   {{-- versão mais antiga (esquerda) --}}
    'versionB',   {{-- versão mais recente (direita) --}}
    'labels'      => [],   {{-- mapa de campos para labels: ['vc_name' => 'Nome'] --}}
    'exclude'     => ['id', 'created_at', 'updated_at', 'deleted_at'],
])

@php
    $dataA  = (array) ($versionA->data ?? []);
    $dataB  = (array) ($versionB->data ?? []);
    $fields = array_unique(array_merge(array_keys($dataA), array_keys($dataB)));
    $fields = array_diff($fields, $exclude);

    $changedOnly = false;  // pode ser prop futura
@endphp

{{-- Cabeçalho das versões --}}
<div class="row g-4 mb-4">
    <div class="col-6">
        <div class="card border-0 bg-label-secondary">
            <div class="card-body py-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="avatar avatar-sm bg-secondary rounded-circle">
                        <span class="text-white fw-bold small">v{{ $versionA->version_number }}</span>
                    </div>
                    <div>
                        <div class="fw-medium small">Versão {{ $versionA->version_number }}</div>
                        <div class="text-muted small">
                            {{ $versionA->created_at->format('d/m/Y H:i') }}
                            @if(optional($versionA->user)->name)· {{ $versionA->user->name }}@endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="card border-0 bg-label-primary">
            <div class="card-body py-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="avatar avatar-sm bg-primary rounded-circle">
                        <span class="text-white fw-bold small">v{{ $versionB->version_number }}</span>
                    </div>
                    <div>
                        <div class="fw-medium small">Versão {{ $versionB->version_number }}</div>
                        <div class="text-muted small">
                            {{ $versionB->created_at->format('d/m/Y H:i') }}
                            @if(optional($versionB->user)->name)· {{ $versionB->user->name }}@endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabela diff --}}
<div class="table-responsive">
    <table class="table table-bordered table-sm mb-0">
        <thead class="table-light">
            <tr>
                <th style="width:20%">Campo</th>
                <th style="width:40%">
                    <i class="icon-base bx bx-left-arrow-alt me-1 text-muted"></i>
                    Versão {{ $versionA->version_number }}
                </th>
                <th style="width:40%">
                    <i class="icon-base bx bx-right-arrow-alt me-1 text-muted"></i>
                    Versão {{ $versionB->version_number }}
                </th>
            </tr>
        </thead>
        <tbody>
            @forelse($fields as $field)
                @php
                    $valA    = $dataA[$field] ?? null;
                    $valB    = $dataB[$field] ?? null;
                    $changed = $valA !== $valB;
                    $label   = $labels[$field] ?? ucfirst(str_replace('_', ' ', $field));
                @endphp
                <tr class="{{ $changed ? 'table-warning' : '' }}">
                    <td class="fw-medium small">
                        {{ $label }}
                        @if($changed)
                            <i class="icon-base bx bx-edit-alt text-warning ms-1" title="Alterado"></i>
                        @endif
                    </td>
                    <td class="small {{ $changed ? 'text-danger' : 'text-muted' }}">
                        @if($valA !== null && $valA !== '')
                            {{ Str::limit((string)$valA, 120) }}
                        @else
                            <span class="text-muted fst-italic">vazio</span>
                        @endif
                    </td>
                    <td class="small {{ $changed ? 'text-success' : 'text-muted' }}">
                        @if($valB !== null && $valB !== '')
                            {{ Str::limit((string)$valB, 120) }}
                        @else
                            <span class="text-muted fst-italic">vazio</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted py-4">
                        Nenhum campo para comparar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if(count(array_filter($fields, fn($f) => ($dataA[$f] ?? null) !== ($dataB[$f] ?? null))) === 0)
    <div class="text-center text-muted small mt-3">
        <i class="icon-base bx bx-check-circle text-success me-1"></i>
        Estas duas versões são idênticas.
    </div>
@endif
