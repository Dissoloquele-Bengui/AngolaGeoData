<?php

namespace App\BusinessRules;

/**
 * Value object que representa o resultado de uma verificação de regra de negócio.
 */
readonly class BusinessRuleResult
{
    public function __construct(
        public bool   $passed,
        public string $message     = '',
        public string $strategy    = 'reject',  // reject | warn | suggest
        public array  $suggestions = [],
        public string $field       = 'business_rule',
    ) {}

    public static function pass(): self
    {
        return new self(passed: true);
    }

    public static function fail(
        string $message,
        string $strategy    = 'reject',
        array  $suggestions = [],
        string $field       = 'business_rule',
    ): self {
        return new self(
            passed:      false,
            message:     $message,
            strategy:    $strategy,
            suggestions: $suggestions,
            field:       $field,
        );
    }

    public static function warn(string $message): self
    {
        return new self(
            passed:   false,
            message:  $message,
            strategy: 'warn',
        );
    }
}