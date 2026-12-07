<?php

namespace App\Actions\Geografia\Municipio;

use App\Queries\Geografia\MunicipioListQuery;
use App\Services\ExportService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportMunicipioAction
{
    public function __construct(
        private ExportService $exportService,
    ) {}

    /**
     * Exporta Municípios para vários formatos.
     */
    public function execute(string $format = 'xlsx', array $filters = []): BinaryFileResponse|StreamedResponse
    {
        $data = MunicipioListQuery::make(
            filters:       $filters,
            sortBy:        'id',
            sortDirection: 'asc',
        )
        ->applyFilters()
        ->applyJoins() // Adicionado para garantir que aliases de relações existam
        ->applySorting()
        ->getQuery()
        ->get();

        $columns = [
            'id' => 'ID',
            'provincia_vc_nome' => 'Província',
            'vc_nome' => 'Nome',
            'vc_administrador' => 'Administrador',
            'dt_data_fundacao' => 'Data de fundação',
            'it_numero_comunas' => 'Número de comunas',
            'it_numero_distritos' => 'Número de distritos',
            'created_at' => 'Criado em',
        ];

        $filename = 'municipio_export_' . now()->format('Y_m_d_His');

        return match ($format) {
            'csv'  => $this->exportService->toCsv($data, $columns, $filename),
            'pdf'  => $this->exportService->toPdf($data, $columns, $filename),
            default => $this->exportService->toXlsx($data, $columns, $filename),
        };
    }
}