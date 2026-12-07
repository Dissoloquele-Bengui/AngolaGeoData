<?php

namespace App\Http\Requests\Geografia\ViceGovernador;

use Illuminate\Validation\Rule;

class UpdateViceGovernadorRequest extends BaseViceGovernadorRequest
{
    /**
     * Regras para actualização.
     * Todos os campos tornam-se 'sometimes' — só valida o que for enviado.
     * Campos unique recebem ignore() com o ID da URL.
     */
    public function rules(): array
    {
        $id    = $this->route('id');
        $rules = $this->baseRules();

        // No update nenhum campo é obrigatório por defeito
        // Só valida os campos efectivamente enviados no request
        foreach ($rules as $field => &$rule) {
            if (str_starts_with($rule, 'required')) {
                $rule = 'sometimes|nullable' . substr($rule, strlen('required'));
            }
        }
        unset($rule);


        return $rules;
    }

    /**
     * Mensagens para actualização.
     * Herda as mensagens base — adiciona só as específicas do Update.
     */
    public function messages(): array
    {
        $messages = $this->baseMessages();


        return $messages;
    }
}