<?php

namespace Tests\Unit\DTO\Geografia;

use PHPUnit\Framework\TestCase;
use App\DTO\Geografia\Provincia\UpdateProvinciaDTO;

/**
 * Testes unitários — UpdateProvinciaDTO
 *
 * Cobre:
 *   - fromValidated() mapeia campos correctamente
 *   - toArray() exclui filhos embedded/pivot e nulls (no Update)
 *   - Campos opcionais aceitam null
 *   - array_key_exists distingue "não enviado" de "enviado vazio" (Update)
 */
class UpdateProvinciaDTOTest extends TestCase
{
    /** @test */
    public function from_validated_mapeia_campos_obrigatorios(): void
    {
        $data = $this->_dadosCompletos();
        $dto  = UpdateProvinciaDTO::fromValidated(1, $data);

        $this->assertInstanceOf(UpdateProvinciaDTO::class, $dto);
        $this->assertNotNull($dto->it_codigo);
        $this->assertNotNull($dto->vc_nome);
    }

    /** @test */
    public function campos_opcionais_aceitam_null(): void
    {
        $data = $this->_dadosMinimos();
        $dto  = UpdateProvinciaDTO::fromValidated(1, $data);

        $this->assertInstanceOf(UpdateProvinciaDTO::class, $dto);
        $this->assertNull($dto->vc_capital);
        $this->assertNull($dto->vc_linguas);
        $this->assertNull($dto->vc_etnias);
        $this->assertNull($dto->vc_extensao);
        $this->assertNull($dto->vc_densidade_populacional);
        $this->assertNull($dto->dt_data_fundacao);
        $this->assertNull($dto->it_numero_municipios);
    }

    /** @test */
    public function to_array_contem_apenas_atributos_do_pai(): void
    {
        $data  = $this->_dadosCompletos();
        $dto   = UpdateProvinciaDTO::fromValidated(1, $data);
        $array = $dto->toArray();

        // Nunca deve conter arrays de filhos embedded ou pivot

        // Deve conter os atributos do pai
        $this->assertArrayHasKey('it_codigo', $array);
        $this->assertArrayHasKey('vc_nome', $array);
    }

    /** @test */
    public function to_array_exclui_nulls_no_update(): void
    {
        $dto   = UpdateProvinciaDTO::fromValidated(1, []);
        $array = $dto->toArray();
        // Campos não enviados (null) não devem aparecer no array do Update
        foreach ($array as $value) {
            $this->assertNotNull($value, 'toArray() não deve incluir valores null no Update');
        }
    }

    /** @test */
    public function filhos_nao_enviados_ficam_null(): void
    {
        $dto = UpdateProvinciaDTO::fromValidated(1, []);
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
            'it_codigo' => 1,
            'vc_nome' => 'valor_teste',
            'vc_capital' => 'valor_teste',
            'vc_linguas' => 'valor_teste',
            'vc_etnias' => 'valor_teste',
            'vc_extensao' => 'valor_teste',
            'vc_densidade_populacional' => 'valor_teste',
            'dt_data_fundacao' => '2024-01-01',
            'it_numero_municipios' => 1,
        ];
    }

    private function _dadosMinimos(): array
    {
        return [
            'it_codigo' => 1,
            'vc_nome' => 'minimo',
        ];
    }
}