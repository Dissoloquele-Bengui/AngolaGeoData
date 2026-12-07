<?php

namespace App\Actions\Sistema\User;

use App\Queries\Sistema\UserListQuery;
use App\Services\ExportService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportUserAction
{
    public function __construct(
        private ExportService $exportService,
    ) {}

    /**
     * Exporta Utilizadores para vários formatos.
     */
    public function execute(string $format = 'xlsx', array $filters = []): BinaryFileResponse|StreamedResponse
    {
        $data = UserListQuery::make(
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
            'vc_name' => 'Nome',
            'vc_email' => 'Email',
            'fp_profile_photo_path' => 'Fotografia',
            'en_status' => 'Estado',
            'role_vc_nome' => 'Papel',
            'created_at' => 'Criado em',
        ];

        $filename = 'user_export_' . now()->format('Y_m_d_His');

        return match ($format) {
            'csv'  => $this->exportService->toCsv($data, $columns, $filename),
            'pdf'  => $this->exportService->toPdf($data, $columns, $filename),
            default => $this->exportService->toXlsx($data, $columns, $filename),
        };
    }
}