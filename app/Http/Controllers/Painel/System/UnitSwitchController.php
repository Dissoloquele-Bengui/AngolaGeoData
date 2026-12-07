<?php

namespace App\Http\Controllers\Painel\System;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Controla a "unidade activa" da sessão — é o valor que o UnitScope
 * (App\Models\Scopes\*Scope, estratégias user_unit / user_unit_via_relation)
 * usa para restringir a visibilidade dos dados à unidade onde o
 * profissional está a trabalhar neste momento.
 */
class UnitSwitchController extends Controller
{
    /**
     * Muda a unidade activa da sessão.
     *
     * Roles com bypass do scope (super-admin, admin) podem escolher
     * qualquer unidade — nas suas próprias queries isso não restringe nada,
     * é só contexto de visualização. Os restantes só podem mudar para uma
     * unidade onde tenham um vínculo activo (StaffUnitAssignment).
     */
    public function switch(Request $request): RedirectResponse
    {
        $request->validate([
            'unit_id' => ['required', 'integer', 'exists:units,id'],
        ]);

        $user   = auth()->user();
        $unitId = (int) $request->input('unit_id');

        $bypassRoles = ['super-admin', 'admin'];
        $isBypass    = in_array($user->role?->vc_name, $bypassRoles, true);

        if (!$isBypass) {
            $staffMember = $user->staff_member ?? null;

            $allowed = $staffMember && $staffMember->staff_unit_assignments()
                ->where('bl_is_active', true)
                ->where('it_id_unit', $unitId)
                ->exists();

            if (!$allowed) {
                abort(403, 'Não tem um vínculo activo a esta unidade.');
            }
        }

        session(['current_unit_id' => $unitId]);

        return back()->with('toast_success', 'Unidade activa alterada.');
    }
}