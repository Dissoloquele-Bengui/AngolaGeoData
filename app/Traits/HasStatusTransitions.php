<?php

namespace App\Traits;

trait HasStatusTransitions
{
    public function getAvailableTransitions(): array
    {
        return static::$transitions[$this->en_status] ?? [];
    }

    public function canTransitionTo(string $to): bool
    {
        return collect($this->getAvailableTransitions())
            ->pluck('to')
            ->contains($to);
    }
}