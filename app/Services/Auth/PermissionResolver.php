<?php

namespace App\Services\Auth;

use App\Models\Role;
use App\Models\RoleMenuPermission;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

/**
 * Fonte única de verdade do RBAC dinâmico.
 * Consulta role_menu_permissions (cacheado por role) e resolve abilities
 * tanto para Policies (CRUD) como para Gates utilitários (sem modelo).
 *
 * Gerado automaticamente — não editar manualmente.
 */
class PermissionResolver
{
    private const CACHE_TTL = 21600; // 6 horas

    /**
     * Nome do role com acesso irrestrito.
     *
     * Era uma lista de ids fixos, [1, 3], com a nota de que "a BD atual usa 3".
     * Não usa: na BD o 1 é o super-admin e o 3 é o editor. O editor andava
     * com bypass total e as 48 permissões que tem configuradas eram ignoradas.
     * Passa a resolver-se pelo nome, que não anda para trás e para a frente
     * conforme a ordem de semeadura.
     */
    private const SUPER_ADMIN_ROLE_NAME = 'super-admin';

    private const SUPER_ADMIN_CACHE_TTL = 3600;

    /**
     * Aceita dois formatos de ability:
     *   - "{grupo}.{subgrupo}.{verbo}" → ex: 'admin.cliente.create'
     *   - "{rota_completa_do_menu}"    → ex: 'system.dashboard.index'
     */
     public static function allows(User $user, string $ability): bool
     {
         $roleId = $user->it_id_role ?? 0;
         if ($roleId === 0) {
             return false;
         }
     
// ── Super-admin bypass — acesso irrestrito ──────────────────
        if (self::isSuperAdmin($roleId)) {
            return true;
        }
     
         $perms = self::grantedAbilities($roleId);
         return isset($perms['cruds'][$ability]) || isset($perms['menus'][$ability]);
     }

    /**
     * @return array{cruds: array<string,bool>, menus: array<string,bool>}
     */
    public static function grantedAbilities(int $roleId): array
    {
        return Cache::remember(self::cacheKey($roleId), self::CACHE_TTL, function () use ($roleId) {
            $rows = RoleMenuPermission::with(['menu', 'action'])
                ->where('it_id_role', $roleId)
                ->where('bl_granted', true)
                ->get();

            $cruds = [];
            $menus = [];

            foreach ($rows as $row) {
                $routeName = $row->menu?->vc_route_name;
                if (!$routeName) {
                    continue;
                }

                // Qualquer linha concedida = acesso ao menu, independente da acção.
                // Cobre abilities utilitárias sem Policy (dashboard, reports...).
                $menus[$routeName] = true;

                if ($row->action?->vc_name) {
                    $base = str_ends_with($routeName, '.index')
                        ? substr($routeName, 0, -6)
                        : $routeName;

                    $cruds["{$base}.{$row->action->vc_name}"] = true;
                }
            }

            return ['cruds' => $cruds, 'menus' => $menus];
        });
    }

    /**
     * Pode o utilizador autenticado executar `$verbo` no recurso da página actual?
     *
     * A base vem do nome da rota sem o sufixo final: `sistema.role.index` dá
     * `sistema.role`, e daí saem `sistema.role.create`, `.update`, `.delete` —
     * exactamente as abilities que as Policies usam. É o que permite aos
     * componentes partilhados esconder botões sem cada página ter de declarar
     * o modelo a que pertence.
     *
     * @param  string|null  $base  Base explícita, para rotas fora da convenção.
     */
    public static function allowsCurrent(string $verbo, ?string $base = null): bool
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            return false;
        }

        if ($base === null) {
            $rota = request()->route()?->getName();

            if (! $rota || ! str_contains($rota, '.')) {
                // Sem rota nomeada não há como decidir. Não se esconde nada:
                // o servidor continua a ser quem recusa de facto.
                return true;
            }

            $base = substr($rota, 0, strrpos($rota, '.'));
        }

        return self::allows($user, "{$base}.{$verbo}");
    }

    /** Só o role chamado "super-admin" passa por cima das permissões. */
    public static function isSuperAdmin(int $roleId): bool
    {
        if ($roleId === 0) {
            return false;
        }

        return Cache::remember(
            "role_is_super_admin:{$roleId}",
            self::SUPER_ADMIN_CACHE_TTL,
            fn () => Role::query()
                ->whereKey($roleId)
                ->where('vc_name', self::SUPER_ADMIN_ROLE_NAME)
                ->exists()
        );
    }

    public static function forgetCache(int $roleId): void
    {
        Cache::forget(self::cacheKey($roleId));
        Cache::forget("role_is_super_admin:{$roleId}");
    }

    private static function cacheKey(int $roleId): string
    {
        return "role_permissions:{$roleId}";
    }
}