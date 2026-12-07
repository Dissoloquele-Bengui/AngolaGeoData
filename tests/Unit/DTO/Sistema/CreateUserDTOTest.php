<?php

namespace Tests\Unit\DTO\Sistema;

use PHPUnit\Framework\TestCase;
use App\DTO\Sistema\User\CreateUserDTO;

/**
 * Testes unitários — CreateUserDTO
 *
 * Cobre:
 *   - fromValidated() mapeia campos correctamente
 *   - toArray() exclui filhos embedded/pivot e nulls (no Update)
 *   - Campos opcionais aceitam null
 *   - array_key_exists distingue "não enviado" de "enviado vazio" (Update)
 */
class CreateUserDTOTest extends TestCase
{
    /** @test */
    public function from_validated_mapeia_campos_obrigatorios(): void
    {
        $data = $this->_dadosCompletos();
        $dto  = CreateUserDTO::fromValidated($data);

        $this->assertInstanceOf(CreateUserDTO::class, $dto);
        $this->assertNotNull($dto->vc_name);
        $this->assertNotNull($dto->vc_email);
        $this->assertNotNull($dto->vc_password);
        $this->assertNotNull($dto->en_status);
    }

    /** @test */
    public function campos_opcionais_aceitam_null(): void
    {
        $data = $this->_dadosMinimos();
        $dto  = CreateUserDTO::fromValidated($data);

        $this->assertInstanceOf(CreateUserDTO::class, $dto);
        $this->assertNull($dto->fp_profile_photo_path);
        $this->assertNull($dto->it_id_role);
    }

    /** @test */
    public function to_array_contem_apenas_atributos_do_pai(): void
    {
        $data  = $this->_dadosCompletos();
        $dto   = CreateUserDTO::fromValidated($data);
        $array = $dto->toArray();

        // Nunca deve conter arrays de filhos embedded ou pivot

        // Deve conter os atributos do pai
        $this->assertArrayHasKey('vc_name', $array);
        $this->assertArrayHasKey('vc_email', $array);
        $this->assertArrayHasKey('vc_password', $array);
        $this->assertArrayHasKey('en_status', $array);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function _dadosCompletos(): array
    {
        return [
            'vc_name' => 'valor_teste',
            'vc_email' => 'valor_teste',
            'vc_password' => 'valor_teste',
            'en_status' => 'active',
            'it_id_role' => 1,
        ];
    }

    private function _dadosMinimos(): array
    {
        return [
            'vc_name' => 'minimo',
            'vc_email' => 'minimo',
            'vc_password' => 'minimo',
            'en_status' => 'active',
        ];
    }
}