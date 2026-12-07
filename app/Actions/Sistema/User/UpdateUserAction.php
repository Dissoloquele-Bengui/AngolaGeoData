<?php

namespace App\Actions\Sistema\User;

use App\DTO\Sistema\User\UpdateUserDTO;
use App\Models\User;
use App\Contracts\Sistema\UserRepositoryInterface;
use App\Actions\Sistema\User\UploadMediaUserAction;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class UpdateUserAction
{
    public function __construct(
        private UserRepositoryInterface $repository,
        private UploadMediaUserAction $uploadMediaAction,
    ) {}

    /**
     * Executa a actualização de Utilizador.
     *
     * Regras de payload:
     *   null = campo/array não enviado → não toca
     *   []   = array enviado vazio     → elimina todos os filhos / desassocia todos
     *
     * Pipeline (por ordem):
     *     [Transacção DB]
     *    Campos de auditoria (it_id_updated_by)
     *    Upload de ficheiros directos novos/substituídos (fp_* attributes)
     *    Actualizar campos da entidade

     *    Upload de media — novos ficheiros (galeria polimórfica)
     */
    public function execute(UpdateUserDTO $dto): User
    {


        return DB::transaction(function () use ($dto) {

            // ── Auditoria — utilizador autenticado ───────────────────────
            

            // ── Upload de ficheiros directos (fp_* attributes) ───────────
            //    Se o campo receber um novo ficheiro, o antigo é eliminado do disco.
            //    Se receber null, o campo existente é mantido (não tocado).
            if (isset($dto->fp_profile_photo_path) && $dto->fp_profile_photo_path instanceof UploadedFile) {
                // Apagar ficheiro anterior se existir
                $existing = $this->repository->findOrFail($dto->id);
                if (! empty($existing->fp_profile_photo_path)) {
                    Storage::disk('public')->delete($existing->fp_profile_photo_path);
                }
                $dto->fp_profile_photo_path = Storage::disk('public')->putFile(
                    'user/profile_photo_path',
                    $dto->fp_profile_photo_path
                );
            }


// ── Actualizar o pai ─────────────────────────────────────────
            $model = $this->repository->update($dto);






            // ── Upload de media — novos ficheiros (galeria polimórfica) ───
            if (! empty($dto->media_files)) {
                $this->uploadMediaAction->execute($model, $dto->media_files);
            }


            return $model->fresh();
        });
    }

}