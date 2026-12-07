<?php

namespace App\Console\Commands;

use App\Models\ScraperRun;
use App\Services\Scraper\ScraperService;
use Illuminate\Console\Command;

class ScrapeAngolaCommand extends Command
{
    protected $signature = 'angola:scrape
                            {--importar : Importa os dados para a base de dados no fim}';

    protected $description = 'Corre o scraper Python (scraper/app.py) e, opcionalmente, importa os dados';

    public function handle(ScraperService $service): int
    {
        if (ScraperRun::activas()->exists()) {
            $this->error('Já existe uma execução do scraper em curso.');
            return self::FAILURE;
        }

        $run = ScraperRun::create([
            'en_status'   => ScraperRun::PENDENTE,
            'bl_importar' => (bool) $this->option('importar'),
        ]);

        $run = $service->executar($run, fn (string $linha) => $this->output->write($linha));

        if ($run->en_status !== ScraperRun::SUCESSO) {
            $this->error("Scraper falhou (execução #{$run->id}, código {$run->it_exit_code}).");
            return self::FAILURE;
        }

        $this->info("Scraper concluído (execução #{$run->id}).");
        return self::SUCCESS;
    }
}
