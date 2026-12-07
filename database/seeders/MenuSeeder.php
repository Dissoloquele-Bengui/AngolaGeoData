<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'id'             => 1,
                'it_id_group'    => 1,
                'vc_name'        => 'Papéis',
                'vc_slug'        => 'sistema.role',
                'vc_route_name'  => 'sistema.role.index',
                'vc_icon'        => 'bx bx-shield-quarter',
                'it_order'       => 0,
                'bl_is_active'   => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'id'             => 2,
                'it_id_group'    => 2,
                'vc_name'        => 'Províncias',
                'vc_slug'        => 'geografia.provincia',
                'vc_route_name'  => 'geografia.provincia.index',
                'vc_icon'        => 'bx bx-map-alt',
                'it_order'       => 1,
                'bl_is_active'   => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'id'             => 3,
                'it_id_group'    => 1,
                'vc_name'        => 'Utilizadores',
                'vc_slug'        => 'sistema.user',
                'vc_route_name'  => 'sistema.user.index',
                'vc_icon'        => 'bx bx-user-circle',
                'it_order'       => 2,
                'bl_is_active'   => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'id'             => 4,
                'it_id_group'    => 2,
                'vc_name'        => 'Municípios',
                'vc_slug'        => 'geografia.municipio',
                'vc_route_name'  => 'geografia.municipio.index',
                'vc_icon'        => 'bx bx-buildings',
                'it_order'       => 3,
                'bl_is_active'   => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'id'             => 5,
                'it_id_group'    => 2,
                'vc_name'        => 'Governadores',
                'vc_slug'        => 'geografia.governador',
                'vc_route_name'  => 'geografia.governador.index',
                'vc_icon'        => 'bx bx-user-pin',
                'it_order'       => 4,
                'bl_is_active'   => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'id'             => 6,
                'it_id_group'    => 2,
                'vc_name'        => 'Vice-Governadores',
                'vc_slug'        => 'geografia.vice_governador',
                'vc_route_name'  => 'geografia.vice_governador.index',
                'vc_icon'        => 'bx bx-user-voice',
                'it_order'       => 5,
                'bl_is_active'   => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'id'             => 7,
                'it_id_group'    => 2,
                'vc_name'        => 'Comunas',
                'vc_slug'        => 'geografia.comuna',
                'vc_route_name'  => 'geografia.comuna.index',
                'vc_icon'        => 'bx bx-home-alt',
                'it_order'       => 6,
                'bl_is_active'   => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'id'             => 8,
                'it_id_group'    => 2,
                'vc_name'        => 'Distritos',
                'vc_slug'        => 'geografia.distrito',
                'vc_route_name'  => 'geografia.distrito.index',
                'vc_icon'        => 'bx bx-grid-alt',
                'it_order'       => 7,
                'bl_is_active'   => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ];

        foreach ($menus as $menu) {
            DB::table('menus')->updateOrInsert(
                ['vc_slug' => $menu['vc_slug']],
                $menu
            );
        }
    }
}