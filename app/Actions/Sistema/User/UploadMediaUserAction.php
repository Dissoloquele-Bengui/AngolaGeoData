<?php

namespace App\Actions\Sistema\User;

use App\Services\FileUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/**
 * Faz upload de um ficheiro de media e associa à entidade User.
 */
class UploadMediaUserAction
{
    public function __construct(
        private FileUploadService $uploadService,
    ) {}

    public function execute(int $entityId, UploadedFile $file, string $type = 'image', string $collection = 'default'): array
    {
        // 1. Upload físico do ficheiro usando o service
        $path = $this->uploadService->upload($file, 'users/media');

        // 2. Cálculo da ordem (dentro da mesma entidade e coleção)
        $maxOrder = DB::table('users_media')
            ->where('it_id_user', $entityId)
            ->where('vc_collection', $collection)
            ->max('it_order') ?? 0;

        // 3. Persistência na base de dados
        $id = DB::table('users_media')->insertGetId([
            'it_id_user' => $entityId,
            'vc_collection'    => $collection,
            'vc_file_name'     => $file->getClientOriginalName(),
            'vc_path'          => $path,
            'vc_disk'          => 'public',
            'vc_mime_type'     => $file->getMimeType(),
            'en_type'          => $this->mapMimeToType($file->getMimeType(), $type),
            'it_file_size'     => $file->getSize(),
            'it_order'         => $maxOrder + 1,
            'it_id_uploaded_by' => Auth::id(), 
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return (array) DB::table('users_media')->find($id);
    }

    /**
     * Auxiliar para garantir que o en_type bate com as opções do enum
     */
    private function mapMimeToType(string $mime, string $default): string
    {
        if (str_contains($mime, 'image')) return 'image';
        if (str_contains($mime, 'video')) return 'video';
        if (str_contains($mime, 'audio')) return 'audio';
        if (str_contains($mime, 'pdf') || str_contains($mime, 'msword')) return 'document';
        
        return in_array($default, ['image', 'document', 'video', 'audio', 'other']) ? $default : 'other';
    }
}