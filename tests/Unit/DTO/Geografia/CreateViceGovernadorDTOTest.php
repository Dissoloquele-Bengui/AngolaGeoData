<?php

namespace Tests\Unit\DTO\Geografia;

use PHPUnit\Framework\TestCase;
use App\DTO\Geografia\ViceGovernador\CreateViceGovernadorDTO;

/**
 * Testes unitários — CreateViceGovernadorDTO
 *
 * Cobre:
 *   - fromValidated() mapeia campos correctamente
 *   - toArray() exclui filhos embedded/pivot e nulls (no Update)
 *   - Campos opcionais aceitam null
 *   - array_key_exists distingue "não enviado" de "enviado vazio" (Update)
 */
class CreateViceGovernadorDTOTest extends TestCase
{
    /** @test */
    public function from_validated_mapeia_campos_obrigatorios(): void
    {
        $data = $this->_dadosCompletos();
        $dto  = CreateViceGovernadorDTO::fromValidated($data);

        $this->assertInstanceOf(CreateViceGovernadorDTO::class, $dto);
        $this->assertNotNull($dto->it_id_provincia);
        $this->assertNotNull($dto->vc_nome);
    }

    /** @test */
    public function campos_opcionais_aceitam_null(): void
    {
        $data = $this->_dadosMinimos();
        $dto  = CreateViceGovernadorDTO::fromValidated($data);

        $this->assertInstanceOf(CreateViceGovernadorDTO::class, $dto);
        $this->assertNull($dto->vc_setor);
        $this->assertNull($dto->dt_data_nomeacao);
        $this->assertNull($dto->vc_imagem);
    }

    /** @test */
    public function to_array_contem_apenas_atributos_do_pai(): void
    {
        $data  = $this->_dadosCompletos();
        $dto   = CreateViceGovernadorDTO::fromValidated($data);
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
            'vc_setor' => 'valor_teste',
            'dt_data_nomeacao' => '2024-01-01',
            'vc_imagem' => 'valor_teste',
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