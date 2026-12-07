<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            [
                'id'             => 1,
                'vc_name'        => 'Sistema',
                'vc_slug'        => 'sistema',
                'tx_description' => null,
                'vc_icon'        => 'bx bx-shield-quarter',
                'it_order'       => 0,
                'bl_is_active'   => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'id'             => 2,
                'vc_name'        => 'Geografia',
                'vc_slug'        => 'geografia',
                'tx_description' => null,
                'vc_icon'        => 'bx bx-map-alt',
                'it_order'       => 1,
                'bl_is_active'   => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ];

        foreach ($modules as $module) {
            DB::table('modules')->updateOrInsert(
                ['vc_slug' => $module['vc_slug']],
                $module
            );
        }
    }
}