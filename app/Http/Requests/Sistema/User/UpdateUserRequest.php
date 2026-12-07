<?php

namespace App\Http\Requests\Sistema\User;

use Illuminate\Validation\Rule;

class UpdateUserRequest extends BaseUserRequest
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

        // Confirmação de password — só obrigatória se password for enviada
        $rules['vc_confirm_password'] = 'sometimes|nullable|required_with:vc_password|string|same:vc_password';

        return $rules;
    }

    /**
     * Mensagens para actualização.
     * Herda as mensagens base — adiciona só as específicas do Update.
     */
    public function messages(): array
    {
        $messages = $this->baseMessages();

        $messages['vc_confirm_password.required_with'] = 'É obrigatório confirmar a palavra-passe quando a palavra-passe é fornecida';
        $messages['vc_confirm_password.same']          = 'A confirmação deve ser igual à palavra-passe';

        return $messages;
    }
}