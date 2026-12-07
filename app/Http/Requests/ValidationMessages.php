<?php

namespace App\Http\Requests;

class ValidationMessages
{
    /**
     * Retorna as mensagens de validação padronizadas para um campo legível.
     * Gerado uma vez para o projecto — não por entidade.
     */
    public static function for(string $label): array
    {
        return [
            'required'          => "O campo {$label} é obrigatório",
            'string'            => "O campo {$label} deve ser texto",
            'integer'           => "O campo {$label} deve ser um número inteiro",
            'numeric'           => "O campo {$label} deve ser um número",
            'boolean'           => "O campo {$label} deve ser verdadeiro ou falso",
            'date'              => "O campo {$label} deve ser uma data válida",
            'email'             => "O campo {$label} deve ser um email válido",
            'file'              => "O campo {$label} deve ser um ficheiro válido",
            'mimes'             => "O ficheiro {$label} deve ser do tipo: jpeg, png, jpg, pdf, doc, docx",
            'max'               => "O campo {$label} excedeu o tamanho máximo permitido",
            'min'               => "O campo {$label} não atingiu o tamanho mínimo",
            'array'             => "O campo {$label} deve ser um array",
            'exists'            => "O {$label} seleccionado não existe",
            'in'                => "O valor seleccionado para {$label} não é válido",
            'unique'            => "{$label} já existe, por favor use outro valor",
            'same'              => "O campo {$label} deve ser igual à confirmação",
            'required_with'     => "O campo {$label} é obrigatório quando os campos relacionados estão presentes",
            'required_if'       => "O campo {$label} é obrigatório nesta situação",
            'nullable'          => "O campo {$label} pode ser nulo",
        ];
    }
}