<?php

namespace App\Actions\Sistema\User;

use App\DTO\Sistema\User\CreateUserDTO;
use App\Models\User;
use App\Contracts\Sistema\UserRepositoryInterface;
use App\Actions\Sistema\User\UploadMediaUserAction;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class CreateUserAction
{
    public function __construct(
        private UserRepositoryInterface $repository,
        private UploadMediaUserAction $uploadMediaAction,
    ) {}

    /**
     * Executa a criação de Utilizador.
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Campos de auditoria (it_id_updated_by)
     *    Upload de ficheiros directos novos/substituídos (fp_* attributes)
     *    Actualizar campos da entidade

     *    Upload de media — novos ficheiros (galeria polimórfica)
     */
    public function execute(CreateUserDTO $dto): User
    {


        return DB::transaction(function () use ($dto) {





            // ── Auditoria — utilizador autenticado ───────────────────────

            

            // ── Upload de ficheiros directos (fp_* attributes) ───────────
            //    Cada campo fp_* é tratado individualmente e o path guardado no DTO.
            if (isset($dto->fp_profile_photo_path) && $dto->fp_profile_photo_path instanceof UploadedFile) {
                $dto->fp_profile_photo_path = Storage::disk('public')->putFile(
                    'user/profile_photo_path',
                    $dto->fp_profile_photo_path
                );
            }


            // ── Criar o pai ───────────────────────────────────────────────
            $model = $this->repository->create($dto);






            // ── Upload de media (galeria polimórfica) ─────────────────────
            if (! empty($dto->media_files)) {
                $this->uploadMediaAction->execute($model, $dto->media_files);
            }


            return $model->fresh();
        });
    }

}