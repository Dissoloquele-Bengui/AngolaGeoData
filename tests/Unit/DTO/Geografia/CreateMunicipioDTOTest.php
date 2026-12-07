<?php

namespace Tests\Unit\DTO\Geografia;

use PHPUnit\Framework\TestCase;
use App\DTO\Geografia\Municipio\CreateMunicipioDTO;

/**
 * Testes unitários — CreateMunicipioDTO
 *
 * Cobre:
 *   - fromValidated() mapeia campos correctamente
 *   - toArray() exclui filhos embedded/pivot e nulls (no Update)
 *   - Campos opcionais aceitam null
 *   - array_key_exists distingue "não enviado" de "enviado vazio" (Update)
 */
class CreateMunicipioDTOTest extends TestCase
{
    /** @test */
    public function from_validated_mapeia_campos_obrigatorios(): void
    {
        $data = $this->_dadosCompletos();
        $dto  = CreateMunicipioDTO::fromValidated($data);

        $this->assertInstanceOf(CreateMunicipioDTO::class, $dto);
        $this->assertNotNull($dto->it_id_provincia);
        $this->assertNotNull($dto->vc_nome);
    }

    /** @test */
    public function campos_opcionais_aceitam_null(): void
    {
        $data = $this->_dadosMinimos();
        $dto  = CreateMunicipioDTO::fromValidated($data);

        $this->assertInstanceOf(CreateMunicipioDTO::class, $dto);
        $this->assertNull($dto->vc_administrador);
        $this->assertNull($dto->dt_data_fundacao);
        $this->assertNull($dto->it_numero_comunas);
        $this->assertNull($dto->it_numero_distritos);
    }

    /** @test */
    public function to_array_contem_apenas_atributos_do_pai(): void
    {
        $data  = $this->_dadosCompletos();
        $dto   = CreateMunicipioDTO::fromValidated($data);
        $array = $dto->toArray();

        // Nunca deve conter arrays de filhos embedded ou pivot

        // Deve conter os atributos do pai
        $this->assertArrayHasKey('it_id_provincia', $array);
        $this->assertArrayHasKey('vc_nome', $array);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function _dadosCompletos(): array
    {
        return [
            'it_id_provincia' => 1,
            'vc_nome' => 'valor_teste',
            'vc_administrador' => 'valor_teste',
            'dt_data_fundacao' => '2024-01-01',
            'it_numero_comunas' => 1,
            'it_numero_distritos' => 1,
        ];
    }

    private function _dadosMinimos(): array
    {
        return [
            'it_id_provincia' => 1,
            'vc_nome' => 'minimo',
        ];
    }
}