<?php

namespace App\Http\Requests\Sistema\User;

use Illuminate\Validation\Rule;

class StoreUserRequest extends BaseUserRequest
{
    /**
     * Regras para criação.
     * Herda as regras base — campos required permanecem obrigatórios.
     */
    public function rules(): array
    {
        $rules = $this->baseRules();

        // Confirmação de password obrigatória no registo
        $rules['vc_confirm_password'] = 'required|string|same:vc_password';

        return $rules;
    }

    /**
     * Mensagens para criação.
     * Herda as mensagens base — adiciona só as específicas do Store.
     */
    public function messages(): array
    {
        $messages = $this->baseMessages();

        $messages['vc_confirm_password.required'] = 'É obrigatório confirmar a palavra-passe';
        $messages['vc_confirm_password.same']     = 'A confirmação deve ser igual à palavra-passe';

        return $messages;
    }
}