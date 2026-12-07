<?php

namespace App\Jobs;

use App\Models\ScraperRun;
use App\Services\Scraper\ScraperService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RunScraperJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** O scraper faz dezenas de pedidos aos sites do governo: não repetir sozinho. */
    public int $tries = 1;

    public int $timeout;

    public function __construct(public int $runId)
    {
        $this->timeout = (int) config('scraper.timeout') + 120;
    }

    public function handle(ScraperService $service): void
    {
        $run = ScraperRun::find($this->runId);
        if (!$run || $run->terminou()) {
            return;
        }

        @set_time_limit(0);
        $service->executar($run);
    }

    public function failed(\Throwable $e): void
    {
        ScraperRun::whereKey($this->runId)
            ->whereIn('en_status', [ScraperRun::PENDENTE, ScraperRun::EM_CURSO])
            ->update([
                'en_status'      => ScraperRun::FALHOU,
                'ts_finished_at' => now(),
            ]);
    }
}
