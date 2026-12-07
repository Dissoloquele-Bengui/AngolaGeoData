<?php

namespace App\BusinessRules;

use RuntimeException;

/**
 * Exception lançada quando uma regra de negócio falha dentro de uma Action.
 * Capturada pelo Controller e convertida em resposta JSON ou redirect com erro.
 */
class BusinessRuleException extends RuntimeException
{
    public function __construct(
        string                        $message,
        private readonly array        $errors      = [],
        private readonly string       $field       = 'business_rule',
        private readonly array        $suggestions = [],
    ) {
        parent::__construct($message);
    }

    public function getErrors(): array
    {
        return $this->errors ?: [$this->field => [$this->getMessage()]];
    }

    public function getField(): string
    {
        return $this->field;
    }

    public function getSuggestions(): array
    {
        return $this->suggestions;
    }

    public function toArray(): array
    {
        return [
            'success'     => false,
            'message'     => $this->getMessage(),
            'errors'      => $this->getErrors(),
            'suggestions' => $this->getSuggestions(),
        ];
    }
}