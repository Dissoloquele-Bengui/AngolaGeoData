<?php

namespace App\Http\Requests\Geografia\ViceGovernador;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * FormRequest para filtros da listagem API de Vice-Governadores.
 *
 * Todos os campos são opcionais (sometimes|nullable).
 * Não herda Base{N}Request — filtros têm semântica diferente de criação/edição.
 *
 * Gerado quando a entidade tem target "api".
 */
class FilterViceGovernadorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // ── Paginação e pesquisa ──────────────────────────────────────────
            'search'        => 'sometimes|nullable|string|max:255',
            'per_page'      => 'sometimes|nullable|integer|min:5|max:100',
            'page'          => 'sometimes|nullable|integer|min:1',

            // ── Sync incremental ──────────────────────────────────────────────
            'updated_since' => 'sometimes|nullable|date',

            // ── Filtros por FK ────────────────────────────────────────────────
            'it_id_provincia' => 'sometimes|nullable|integer|min:1',
            // ── Filtros por intervalo de datas ────────────────────────────────
            'dt_data_nomeacao_from' => 'sometimes|nullable|date',
            'dt_data_nomeacao_to'   => 'sometimes|nullable|date|after_or_equal:dt_data_nomeacao_from',
        ];
    }

    public function messages(): array
    {
        return [
            'per_page.min'          => 'O mínimo de resultados por página é 5',
            'per_page.max'          => 'O máximo de resultados por página é 100',
            'search.max'            => 'O termo de pesquisa não pode exceder 255 caracteres',
            'updated_since.date'    => 'O campo de data de sincronização deve ser uma data válida',
            'dt_data_nomeacao_to.after_or_equal' => 'A data de fim deve ser igual ou posterior à data de início',
        ];
    }

    /**
     * Falha de validação → sempre JSON 422.
     */
    protected function failedValidation(Validator $validator): never
    {
        throw new HttpResponseException(
            response()->json([
                'toast_type'    => 'error',
                'toast_message' => 'Parâmetros de filtro inválidos',
                'errors'        => $validator->errors(),
            ], 422)
        );
    }
}