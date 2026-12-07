<?php

namespace App\DTO\Sistema\User;

readonly class CreateUserDTO
{
    public function __construct(
        // ── Atributos do pai ─────────────────────────────────────────
        public string $vc_name,
        public string $vc_email,
        public string $vc_password,
        public ?string $fp_profile_photo_path,
        public string $en_status,
        public ?int $it_id_role,
    ) {}

    /**
     * Cria o DTO a partir do array validado pelo FormRequest.
     */
    public static function fromValidated(array $data): self
    {
        return new self(
            vc_name: $data['vc_name'],
            vc_email: $data['vc_email'],
            vc_password: $data['vc_password'],
            fp_profile_photo_path: $data['fp_profile_photo_path'] ?? null,
            en_status: $data['en_status'],
            it_id_role: $data['it_id_role'] ?? null,
        );
    }

    /**
     * Converte o DTO para array — usado pelo Repository no create().
     * Exclui filhos embedded, pivot_rico e arrays de IDs (tratados pelas Actions/sync).
     */
    public function toArray(): array
    {
        return [
        'vc_name' => $this->vc_name,
        'vc_email' => $this->vc_email,
        'vc_password' => $this->vc_password,
        'fp_profile_photo_path' => $this->fp_profile_photo_path,
        'en_status' => $this->en_status,
        'it_id_role' => $this->it_id_role,
        ];
    }
}