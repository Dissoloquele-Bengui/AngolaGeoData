<?php

namespace App\Actions\Sistema\Role;

use App\Models\Role;
use Illuminate\Support\Facades\DB;

/**
 * Reordena Papéis via drag-and-drop.
 *
 * Recebe um array de IDs na nova ordem e actualiza it_order em batch.
 */
class ReorderRoleAction
{
    /**
     * @param  array  $orderedIds  Array de IDs na nova ordem. Ex: [3, 1, 5, 2, 4]
     */
    public function execute(array $orderedIds): void
    {
        DB::transaction(function () use ($orderedIds) {
            foreach ($orderedIds as $position => $id) {
                Role::where('id', (int) $id)
                    ->update(['it_order' => $position + 1]);
            }
        });
    }
}