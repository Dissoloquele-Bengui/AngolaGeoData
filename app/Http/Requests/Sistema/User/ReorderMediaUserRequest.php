<?php

namespace App\Http\Requests\Sistema\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Request para reordenar a galeria de User.
 */
class ReorderMediaUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids'   => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'exists:user_media,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'ids.required' => 'A lista de IDs é obrigatória para reordenar.',
            'ids.array'    => 'Formato de dados inválido.',
            'ids.*.exists' => 'Um ou mais ficheiros selecionados já não existem no sistema.',
        ];
    }

    protected function failedValidation(Validator $validator): never
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Erro ao processar a nova ordem',
                'errors'  => $validator->errors(),
            ], 422)
        );
    }
}