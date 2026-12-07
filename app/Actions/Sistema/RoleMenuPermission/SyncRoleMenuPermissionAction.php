<?php

namespace App\Actions\Sistema\RoleMenuPermission;

use App\Models\RoleMenuPermission;
use App\Services\Auth\PermissionResolver;
use Illuminate\Support\Facades\DB;

/**
 * SyncAction para Permissões de Menu.
 *
 * Usado pelo pai (Role) nas operações
 * de store() e update() para sincronizar os filhos em bloco.
 *
 * Suporta três modos conforme ui_widget do pivot_rico:
 *
 *   REPEATER (default / embedded)
 *     $items = array de rows com campos editáveis
 *     Regras: tem id → update | sem id → create | sumiu → delete
 *
 *   INLINE_TABLE
 *     $items = array indexado pela FK secundária
 *     Cada row tem os atributos editáveis (booleanos, numéricos, texto)
 *     Regras: mesmas do repeater mas a FK secundária vem no próprio item
 *
 *   PERMISSION_MATRIX
 *     $items = [row_id => [col_id => "1"]] — apenas os marcados são enviados
 *     Estratégia: apaga todos e re-insere (mais simples que diff para matrizes)
 *     row_fk: it_id_menu
 *     col_fk: it_id_action
 *     value_field: bl_granted
 */
class SyncRoleMenuPermissionAction
{
    /**
     * Sincroniza a matriz de permissões.
     *
     * @param int   $parentId  ID do pai (ex: role_id)
     * @param array $granted   [row_id => [col_id => "1"]] — só os marcados
     */
    public function execute(int $parentId, array $granted): void
    {
        DB::transaction(function () use ($parentId, $granted) {
            // Apaga toda a matriz deste pai e re-insere
            // Mais simples que diff — matrizes mudam em bloco
            RoleMenuPermission::where(
                'it_id_role',
                $parentId
            )->delete();

            /* O delete em bloco é do query builder e não dispara eventos de
               modelo, logo o RoleMenuPermissionObserver não limpa a cache de
               permissões. Quando se volta a criar linhas o `created` trata
               disso, mas revogar tudo não criava nenhuma — e o role ficava
               com as permissões antigas em cache até seis horas depois. */
            PermissionResolver::forgetCache($parentId);

            foreach ($granted as $rowId => $cols) {
                if (!is_array($cols)) {
                    continue;
                }
                foreach ($cols as $colId => $value) {
                    if (!$value) {
                        continue;
                    }
                    RoleMenuPermission::create([
                        'it_id_role' => $parentId,
                        'it_id_menu' => $rowId,
                        'it_id_action' => $colId,
                        'bl_granted' => true,
                    ]);
                }
            }
        });
    }

}