<?php

namespace App\Services\Auth;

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
         if ($roleId === 1) {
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

    public static function forgetCache(int $roleId): void
    {
        Cache::forget(self::cacheKey($roleId));
    }

    private static function cacheKey(int $roleId): string
    {
        return "role_permissions:{$roleId}";
    }
}