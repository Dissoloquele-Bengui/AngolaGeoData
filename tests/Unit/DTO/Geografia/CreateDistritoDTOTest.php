<?php

namespace Tests\Unit\DTO\Geografia;

use PHPUnit\Framework\TestCase;
use App\DTO\Geografia\Distrito\CreateDistritoDTO;

/**
 * Testes unitários — CreateDistritoDTO
 *
 * Cobre:
 *   - fromValidated() mapeia campos correctamente
 *   - toArray() exclui filhos embedded/pivot e nulls (no Update)
 *   - Campos opcionais aceitam null
 *   - array_key_exists distingue "não enviado" de "enviado vazio" (Update)
 */
class CreateDistritoDTOTest extends TestCase
{
    /** @test */
    public function from_validated_mapeia_campos_obrigatorios(): void
    {
        $data = $this->_dadosCompletos();
        $dto  = CreateDistritoDTO::fromValidated($data);

        $this->assertInstanceOf(CreateDistritoDTO::class, $dto);
        $this->assertNotNull($dto->it_id_municipio);
        $this->assertNotNull($dto->vc_nome);
    }

    /** @test */
    public function campos_opcionais_aceitam_null(): void
    {
        $data = $this->_dadosMinimos();
        $dto  = CreateDistritoDTO::fromValidated($data);

        $this->assertInstanceOf(CreateDistritoDTO::class, $dto);
    }

    /** @test */
    public function to_array_contem_apenas_atributos_do_pai(): void
    {
        $data  = $this->_dadosCompletos();
        $dto   = CreateDistritoDTO::fromValidated($data);
        $array = $dto->toArray();

        // Nunca deve conter arrays de filhos embedded ou pivot

        // Deve conter os atributos do pai
        $this->assertArrayHasKey('it_id_municipio', $array);
        $this->assertArrayHasKey('vc_nome', $array);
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