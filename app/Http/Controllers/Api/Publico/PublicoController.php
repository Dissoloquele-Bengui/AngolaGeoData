<?php

namespace App\Http\Controllers\Api\Publico;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Base dos endpoints públicos (só leitura, sem autenticação) da API AngolaGeoData.
 */
abstract class PublicoController extends Controller
{
    /** per_page entre 1 e 500 (por omissão 50). */
    protected function porPagina(Request $request): int
    {
        return min(500, max(1, (int) $request->query('per_page', 50)));
    }

    /** Filtro ?q= por nome (contém, sem distinguir maiúsculas). */
    protected function pesquisarNome(Builder $query, ?string $termo, string $coluna = 'vc_nome'): Builder
    {
        $termo = trim((string) $termo);
        if ($termo === '') {
            return $query;
        }

        $termo = mb_strtolower(addcslashes($termo, '%_\\'));
        return $query->whereRaw("LOWER({$coluna}) LIKE ?", ["%{$termo}%"]);
    }

    /** Lista de includes pedidos em ?include=a,b, limitada aos permitidos. */
    protected function includes(Request $request, array $permitidos): array
    {
        $pedidos = array_map('trim', explode(',', (string) $request->query('include', '')));
        return array_values(array_intersect($pedidos, $permitidos));
    }
}
