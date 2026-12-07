<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Garante que a sessão tem sempre uma "unidade activa" definida, para o
 * UnitScope (App\Models\Scopes\*Scope) ter algo para filtrar.
 *
 * Se o profissional só tem um vínculo activo, escolhe-o automaticamente —
 * só precisa de decidir manualmente (dropdown na topbar) quando está
 * ligado a mais do que uma unidade em simultâneo.
 */
class EnsureCurrentUnit
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && !session()->has('current_unit_id')) {
            $staffMember = auth()->user()->staff_member ?? null;

            if ($staffMember) {
                $firstAssignment = $staffMember->staff_unit_assignments()
                    ->where('bl_is_active', true)
                    ->orderBy('dt_start_date')
                    ->first();

                if ($firstAssignment) {
                    session(['current_unit_id' => $firstAssignment->it_id_unit]);
                }
            }
        }

        return $next($request);
    }
}