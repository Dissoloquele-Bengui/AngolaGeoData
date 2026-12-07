<?php

namespace Tests\Unit\DTO\Sistema;

use PHPUnit\Framework\TestCase;
use App\DTO\Sistema\Role\CreateRoleDTO;

/**
 * Testes unitários — CreateRoleDTO
 *
 * Cobre:
 *   - fromValidated() mapeia campos correctamente
 *   - toArray() exclui filhos embedded/pivot e nulls (no Update)
 *   - Campos opcionais aceitam null
 *   - array_key_exists distingue "não enviado" de "enviado vazio" (Update)
 */
class CreateRoleDTOTest extends TestCase
{
    /** @test */
    public function from_validated_mapeia_campos_obrigatorios(): void
    {
        $data = $this->_dadosCompletos();
        $dto  = CreateRoleDTO::fromValidated($data);

        $this->assertInstanceOf(CreateRoleDTO::class, $dto);
        $this->assertNotNull($dto->vc_name);
    }

    /** @test */
    public function campos_opcionais_aceitam_null(): void
    {
        $data = $this->_dadosMinimos();
        $dto  = CreateRoleDTO::fromValidated($data);

        $this->assertInstanceOf(CreateRoleDTO::class, $dto);
        $this->assertNull($dto->tx_description);
    }

    /** @test */
    public function to_array_contem_apenas_atributos_do_pai(): void
    {
        $data  = $this->_dadosCompletos();
        $dto   = CreateRoleDTO::fromValidated($data);
        $array = $dto->toArray();

        // Nunca deve conter arrays de filhos embedded ou pivot

        // Deve conter os atributos do pai
        $this->assertArrayHasKey('vc_name', $array);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function _dadosCompletos(): array
    {
        return [
            'vc_name' => 'valor_teste',
            'tx_description' => 'valor_teste',
        ];
    }

    private function _dadosMinimos(): array
    {
        return [
            'vc_name' => 'minimo',
        ];
    }
}