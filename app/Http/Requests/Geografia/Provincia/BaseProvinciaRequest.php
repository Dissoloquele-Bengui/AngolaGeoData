<?php
namespace App\Http\Requests\Geografia\Provincia;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Http\Requests\ValidationMessages;

abstract class BaseProvinciaRequest extends FormRequest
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
            'it_codigo' => 'required|integer',
            'vc_nome' => 'required|string',
            'vc_capital' => 'sometimes|nullable|string',
            'vc_linguas' => 'sometimes|nullable|string',
            'vc_etnias' => 'sometimes|nullable|string',
            'vc_extensao' => 'sometimes|nullable|string',
            'vc_densidade_populacional' => 'sometimes|nullable|string',
            'dt_data_fundacao' => 'sometimes|nullable|date',
            'it_numero_municipios' => 'sometimes|nullable|integer',



        ];
    }

    /**
     * Labels legíveis por campo — usados pelo ValidationMessages.
     */
    protected function fieldLabels(): array
    {
        return [
            'it_codigo' => 'Código',
            'vc_nome' => 'Nome',
            'vc_capital' => 'Capital',
            'vc_linguas' => 'Línguas',
            'vc_etnias' => 'Etnias',
            'vc_extensao' => 'Extensão territorial',
            'vc_densidade_populacional' => 'Densidade populacional',
            'dt_data_fundacao' => 'Data de fundação',
            'it_numero_municipios' => 'Número de municípios',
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