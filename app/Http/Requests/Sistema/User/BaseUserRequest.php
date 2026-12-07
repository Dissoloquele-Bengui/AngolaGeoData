<?php
namespace App\Http\Requests\Sistema\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Http\Requests\ValidationMessages;

abstract class BaseUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras base partilhadas entre Store e Update.
     */
    protected function baseRules(): array
    {
        return [
            // ── Atributos do próprio modelo ──────────────────────────────────
            'vc_name' => 'required|string',
            'vc_email' => 'required|string',
            'vc_password' => 'required|string',
            'fp_profile_photo_path' => 'sometimes|nullable|file|mimes:jpeg,png,jpg,pdf,doc,docx|max:10240',
            'en_status' => 'required|string|in:active,suspended,pending',
            'it_id_role' => 'sometimes|nullable|integer',



        ];
    }

    /**
     * Labels legíveis por campo — usados pelo ValidationMessages.
     */
    protected function fieldLabels(): array
    {
        return [
            'vc_name' => 'Nome',
            'vc_email' => 'Email',
            'vc_password' => 'Password',
            'fp_profile_photo_path' => 'Fotografia',
            'en_status' => 'Estado',
            'it_id_role' => 'Papel',
        ];
    }

    /**
     * Mensagens de erro construídas a partir do ValidationMessages central.
     */
    protected function baseMessages(): array
    {
        $messages = [];
        foreach ($this->fieldLabels() as $field => $label) {
            foreach (ValidationMessages::for($label) as $rule => $message) {
                $messages["{$field}.{$rule}"] = $message;
            }
        }
        return $messages;
    }

    /**
     * Resposta padronizada em caso de falha de validação.
     * Web  → redireciona de volta com erros na sessão (comportamento nativo Laravel).
     * API  → retorna JSON 422 estruturado.
     */
    protected function failedValidation(Validator $validator): never
    {
        if ($this->expectsJson()) {
            throw new HttpResponseException(
                response()->json([
                    'toast_type'    => 'error',
                    'toast_message' => 'Erro de validação',
                    'errors'        => $validator->errors(),
                ], 422)
            );
        }

        // Comportamento web nativo do Laravel — redireciona com $errors na sessão
        throw new HttpResponseException(
            redirect()
                ->back()
                ->withErrors($validator)
                ->withInput()
        );
    }
}