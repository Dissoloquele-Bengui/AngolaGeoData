<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
| Seed inicial: só corre numa base de dados sem utilizadores (primeiro arranque).
| Em arranques seguintes não volta a importar o ficheiro de dados, para não
| sobrepor o que foi editado no painel. Usado pelo docker/entrypoint.sh.
*/
Artisan::command('app:seed-inicial', function () {
    if (User::query()->exists()) {
        $this->info('Base de dados já inicializada — seed ignorado.');
        return 0;
    }

    $this->info('Base de dados vazia — a correr o seed inicial...');
    return $this->call('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true]);
})->purpose('Corre o seed apenas se a base de dados ainda não tiver utilizadores');

/*
| Recolha automática (opcional). Defina SCRAPER_AGENDAMENTO com uma expressão
| cron, por exemplo "30 3 * * 1" (segundas às 03:30). Vazio = desligado.
| Precisa do scheduler a correr (no Docker já corre, via supervisord).
*/
if ($cron = config('scraper.agendamento')) {
    Schedule::command('angola:scrape --importar')
        ->cron($cron)
        ->withoutOverlapping(120)
        ->onOneServer();
}
