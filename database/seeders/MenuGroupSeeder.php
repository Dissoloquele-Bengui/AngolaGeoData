<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuGroupSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            [
                'id'             => 1,
                'it_id_module'   => 1,
                'vc_name'        => 'Sistema',
                'vc_slug'        => 'sistema',
                'tx_description' => null,
                'vc_icon'        => 'ri-folder-line',
                'it_order'       => 0,
                'bl_is_active'   => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'id'             => 2,
                'it_id_module'   => 2,
                'vc_name'        => 'Divisão Administrativa',
                'vc_slug'        => 'divisão _administrativa',
                'tx_description' => null,
                'vc_icon'        => 'ri-folder-line',
                'it_order'       => 1,
                'bl_is_active'   => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ];

        foreach ($groups as $group) {
            DB::table('menu_groups')->updateOrInsert(
                ['vc_slug' => $group['vc_slug']],
                $group
            );
        }
    }
}