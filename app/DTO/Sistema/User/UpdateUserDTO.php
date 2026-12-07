<?php

namespace App\DTO\Sistema\User;

readonly class UpdateUserDTO
{
    public function __construct(
        public int $id,

        // ── Atributos do pai ─────────────────────────────────────────
        public ?string $vc_name,
        public ?string $vc_email,
        public ?string $vc_password,
        public ?string $fp_profile_photo_path,
        public ?string $en_status,
        public ?int $it_id_role,
    ) {}

    /**
     * Cria o DTO a partir do ID da rota e do array validado pelo FormRequest.
     * Usa array_key_exists para distinguir "não enviado" (null) de "enviado vazio" ([]).
     */
    public static function fromValidated(int $id, array $data): self
    {
        return new self(
            id: $id,
            vc_name: $data['vc_name'] ?? null,
            vc_email: $data['vc_email'] ?? null,
            vc_password: $data['vc_password'] ?? null,
            fp_profile_photo_path: $data['fp_profile_photo_path'] ?? null,
            en_status: $data['en_status'] ?? null,
            it_id_role: $data['it_id_role'] ?? null,
        );
    }

    /**
     * Converte o DTO para array excluindo nulls e arrays de filhos.
     * Só actualiza os campos do pai efectivamente enviados.
     */
    public function toArray(): array
    {
        return array_filter([
            'vc_name' => $this->vc_name,
            'vc_email' => $this->vc_email,
            'vc_password' => $this->vc_password,
            'fp_profile_photo_path' => $this->fp_profile_photo_path,
            'en_status' => $this->en_status,
            'it_id_role' => $this->it_id_role,
        ], fn($value) => $value !== null);
    }
}