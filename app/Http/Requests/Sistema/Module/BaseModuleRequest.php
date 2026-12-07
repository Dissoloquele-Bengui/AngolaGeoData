<?php
namespace App\Http\Requests\Sistema\Module;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Http\Requests\ValidationMessages;

abstract class BaseModuleRequest extends FormRequest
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
        // Na edição, o próprio registo não conta para o unique.
        $ignorar = $this->route('id') ? ',' . (int) $this->route('id') : '';

        return [
            // ── Atributos do próprio modelo ──────────────────────────────────
            'vc_name' => 'required|string',
            'vc_slug' => 'required|string|unique:modules,vc_slug' . $ignorar,
            'tx_description' => 'sometimes|nullable|string',
            'vc_icon' => 'sometimes|nullable|string',
            'it_order' => 'sometimes|nullable|integer',
            'bl_is_active' => 'sometimes|nullable|boolean',



        ];
    }

    /**
     * Labels legíveis por campo — usados pelo ValidationMessages.
     */
    protected function fieldLabels(): array
    {
        return [
            'vc_name' => 'Nome do Módulo',
            'vc_slug' => 'Slug',
            'tx_description' => 'Descrição',
            'vc_icon' => 'Ícone',
            'it_order' => 'Ordem',
            'bl_is_active' => 'Activo',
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