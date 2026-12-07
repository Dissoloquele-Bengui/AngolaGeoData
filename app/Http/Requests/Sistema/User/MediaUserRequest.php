<?php

namespace App\Http\Requests\Sistema\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Request de upload de media para Utilizador.
 * Gerado automaticamente para entidades com capability media.
 */
class MediaUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'filepond'            => ['required', 'array', 'min:1', 'max:10'],
            'filepond'         => ['required', 'file', 'max:' . config('media.max_size_kb', 20480), 'mimes:' . config('media.allowed_mimes', 'jpeg,png,jpg,gif,webp,pdf')],
            'it_id_collection' => ['nullable', 'integer'],
            'bl_is_cover'      => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'filepond.required' => 'O ficheiro é obrigatório',
            'filepond.max'      => 'O ficheiro não pode exceder ' . (config('media.max_size_kb', 20480) / 1024) . 'MB',
            'filepond.mimes'    => 'Tipo de ficheiro não permitido',
        ];
    }


    protected function failedValidation(Validator $validator): never
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Erro de validação no upload',
                'errors'  => $validator->errors(),
            ], 422)
        );
    }
}