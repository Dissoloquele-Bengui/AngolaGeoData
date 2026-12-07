<?php

namespace App\Policies;

use App\Models\ScraperRun;
use App\Models\User;
use App\Services\Auth\PermissionResolver;

/**
 * Recolha de dados (scraper). Permissões no menu "geografia.scraper.index":
 *   read   → ver execuções e o estado dos dados
 *   create → correr o scraper e importar os dados para a base de dados
 */
class ScraperRunPolicy
{
    public function viewAny(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.scraper.read');
    }

    public function view(User $user, ScraperRun $run): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return PermissionResolver::allows($user, 'geografia.scraper.create');
    }
}
