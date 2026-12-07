<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            // ── Base — presentes em todos os projectos ───────────────────────
            [
                'role'     => 'super-admin',
                'vc_name'  => env('SUPER_ADMIN_NAME',     'Super Admin'),
                'vc_email' => env('SUPER_ADMIN_EMAIL',    'superadmin@app.com'),
                'password' => env('SUPER_ADMIN_PASSWORD', 'password'),
            ],
            [
                'role'     => 'admin',
                'vc_name'  => env('ADMIN_NAME',     'Administrador'),
                'vc_email' => env('ADMIN_EMAIL',    'admin@app.com'),
                'password' => env('ADMIN_PASSWORD', 'password'),
            ],
        ];

        foreach ($users as $userData) {

            $roleId = DB::table('roles')
                ->where('vc_name', $userData['role'])
                ->value('id');

            if (! $roleId) {
                $this->command->warn("Role '{$userData['role']}' não encontrada — utilizador ignorado.");
                continue;
            }

            $existing = DB::table('users')
                ->where('email', $userData['vc_email'])
                ->first();

            if ($existing) {
                // Corrigir role se tiver mudado entre execuções
                DB::table('users')->where('id', $existing->id)->update([
                    'it_id_role' => $roleId,
                    'updated_at' => now(),
                ]);
                continue;
            }

            $hashedPassword = Hash::make($userData['password']);

            $insert = [
                'name'               => $userData['vc_name'],
                'email'              => $userData['vc_email'],
                'password'           => $hashedPassword,
                'it_id_role'         => $roleId,
                'email_verified_at'  => now(),
                'created_at'         => now(),
                'updated_at'         => now(),
            ];

            // Colunas próprias da entidade User (declarada no JSON) — mantidas
            // em sincronia com as colunas base do Laravel acima.
            $insert['vc_name']     = $userData['vc_name'];
            $insert['vc_email']    = $userData['vc_email'];
            $insert['vc_password'] = $hashedPassword;
            $insert['en_status'] = 'active';

            DB::table('users')->insert($insert);
        }
    }
}