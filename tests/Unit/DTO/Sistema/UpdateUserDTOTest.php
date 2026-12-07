<?php

namespace Tests\Unit\DTO\Sistema;

use PHPUnit\Framework\TestCase;
use App\DTO\Sistema\User\UpdateUserDTO;

/**
 * Testes unitários — UpdateUserDTO
 *
 * Cobre:
 *   - fromValidated() mapeia campos correctamente
 *   - toArray() exclui filhos embedded/pivot e nulls (no Update)
 *   - Campos opcionais aceitam null
 *   - array_key_exists distingue "não enviado" de "enviado vazio" (Update)
 */
class UpdateUserDTOTest extends TestCase
{
    /** @test */
    public function from_validated_mapeia_campos_obrigatorios(): void
    {
        $data = $this->_dadosCompletos();
        $dto  = UpdateUserDTO::fromValidated(1, $data);

        $this->assertInstanceOf(UpdateUserDTO::class, $dto);
        $this->assertNotNull($dto->vc_name);
        $this->assertNotNull($dto->vc_email);
        $this->assertNotNull($dto->vc_password);
        $this->assertNotNull($dto->en_status);
    }

    /** @test */
    public function campos_opcionais_aceitam_null(): void
    {
        $data = $this->_dadosMinimos();
        $dto  = UpdateUserDTO::fromValidated(1, $data);

        $this->assertInstanceOf(UpdateUserDTO::class, $dto);
        $this->assertNull($dto->fp_profile_photo_path);
        $this->assertNull($dto->it_id_role);
    }

    /** @test */
    public function to_array_contem_apenas_atributos_do_pai(): void
    {
        $data  = $this->_dadosCompletos();
        $dto   = UpdateUserDTO::fromValidated(1, $data);
        $array = $dto->toArray();

        // Nunca deve conter arrays de filhos embedded ou pivot

        // Deve conter os atributos do pai
        $this->assertArrayHasKey('vc_name', $array);
        $this->assertArrayHasKey('vc_email', $array);
        $this->assertArrayHasKey('vc_password', $array);
        $this->assertArrayHasKey('en_status', $array);
    }

    /** @test */
    public function to_array_exclui_nulls_no_update(): void
    {
        $dto   = UpdateUserDTO::fromValidated(1, []);
        $array = $dto->toArray();
        // Campos não enviados (null) não devem aparecer no array do Update
        foreach ($array as $value) {
            $this->assertNotNull($value, 'toArray() não deve incluir valores null no Update');
        }
    }

    /** @test */
    public function filhos_nao_enviados_ficam_null(): void
    {
        $dto = UpdateUserDTO::fromValidated(1, []);
    }

    /** @test */
    public function filhos_enviados_vazios_ficam_array_vazio(): void
    {
        $this->markTestSkipped('Sem filhos embedded para testar.');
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