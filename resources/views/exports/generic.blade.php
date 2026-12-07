<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ $title ?? 'Exportação' }}</title>
    <style>
        /* ── Reset base ───────────────────────────────────────────── */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            color: #2d2d2d;
            background: #ffffff;
        }

        /* ── Cabeçalho do documento ───────────────────────────────── */
        .doc-header {
            border-bottom: 2px solid #696cff;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .doc-title {
            font-size: 16px;
            font-weight: bold;
            color: #696cff;
            margin-bottom: 2px;
        }

        .doc-meta {
            font-size: 8px;
            color: #888;
        }

        /* ── Filtros aplicados ────────────────────────────────────── */
        .filters-section {
            background: #f5f5f9;
            border-left: 3px solid #696cff;
            padding: 6px 10px;
            margin-bottom: 12px;
            font-size: 8.5px;
            color: #555;
        }

        .filters-section strong {
            color: #333;
        }

        .filter-item {
            display: inline-block;
            margin-right: 12px;
        }

        /* ── Tabela de dados ──────────────────────────────────────── */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .data-table thead tr {
            background-color: #696cff;
            color: #ffffff;
        }

        .data-table thead th {
            padding: 7px 8px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
            white-space: nowrap;
            border: 1px solid #5a5dd6;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f5f5f9;
        }

        .data-table tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }

        .data-table tbody td {
            padding: 6px 8px;
            font-size: 9px;
            border: 1px solid #e0e0e0;
            vertical-align: top;
            word-break: break-word;
        }

        /* ── Estado vazio ─────────────────────────────────────────── */
        .empty-state {
            text-align: center;
            padding: 30px;
            color: #aaa;
            font-size: 10px;
            border: 1px dashed #ddd;
        }

        /* ── Resumo de totais ─────────────────────────────────────── */
        .doc-summary {
            font-size: 8.5px;
            color: #666;
            margin-bottom: 10px;
        }

        /* ── Rodapé do documento ──────────────────────────────────── */
        .doc-footer {
            border-top: 1px solid #e0e0e0;
            padding-top: 6px;
            margin-top: 10px;
            font-size: 7.5px;
            color: #aaa;
            text-align: right;
        }
    </style>
</head>
<body>

    {{-- ── Cabeçalho ──────────────────────────────────────────────────── --}}
    <div class="doc-header">
        <div class="doc-title">{{ $title ?? 'Exportação' }}</div>
        <div class="doc-meta">
            Gerado em {{ now()->format('d/m/Y \à\s H:i') }}
            &nbsp;·&nbsp;
            {{ is_array($data) ? count($data) : $data->count() }} registo(s)
        </div>
    </div>

    {{-- ── Filtros aplicados (só mostra se existirem) ─────────────────── --}}
    @if (!empty($filters))
        <div class="filters-section">
            <strong>Filtros aplicados:</strong>&nbsp;
            @foreach ($filters as $campo => $valor)
                <span class="filter-item">
                    {{ $campo }}:
                    <strong>
                        {{ is_array($valor) ? implode(', ', $valor) : $valor }}
                    </strong>
                </span>
            @endforeach
        </div>
    @endif

    {{-- ── Tabela de dados ─────────────────────────────────────────────── --}}
    @php
        $rows = is_array($data) ? collect($data) : $data;
    @endphp

    @if ($rows->isEmpty())
        <div class="empty-state">
            Nenhum registo encontrado para os filtros seleccionados.
        </div>
    @else
        <div class="doc-summary">
            Total de registos exportados: <strong>{{ $rows->count() }}</strong>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 24px; text-align: center;">#</th>
                    @foreach ($columns as $label)
                        <th>{{ $label }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $i => $record)
                    <tr>
                        <td style="text-align: center; color: #aaa;">{{ $i + 1 }}</td>
                        @foreach (array_keys($columns) as $field)
                            <td>
                                @php
                                    $val = is_array($record)
                                        ? ($record[$field] ?? '—')
                                        : ($record->$field ?? '—');

                                    // Formatar booleanos
                                    if (is_bool($val)) {
                                        $val = $val ? 'Sim' : 'Não';
                                    }

                                    // Formatar arrays/objectos
                                    if (is_array($val) || is_object($val)) {
                                        $val = json_encode($val, JSON_UNESCAPED_UNICODE);
                                    }
                                @endphp
                                {{ $val }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- ── Rodapé ──────────────────────────────────────────────────────── --}}
    <div class="doc-footer">
        Documento gerado automaticamente · {{ config('app.name', 'Express Code') }} · {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>