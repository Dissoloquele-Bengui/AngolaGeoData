<?php

namespace App\BusinessRules;

use Illuminate\Database\Eloquent\Model;

/**
 * Motor central de verificação de regras de negócio.
 * Gerado uma vez por projecto — não editar manualmente.
 *
 * Uso nas Actions:
 *   $results = app(BusinessRuleService::class)->checkAll(Order::class, 'before_create', $dto->toArray());
 *   $failed  = array_filter($results, fn($r) => !$r->passed && $r->strategy === 'reject');
 *   if (!empty($failed)) throw new BusinessRuleException(collect($failed)->pluck('message')->join(', '));
 *
 * Uso nos Form Requests:
 *   $validator->after(fn($v) => $this->applyBusinessRules($v, 'before_create'));
 */
class BusinessRuleService
{
    /**
     * Mapa de regras por entidade e trigger.
     * Populado automaticamente pelo gerador com base no JSON.
     */
    private array $rules = [];

    public function __construct()
    {
        $this->registerRules();
    }

    /**
     * Regista todas as regras de todas as entidades.
     * Gerado pelo orchestrator com base em business_rules[] do JSON.
     */
    private function registerRules(): void
    {
        // Gerado pelo orchestrator — não editar
        // Exemplo:
        // $this->rules[Enrollment::class]['before_create'][] = new Rules\CountLimitRule([...]);
    }

    /**
     * Verifica todas as regras de uma entidade para um trigger específico.
     *
     * @param  string      $entityClass  Classe do Model. Ex: App\Models\Enrollment::class
     * @param  string      $trigger      before_create | before_update | before_delete | on_transition
     * @param  array       $data         Dados validados do request ou DTO
     * @param  Model|null  $existing     Registo existente (para updates)
     * @return BusinessRuleResult[]
     */
    public function checkAll(
        string $entityClass,
        string $trigger,
        array  $data,
        ?Model $existing = null,
    ): array {
        $rules = $this->rules[$entityClass][$trigger] ?? [];

        return array_map(
            fn($rule) => $rule->check($data, $existing),
            $rules
        );
    }

    /**
     * Verifica uma regra específica pelo nome.
     */
    public function check(
        string $entityClass,
        string $ruleName,
        array  $data,
        ?Model $existing = null,
    ): ?BusinessRuleResult {
        foreach ($this->rules[$entityClass] ?? [] as $trigger => $rules) {
            foreach ($rules as $rule) {
                if ($rule->getName() === $ruleName) {
                    return $rule->check($data, $existing);
                }
            }
        }
        return null;
    }

    /**
     * Devolve só os resultados que falharam com strategy reject.
     */
    public function getBlockingFailures(array $results): array
    {
        return array_filter(
            $results,
            fn($r) => !$r->passed && $r->strategy === 'reject'
        );
    }

    /**
     * Devolve só os avisos (strategy warn).
     */
    public function getWarnings(array $results): array
    {
        return array_filter(
            $results,
            fn($r) => !$r->passed && $r->strategy === 'warn'
        );
    }
}