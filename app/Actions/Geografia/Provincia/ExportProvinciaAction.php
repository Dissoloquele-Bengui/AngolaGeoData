<?php

namespace App\Actions\Geografia\Provincia;

use App\Queries\Geografia\ProvinciaListQuery;
use App\Services\ExportService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportProvinciaAction
{
    public function __construct(
        private ExportService $exportService,
    ) {}

    /**
     * Exporta Províncias para vários formatos.
     */
    public function execute(string $format = 'xlsx', array $filters = []): BinaryFileResponse|StreamedResponse
    {
        $data = ProvinciaListQuery::make(
            filters:       $filters,
            sortBy:        'id',
            sortDirection: 'asc',
        )
        ->applyFilters()
        ->applySorting()
        ->getQuery()
        ->get();

        $columns = [
            'id' => 'ID',
            'it_codigo' => 'Código',
            'vc_nome' => 'Nome',
            'vc_capital' => 'Capital',
            'vc_linguas' => 'Línguas',
            'vc_etnias' => 'Etnias',
            'vc_extensao' => 'Extensão territorial',
            'vc_densidade_populacional' => 'Densidade populacional',
            'dt_data_fundacao' => 'Data de fundação',
            'it_numero_municipios' => 'Número de municípios',
            'created_at' => 'Criado em',
        ];

        $filename = 'provincia_export_' . now()->format('Y_m_d_His');

        return match ($format) {
            'csv'  => $this->exportService->toCsv($data, $columns, $filename),
            'pdf'  => $this->exportService->toPdf($data, $columns, $filename),
            default => $this->exportService->toXlsx($data, $columns, $filename),
        };
    }
}