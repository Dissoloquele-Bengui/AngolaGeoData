<?php

/*
| Utilizadores criados pelo seed inicial (UserSeeder).
| Lidos daqui e não com env() no seeder: com `php artisan config:cache`
| (que o Docker corre) o env() devolve null fora de config/ e os valores
| do .env eram ignorados — os utilizadores ficavam com "password".
*/
return [
    'super_admin' => [
        'name'     => env('SUPER_ADMIN_NAME', 'Super Admin'),
        'email'    => env('SUPER_ADMIN_EMAIL', 'superadmin@app.com'),
        'password' => env('SUPER_ADMIN_PASSWORD', 'password'),
    ],
    'admin' => [
        'name'     => env('ADMIN_NAME', 'Administrador'),
        'email'    => env('ADMIN_EMAIL', 'admin@app.com'),
        'password' => env('ADMIN_PASSWORD', 'password'),
    ],
];
