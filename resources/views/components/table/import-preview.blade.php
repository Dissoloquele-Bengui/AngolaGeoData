{{-- resources/views/components/table/import-preview.blade.php --}}
@props([
    'headers'    => [],
    'rows'       => [],
    'importErrors' => [], {{-- Mudamos o nome para evitar conflito com o $errors global --}}
    'confirmUrl',
    'cancelUrl',
    'token'      => null,
    'summary'    => []
])

@php
    $totalRows  = $summary['total'] ?? count($rows);
    $errorCount = $summary['error_count'] ?? 0;
    $validCount = $summary['valid_count'] ?? ($totalRows - $errorCount);
@endphp

{{-- 1. RESUMO (CARDS) --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 bg-label-primary text-center p-3">
            <div class="fw-bold fs-4">{{ $totalRows }}</div>
            <div class="small text-muted">Total de linhas</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 bg-label-success text-center p-3">
            <div class="fw-bold fs-4">{{ $validCount }}</div>
            <div class="small text-muted">Válidas</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 bg-label-danger text-center p-3">
            <div class="fw-bold fs-4">{{ $errorCount }}</div>
            <div class="small text-muted">Com erro ou inválidas</div>
        </div>
    </div>
    <div class="col-6 col-md-3 d-flex align-items-center">
        @if($errorCount > 0)
            <div class="alert alert-warning mb-0 py-2 px-3 small w-100">
                <i class="bx bx-error me-1"></i>
                Linhas vermelhas não serão importadas.
            </div>
        @else
            <div class="alert alert-success mb-0 py-2 px-3 small w-100">
                <i class="bx bx-check-circle me-1"></i>
                Tudo pronto para importar!
            </div>
        @endif
    </div>
</div>

{{-- 2. TABELA DE PREVIEW --}}
<div class="table-responsive text-nowrap mb-4 shadow-sm rounded">
    <table class="table table-sm table-hover table-bordered mb-0">
        <thead class="table-dark">
            <tr>
                <th style="width:50px" class="text-center">#</th>
                @foreach($headers as $headerLabel)
                    <th>{{ $headerLabel }}</th>
                @endforeach
                <th style="width:100px" class="text-center">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $index => $row)
                @php
                    $lineNumber  = $index + 2;
                    $lineErrors  = $importErrors[$lineNumber] ?? [];
                    
                    // Identifica se alguma coluna de relação (foreignId) falhou no mapeamento
                    $hasRelationError = false;
                    foreach($row as $key => $val) {
                        if(str_starts_with($key, 'it_id_') && empty($val) && !empty($row[str_replace('it_id_', '', $key) . '_nome_original'])) {
                            $hasRelationError = true;
                            break;
                        }
                    }

                    $hasError = count($lineErrors) > 0 || $hasRelationError;
                @endphp
                
                <tr class="{{ $hasError ? 'table-danger' : '' }}">
                    <td class="text-muted small text-center align-middle">{{ $lineNumber }}</td>

                    @foreach($headers as $fieldKey => $headerLabel)
                        @php
                            $displayValue = $row[$fieldKey] ?? '-';
                            $cellError = $lineErrors[$fieldKey] ?? null;

                            // Tratamento genérico para Foreign Keys
                            if (str_starts_with($fieldKey, 'it_id_')) {
                                $relPrefix = str_replace('it_id_', '', $fieldKey);
                                $originalValue = $row[$relPrefix . '_nome_original'] ?? null;
                                
                                if (!empty($originalValue)) {
                                    $displayValue = $originalValue;
                                    if (empty($row[$fieldKey])) {
                                        $cellError = "Não encontrado no sistema.";
                                    }
                                }
                            }

                            // Formatação visual para Booleanos
                            if (str_starts_with($fieldKey, 'bl_')) {
                                $displayValue = ($row[$fieldKey]) ? 
                                    '<span class="badge bg-label-success">Sim</span>' : 
                                    '<span class="badge bg-label-secondary">Não</span>';
                            }

                            if (is_array($cellError)) $cellError = $cellError[0];
                        @endphp
                        
                        <td class="align-middle {{ $cellError ? 'bg-light-danger' : '' }}">
                            <span class="d-block text-truncate" style="max-width: 200px;" title="{{ strip_tags($displayValue) }}">
                                {!! $displayValue !!}
                            </span>
                            @if($cellError)
                                <div class="text-danger fw-bold" style="font-size: 0.7rem;">
                                    <i class="bx bx-error-circle"></i> {{ $cellError }}
                                </div>
                            @endif
                        </td>
                    @endforeach

                    <td class="text-center align-middle">
                        @if($hasError)
                            <i class="bx bx-x-circle text-danger fs-4" title="Erro na linha"></i>
                        @else
                            <i class="bx bx-check-circle text-success fs-4" title="Válido"></i>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headers) + 2 }}" class="text-center py-5 text-muted">
                        Nenhum dado para pré-visualização.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- 3. AÇÕES --}}
<div class="d-flex justify-content-end gap-2">
    <a href="{{ $cancelUrl }}" class="btn btn-label-secondary">Cancelar</a>

    <form action="{{ $confirmUrl }}" method="POST">
        @csrf
        <input type="hidden" name="import_token" value="{{ $token }}" />
        <button type="submit" class="btn btn-primary" @disabled($validCount === 0)>
            <i class="bx bx-upload me-1"></i>
            Confirmar Importação ({{ $validCount }} linhas)
        </button>
    </form>
</div>