<?php
namespace App\Http\Requests\Geografia\ViceGovernador;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Http\Requests\ValidationMessages;

abstract class BaseViceGovernadorRequest extends FormRequest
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
            'it_id_provincia' => 'required|integer',
            'vc_nome' => 'required|string',
            'vc_setor' => 'sometimes|nullable|string',
            'dt_data_nomeacao' => 'sometimes|nullable|date',
            'vc_imagem' => 'sometimes|nullable|string',



        ];
    }

    /**
     * Labels legíveis por campo — usados pelo ValidationMessages.
     */
    protected function fieldLabels(): array
    {
        return [
            'it_id_provincia' => 'Província',
            'vc_nome' => 'Nome',
            'vc_setor' => 'Sector',
            'dt_data_nomeacao' => 'Data de nomeação',
            'vc_imagem' => 'Imagem (URL)',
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