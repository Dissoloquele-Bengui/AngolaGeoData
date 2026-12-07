<?php

namespace App\Services;

use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Serviço genérico para exportação de dados.
 * Focado em transformar Collections em arquivos distribuíveis.
 */
class ExportService
{
    public function __construct(
        private readonly PdfService $pdfService,
    ) {}

    /**
     * Exporta para XLSX com formatação básica.
     */
    public function toXlsx(Collection $data, array $columns, string $filename): BinaryFileResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // 1. Cabeçalho Dinâmico
        $colIndex = 1;
        foreach ($columns as $label) {
            $cell = $sheet->getCellByColumnAndRow($colIndex, 1);
            $cell->setValue($label);
            
            // Estilização do cabeçalho
            $style = $sheet->getStyleByColumnAndRow($colIndex, 1);
            $style->getFont()->setBold(true);
            $colIndex++;
        }

        // 2. Preenchimento de Dados
        $rowIndex = 2;
        foreach ($data as $record) {
            $colIndex = 1;
            foreach (array_keys($columns) as $field) {
                $value = $this->resolveValue($record, $field);
                $sheet->getCellByColumnAndRow($colIndex, $rowIndex)->setValue($value);
                $colIndex++;
            }
            $rowIndex++;
        }

        // 3. Auto-ajuste de colunas para melhor leitura
        for ($i = 1; $i < $colIndex; $i++) {
            $sheet->getColumnDimensionByColumn($i)->setAutoSize(true);
        }

        $path = tempnam(sys_get_temp_dir(), 'export_') . '.xlsx';
        $writer = new XlsxWriter($spreadsheet);
        $writer->save($path);

        return response()->download($path, $filename . '.xlsx')->deleteFileAfterSend(true);
    }

    /**
     * Exporta para CSV (otimizado para grandes volumes).
     */
    public function toCsv(Collection $data, array $columns, string $filename): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ];

        return response()->stream(function () use ($data, $columns) {
            $handle = fopen('php://output', 'w');
            
            // BOM para o Excel abrir corretamente com caracteres especiais (acentos)
            fputs($handle, "\xEF\xBB\xBF");

            fputcsv($handle, array_values($columns));

            foreach ($data as $record) {
                $row = [];
                foreach (array_keys($columns) as $field) {
                    $row[] = $this->resolveValue($record, $field);
                }
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Resolve o valor do campo, tratando objetos, arrays e tipos de dados.
     */
    private function resolveValue(mixed $record, string $field): mixed
    {
        // 1. Extração do valor bruto
        $value = is_array($record) ? ($record[$field] ?? null) : ($record->$field ?? null);

        // 2. Tratamento de Tipos de Dados para o Excel
        if (is_bool($value)) {
            return $value ? 'Sim' : 'Não';
        }

        if ($value instanceof \DateTime || $value instanceof \Illuminate\Support\Carbon) {
            return $value->format('d/m/Y H:i');
        }

        return $value;
    }

    /**
     * Exportação para PDF delegada ao PdfService.
     */
    public function toPdf(Collection $data, array $columns, string $filename, string $view = 'exports.generic'): BinaryFileResponse
    {
        return $this->pdfService->generate(
            $view,
            compact('data', 'columns', 'filename'),
            $filename
        );
    }
}