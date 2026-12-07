<?php

namespace App\Http\Requests\Geografia\Municipio;

use Illuminate\Validation\Rule;

class StoreMunicipioRequest extends BaseMunicipioRequest
{
    /**
     * Regras para criação.
     * Herda as regras base — campos required permanecem obrigatórios.
     */
    public function rules(): array
    {
        $rules = $this->baseRules();


        return $rules;
    }

    /**
     * Mensagens para criação.
     * Herda as mensagens base — adiciona só as específicas do Store.
     */
    public function messages(): array
    {
        $messages = $this->baseMessages();


        return $messages;
    }
}