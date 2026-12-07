<?php

namespace App\Actions\Sistema\User;

use App\Services\FileUploadService;
use Illuminate\Support\Facades\DB;

/**
 * Elimina um ficheiro de media da entidade User.
 */
class DeleteMediaUserAction
{
    public function __construct(
        private FileUploadService $uploadService,
    ) {}

    /**
     * @param  int  $mediaId  ID do registo em users_media
     * @throws \RuntimeException Se o media não existir
     */
    public function execute(int $mediaId): void
    {
        $media = DB::table('users_media')->find($mediaId);

        if (!$media) {
            throw new \RuntimeException("Media #{$mediaId} não encontrado em users_media");
        }

        // 1. Eliminar o ficheiro físico através do service
        $this->uploadService->delete($media->vc_path);

        // 2. Eliminar o registo na base de dados
        DB::table('users_media')->delete($mediaId);

        // 3. Reordenar os restantes para evitar gaps na coleção
        $remaining = DB::table('users_media')
            ->where('it_id_user', $media->it_id_user)
            ->where('vc_collection', $media->vc_collection)
            ->orderBy('it_order')
            ->pluck('id');

        foreach ($remaining as $position => $id) {
            DB::table('users_media')
                ->where('id', $id)
                ->update(['it_order' => $position + 1]);
        }
    }
}