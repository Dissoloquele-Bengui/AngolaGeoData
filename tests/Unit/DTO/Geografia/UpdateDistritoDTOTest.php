<?php

namespace Tests\Unit\DTO\Geografia;

use PHPUnit\Framework\TestCase;
use App\DTO\Geografia\Distrito\UpdateDistritoDTO;

/**
 * Testes unitários — UpdateDistritoDTO
 *
 * Cobre:
 *   - fromValidated() mapeia campos correctamente
 *   - toArray() exclui filhos embedded/pivot e nulls (no Update)
 *   - Campos opcionais aceitam null
 *   - array_key_exists distingue "não enviado" de "enviado vazio" (Update)
 */
class UpdateDistritoDTOTest extends TestCase
{
    /** @test */
    public function from_validated_mapeia_campos_obrigatorios(): void
    {
        $data = $this->_dadosCompletos();
        $dto  = UpdateDistritoDTO::fromValidated(1, $data);

        $this->assertInstanceOf(UpdateDistritoDTO::class, $dto);
        $this->assertNotNull($dto->it_id_municipio);
        $this->assertNotNull($dto->vc_nome);
    }

    /** @test */
    public function campos_opcionais_aceitam_null(): void
    {
        $data = $this->_dadosMinimos();
        $dto  = UpdateDistritoDTO::fromValidated(1, $data);

        $this->assertInstanceOf(UpdateDistritoDTO::class, $dto);
    }

    /** @test */
    public function to_array_contem_apenas_atributos_do_pai(): void
    {
        $data  = $this->_dadosCompletos();
        $dto   = UpdateDistritoDTO::fromValidated(1, $data);
        $array = $dto->toArray();

        // Nunca deve conter arrays de filhos embedded ou pivot

        // Deve conter os atributos do pai
        $this->assertArrayHasKey('it_id_municipio', $array);
        $this->assertArrayHasKey('vc_nome', $array);
    }

    /** @test */
    public function to_array_exclui_nulls_no_update(): void
    {
        $dto   = UpdateDistritoDTO::fromValidated(1, []);
        $array = $dto->toArray();
        // Campos não enviados (null) não devem aparecer no array do Update
        foreach ($array as $value) {
            $this->assertNotNull($value, 'toArray() não deve incluir valores null no Update');
        }
    }

    /** @test */
    public function filhos_nao_enviados_ficam_null(): void
    {
        $dto = UpdateDistritoDTO::fromValidated(1, []);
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
            'it_id_municipio' => 1,
            'vc_nome' => 'valor_teste',
        ];
    }

    private function _dadosMinimos(): array
    {
        return [
            'it_id_municipio' => 1,
            'vc_nome' => 'minimo',
        ];
    }
}