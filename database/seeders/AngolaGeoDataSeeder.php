<?php

namespace Database\Seeders;

use App\Models\Comuna;
use App\Models\Distrito;
use App\Models\Governador;
use App\Models\Municipio;
use App\Models\Provincia;
use App\Models\ViceGovernador;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Carrega os dados reais da divisão político-administrativa de Angola
 * (database/data/angola_municipios.json, gerado pelo scraper em scraper/app.py).
 *
 * É idempotente: pode ser executado várias vezes — os registos são
 * actualizados pelas suas chaves naturais (código da província, nome do
 * município dentro da província, etc.), nunca duplicados. Um campo vazio na
 * fonte não sobrepõe o valor que já existe na base de dados. Governadores e
 * vice-governadores substituídos vão para os eliminados (soft delete).
 *
 *   php artisan db:seed --class=AngolaGeoDataSeeder
 */
class AngolaGeoDataSeeder extends Seeder
{
    /** Valores que a fonte usa para "sem dado". */
    private const VAZIOS = ['', '-', '0', '00', '000', 'sem informação', 'sem informação km²', 'nenhuma capital definida'];

    public function run(): void
    {
        $caminho = config('scraper.data_file', database_path('data/angola_municipios.json'));
        if (!is_file($caminho)) {
            throw new RuntimeException("Ficheiro de dados não encontrado: {$caminho}");
        }

        $dados = json_decode(file_get_contents($caminho), true, 512, JSON_THROW_ON_ERROR);
        $provincias = $dados['provinces'] ?? [];

        DB::transaction(function () use ($provincias) {
            foreach ($provincias as $p) {
                $this->importarProvincia($p);
            }
        });

        $this->command?->info(sprintf(
            '🇦🇴 AngolaGeoData: %d províncias, %d municípios, %d comunas, %d distritos, %d governadores, %d vice-governadores.',
            Provincia::count(), Municipio::count(), Comuna::count(), Distrito::count(),
            Governador::count(), ViceGovernador::count(),
        ));
    }

    private function importarProvincia(array $p): void
    {
        $codigo = (int) $p['it_id_provincia'];

        // O id da província é o código oficial usado pelas fontes governamentais
        // (1–18 e 22–24), para que /provincias/{id} seja estável.
        $provincia = Provincia::withTrashed()->updateOrCreate(
            ['id' => $codigo],
            $this->preservar([
                'it_codigo'                 => $codigo,
                'vc_nome'                   => $this->texto($p['vc_nome']),
                'vc_capital'                => $this->texto($p['vc_capital'] ?? null),
                'vc_linguas'                => $this->texto($p['vc_linguas'] ?? null),
                'vc_etnias'                 => $this->texto($p['vc_etnias'] ?? null),
                'vc_extensao'               => $this->texto($p['vc_extensao'] ?? null),
                // A fonte chama-lhe "densidade populacional", mas é a população total.
                'it_populacao'              => $this->inteiro($p['vc_densidade_populacional'] ?? null),
                'dt_data_fundacao'          => $this->data($p['vc_data_fundacao_provincia'] ?? null),
                'deleted_at'                => null,
            ]),
        );

        $this->importarGoverno($provincia, $p);

        foreach ($p['municipalities'] ?? [] as $m) {
            $this->importarMunicipio($provincia, $m);
        }

        $provincia->update(['it_numero_municipios' => $provincia->municipios()->count()]);
    }

    /**
     * Governador e vice-governadores da província.
     *
     * Cada província tem um governador: o registo é da província e é
     * substituído quando a fonte publica outro nome (ou corrige a grafia).
     * Os vice-governadores que deixam de constar na fonte vão para os
     * eliminados (soft delete) — continuam recuperáveis no painel.
     * Se a fonte não publicar governo para a província, nada muda.
     */
    private function importarGoverno(Provincia $provincia, array $p): void
    {
        $gov  = is_array($p['vc_governador'] ?? null) ? $p['vc_governador'] : [];
        $nome = $this->texto($gov['vc_nome'] ?? null);

        if ($nome) {
            $actual = Governador::withTrashed()->where('it_id_provincia', $provincia->id)->orderBy('id')->first();
            $valores = [
                'vc_nome'          => $nome,
                'dt_data_nomeacao' => $this->data($gov['vc_data_nomeacao'] ?? null),
                'vc_imagem'        => $this->texto($gov['vc_imagem'] ?? null),
                'deleted_at'       => null,
            ];
            // Mesma pessoa: um campo vazio na fonte não apaga o que existe.
            // Pessoa diferente: os dados da anterior não podem ficar.
            if ($actual && mb_strtolower($actual->vc_nome) === mb_strtolower($nome)) {
                $valores = $this->preservar($valores);
            }

            $governador = $actual
                ? tap($actual)->update($valores)
                : Governador::create(['it_id_provincia' => $provincia->id] + $valores);

            Governador::where('it_id_provincia', $provincia->id)->whereKeyNot($governador->id)->delete();
        }

        $mantidos = [];
        foreach ($p['vc_vice_governadores'] ?? [] as $vice) {
            $nomeVice = $this->texto($vice['vc_nome'] ?? null);
            if (!$nomeVice) {
                continue;
            }
            $mantidos[] = ViceGovernador::withTrashed()->updateOrCreate(
                ['it_id_provincia' => $provincia->id, 'vc_nome' => $nomeVice],
                $this->preservar([
                    'vc_setor'         => $this->texto($vice['vc_setor'] ?? null),
                    'dt_data_nomeacao' => $this->data($vice['vc_data_nomeacao'] ?? null),
                    'vc_imagem'        => $this->texto($vice['vc_imagem'] ?? null),
                    'deleted_at'       => null,
                ]),
            )->id;
        }

        if ($mantidos) {
            ViceGovernador::where('it_id_provincia', $provincia->id)->whereKeyNot($mantidos)->delete();
        }
    }

    private function importarMunicipio(Provincia $provincia, array $m): void
    {
        $comunas   = $this->lista($m['vc_comunas'] ?? []);
        $distritos = $this->lista($m['vc_distritos'] ?? []);

        $municipio = Municipio::withTrashed()->updateOrCreate(
            ['it_id_provincia' => $provincia->id, 'vc_nome' => $this->texto($m['vc_nome'])],
            $this->preservar([
                'vc_administrador'    => $this->texto($m['vc_administrador'] ?? null),
                'dt_data_fundacao'    => $this->data($m['vc_data_fundacao'] ?? null),
                'deleted_at'          => null,
            ]),
        );

        foreach ($comunas as $nome) {
            Comuna::withTrashed()->updateOrCreate(
                ['it_id_municipio' => $municipio->id, 'vc_nome' => $nome],
                ['deleted_at' => null],
            );
        }

        foreach ($distritos as $nome) {
            Distrito::withTrashed()->updateOrCreate(
                ['it_id_municipio' => $municipio->id, 'vc_nome' => $nome],
                ['deleted_at' => null],
            );
        }

        $municipio->update([
            'it_numero_comunas'   => $municipio->comunas()->count(),
            'it_numero_distritos' => $municipio->distritos()->count(),
        ]);
    }

    /**
     * Retira os campos sem valor (null): quando a fonte deixa de publicar um
     * dado (ex.: o administrador municipal), o valor que já está na base de
     * dados mantém-se em vez de ser apagado. deleted_at fica sempre (restaura).
     */
    private function preservar(array $valores): array
    {
        return array_filter($valores, fn ($v, $k) => $v !== null || $k === 'deleted_at', ARRAY_FILTER_USE_BOTH);
    }

    /** "8 816 297" → 8816297; vazio ou zero → null. */
    private function inteiro(?string $valor): ?int
    {
        $digitos = preg_replace('/\D/', '', (string) $this->texto($valor));
        return ($digitos === '' || (int) $digitos === 0) ? null : (int) $digitos;
    }

    private function texto(?string $valor): ?string
    {
        $valor = trim((string) $valor);
        if (in_array(mb_strtolower($valor), self::VAZIOS, true)) {
            return null;
        }
        // "00 km²", "0 km²" — a fonte usa zeros quando não tem a área.
        return preg_match('/^0+\s*km²$/u', $valor) ? null : $valor;
    }

    /** @return string[] nomes únicos, sem vazios */
    private function lista(array $valores): array
    {
        return array_values(array_unique(array_filter(array_map(fn ($v) => $this->texto($v), $valores))));
    }

    /** Aceita os formatos da fonte: 26-04-1980, 16/09/2022 e 1987-07-24. */
    private function data(?string $valor): ?string
    {
        $valor = $this->texto($valor);
        if (!$valor) {
            return null;
        }
        foreach (['d-m-Y', 'd/m/Y', 'Y-m-d'] as $formato) {
            $data = \DateTimeImmutable::createFromFormat('!' . $formato, $valor);
            if ($data !== false && $data->format($formato) === $valor) {
                return $data->format('Y-m-d');
            }
        }
        return null;
    }
}
