<?php

namespace App\Services\Scraper;

use App\Jobs\RunScraperJob;
use App\Models\ScraperRun;
use Database\Seeders\AngolaGeoDataSeeder;
use Illuminate\Support\Facades\Artisan;
use RuntimeException;
use Symfony\Component\Process\Process;
use Throwable;

/**
 * Corre o scraper Python e importa os dados recolhidos para a base de dados.
 *
 * Usado pelo painel (via RunScraperJob, em fila) e por `php artisan angola:scrape`.
 */
class ScraperService
{
    /** Cria a execução e põe-na na fila. Recusa se já houver uma activa. */
    public function iniciar(?int $userId, bool $importar): ScraperRun
    {
        if (ScraperRun::activas()->exists()) {
            throw new RuntimeException('Já existe uma execução do scraper em curso.');
        }

        $run = ScraperRun::create([
            'en_status'   => ScraperRun::PENDENTE,
            'bl_importar' => $importar,
            'it_id_user'  => $userId,
        ]);

        // Com QUEUE_CONNECTION=sync o job correria dentro do pedido HTTP e o
        // browser ficaria minutos à espera: nesse caso corre depois da resposta.
        if (config('queue.default') === 'sync') {
            RunScraperJob::dispatch($run->id)->afterResponse();
        } else {
            RunScraperJob::dispatch($run->id);
        }

        return $run;
    }

    /** Executa o scraper de forma síncrona e regista tudo em $run. */
    public function executar(ScraperRun $run, ?callable $eco = null): ScraperRun
    {
        $run->update([
            'en_status'     => ScraperRun::EM_CURSO,
            'ts_started_at' => now(),
            'lt_output'     => '',
        ]);

        $output = '';
        $ultimaGravacao = microtime(true);

        try {
            $script = config('scraper.script');
            if (!is_file($script)) {
                throw new RuntimeException("Script do scraper não encontrado: {$script}");
            }

            $process = new Process(
                [config('scraper.python'), $script],
                base_path(),
                ['PYTHONUNBUFFERED' => '1', 'PYTHONIOENCODING' => 'utf-8'],
                null,
                config('scraper.timeout'),
            );

            $process->run(function (string $tipo, string $buffer) use (&$output, &$ultimaGravacao, $run, $eco) {
                $output .= $buffer;
                if ($eco) {
                    $eco($buffer);
                }
                // Grava o progresso de 2 em 2 segundos para o painel ir mostrando.
                if (microtime(true) - $ultimaGravacao > 2) {
                    $run->update(['lt_output' => $this->limitar($output)]);
                    $ultimaGravacao = microtime(true);
                }
            });

            $sucesso = $process->isSuccessful();
            $run->update([
                'en_status'      => $sucesso ? ScraperRun::SUCESSO : ScraperRun::FALHOU,
                'it_exit_code'   => $process->getExitCode(),
                'ts_finished_at' => now(),
                'lt_output'      => $this->limitar($output),
                'js_resumo'      => $sucesso ? $this->resumoDoFicheiro() : null,
            ]);

            if ($sucesso && $run->bl_importar) {
                $this->importar($run, $eco);
            }
        } catch (Throwable $e) {
            $output .= "\n[ERRO] " . $e->getMessage() . "\n";
            $run->update([
                'en_status'      => ScraperRun::FALHOU,
                'ts_finished_at' => now(),
                'lt_output'      => $this->limitar($output),
            ]);
        }

        return $run->fresh();
    }

    /**
     * Importa database/data/angola_municipios.json para a base de dados
     * (AngolaGeoDataSeeder — idempotente). Devolve o output do seeder.
     */
    public function importar(?ScraperRun $run = null, ?callable $eco = null): string
    {
        Artisan::call('db:seed', ['--class' => AngolaGeoDataSeeder::class, '--force' => true]);
        $saida = trim(Artisan::output());

        // O site mostra estatísticas e exemplos da API em cache.
        \Illuminate\Support\Facades\Cache::forget(\App\Http\Controllers\Site\SiteController::CACHE_EXEMPLOS);
        \Illuminate\Support\Facades\Cache::forget('site.estatisticas.v1');

        if ($eco) {
            $eco("\n{$saida}\n");
        }

        if ($run) {
            $run->update([
                'ts_imported_at' => now(),
                'lt_output'      => $this->limitar(($run->lt_output ?? '') . "\n\n── Importação para a base de dados ──\n{$saida}\n"),
            ]);
        }

        return $saida;
    }

    /** Contagens do ficheiro de dados actual (ou null se não existir / inválido). */
    public function resumoDoFicheiro(): ?array
    {
        $ficheiro = config('scraper.data_file');
        if (!is_file($ficheiro)) {
            return null;
        }

        $dados = json_decode((string) file_get_contents($ficheiro), true);
        if (!is_array($dados) || !isset($dados['provinces'])) {
            return null;
        }

        $municipios = collect($dados['provinces'])->flatMap(fn ($p) => $p['municipalities'] ?? []);

        return [
            'provincias' => count($dados['provinces']),
            'municipios' => $municipios->count(),
            'comunas'    => $municipios->sum(fn ($m) => count($m['vc_comunas'] ?? [])),
            'distritos'  => $municipios->sum(fn ($m) => count($m['vc_distritos'] ?? [])),
        ];
    }

    private function limitar(string $texto): string
    {
        $limite = (int) config('scraper.output_limit');
        return mb_strlen($texto) > $limite
            ? "[… início do output omitido …]\n" . mb_substr($texto, -$limite)
            : $texto;
    }
}
