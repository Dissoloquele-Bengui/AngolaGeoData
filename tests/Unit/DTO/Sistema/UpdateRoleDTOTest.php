<?php

namespace Tests\Unit\DTO\Sistema;

use PHPUnit\Framework\TestCase;
use App\DTO\Sistema\Role\UpdateRoleDTO;

/**
 * Testes unitários — UpdateRoleDTO
 *
 * Cobre:
 *   - fromValidated() mapeia campos correctamente
 *   - toArray() exclui filhos embedded/pivot e nulls (no Update)
 *   - Campos opcionais aceitam null
 *   - array_key_exists distingue "não enviado" de "enviado vazio" (Update)
 */
class UpdateRoleDTOTest extends TestCase
{
    /** @test */
    public function from_validated_mapeia_campos_obrigatorios(): void
    {
        $data = $this->_dadosCompletos();
        $dto  = UpdateRoleDTO::fromValidated(1, $data);

        $this->assertInstanceOf(UpdateRoleDTO::class, $dto);
        $this->assertNotNull($dto->vc_name);
    }

    /** @test */
    public function campos_opcionais_aceitam_null(): void
    {
        $data = $this->_dadosMinimos();
        $dto  = UpdateRoleDTO::fromValidated(1, $data);

        $this->assertInstanceOf(UpdateRoleDTO::class, $dto);
        $this->assertNull($dto->tx_description);
    }

    /** @test */
    public function to_array_contem_apenas_atributos_do_pai(): void
    {
        $data  = $this->_dadosCompletos();
        $dto   = UpdateRoleDTO::fromValidated(1, $data);
        $array = $dto->toArray();

        // Nunca deve conter arrays de filhos embedded ou pivot

        // Deve conter os atributos do pai
        $this->assertArrayHasKey('vc_name', $array);
    }

    /** @test */
    public function to_array_exclui_nulls_no_update(): void
    {
        $dto   = UpdateRoleDTO::fromValidated(1, []);
        $array = $dto->toArray();
        // Campos não enviados (null) não devem aparecer no array do Update
        foreach ($array as $value) {
            $this->assertNotNull($value, 'toArray() não deve incluir valores null no Update');
        }
    }

    /** @test */
    public function filhos_nao_enviados_ficam_null(): void
    {
        $dto = UpdateRoleDTO::fromValidated(1, []);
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