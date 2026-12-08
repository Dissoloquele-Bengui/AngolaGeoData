<?php

namespace App\Support;

/**
 * Catálogo da API pública (routes/api/v1/publico.php) usado pela página de
 * documentação do site. Os exemplos de resposta são obtidos da própria API
 * (ver SiteController), por isso mostram sempre os dados reais.
 */
class DocumentacaoApi
{
    public const LIMITE_POR_MINUTO = 120;

    /** @return array<int, array{id:string,titulo:string,descricao:string,endpoints:array}> */
    public static function grupos(): array
    {
        $q          = ['q', 'string', 'Pesquisa por nome (contém, sem distinguir maiúsculas).'];
        $perPage    = ['per_page', 'inteiro', 'Itens por página, de 1 a 500. Por omissão 50.'];
        $page       = ['page', 'inteiro', 'Número da página. Por omissão 1.'];
        $provincia  = ['provincia_id', 'inteiro', 'Filtra pela província (código oficial).'];
        $municipio  = ['municipio_id', 'inteiro', 'Filtra pelo município.'];

        return [
            [
                'id' => 'provincias',
                'titulo' => 'Províncias',
                'descricao' => 'As 21 províncias. O id de cada província é o código oficial usado pelas fontes governamentais (1–18 e 22–24): /provincias/11 é sempre Luanda.',
                'endpoints' => [
                    ['GET', '/provincias', 'Lista todas as províncias, por ordem alfabética.', [$q, ['include', 'texto', 'Relações a incluir, separadas por vírgula: governo, municipios.']], '/provincias'],
                    ['GET', '/provincias/{id}', 'Uma província, com governador, vice-governadores e municípios.', [], '/provincias/11'],
                    ['GET', '/provincias/{id}/municipios', 'Municípios da província.', [$q], '/provincias/11/municipios'],
                    ['GET', '/provincias/{id}/governo', 'Governador e vice-governadores da província.', [], '/provincias/11/governo'],
                ],
            ],
            [
                'id' => 'municipios',
                'titulo' => 'Municípios',
                'descricao' => 'Os 326 municípios, com o administrador municipal e as comunas e distritos de cada um.',
                'endpoints' => [
                    ['GET', '/municipios', 'Lista paginada de municípios.', [$q, $provincia, $perPage, $page], '/municipios?provincia_id=1&per_page=2'],
                    ['GET', '/municipios/{id}', 'Um município, com a província, as comunas e os distritos.', [], '/municipios/2'],
                    ['GET', '/municipios/{id}/comunas', 'Comunas do município.', [], '/municipios/2/comunas'],
                    ['GET', '/municipios/{id}/distritos', 'Distritos do município.', [], '/municipios/2/distritos'],
                ],
            ],
            [
                'id' => 'comunas',
                'titulo' => 'Comunas e distritos',
                'descricao' => 'Comunas e distritos urbanos, com o município e a província a que pertencem. As fontes oficiais ainda não publicam os distritos: a lista está vazia por agora.',
                'endpoints' => [
                    ['GET', '/comunas', 'Lista paginada de comunas.', [$q, $municipio, $provincia, $perPage, $page], '/comunas?q=caxito'],
                    ['GET', '/comunas/{id}', 'Uma comuna.', [], null],
                    ['GET', '/distritos', 'Lista paginada de distritos.', [$q, $municipio, $provincia, $perPage, $page], '/distritos'],
                    ['GET', '/distritos/{id}', 'Um distrito.', [], null],
                ],
            ],
            [
                'id' => 'governo',
                'titulo' => 'Governos provinciais',
                'descricao' => 'Governadores e vice-governadores provinciais em funções, segundo as fontes oficiais.',
                'endpoints' => [
                    ['GET', '/governadores', 'Governadores provinciais.', [$q, $provincia], '/governadores?provincia_id=11'],
                    ['GET', '/vice-governadores', 'Vice-governadores provinciais, com o sector de cada um.', [$q, $provincia], '/vice-governadores?provincia_id=1'],
                ],
            ],
            [
                'id' => 'pesquisa',
                'titulo' => 'Pesquisa e estatísticas',
                'descricao' => 'Pesquisa por nome em todos os níveis e totais de cada tipo de dado.',
                'endpoints' => [
                    ['GET', '/pesquisa', 'Pesquisa em províncias, municípios, comunas e distritos (até 20 resultados de cada).', [['q', 'string', 'Obrigatório. Termo a pesquisar, mínimo 2 caracteres.']], '/pesquisa?q=kilamba'],
                    ['GET', '/estatisticas', 'Quantos registos há de cada tipo.', [], '/estatisticas'],
                ],
            ],
        ];
    }

    /** Campos de cada objecto devolvido pela API. */
    public static function objectos(): array
    {
        return [
            'Província' => [
                ['id', 'inteiro', 'Código oficial da província'],
                ['codigo', 'inteiro', 'Igual ao id'],
                ['nome', 'string', 'Nome da província'],
                ['capital', 'string|null', 'Capital provincial'],
                ['linguas', 'string[]', 'Línguas faladas'],
                ['etnias', 'string[]', 'Grupos étnicos'],
                ['extensao', 'string|null', 'Área, tal como publicada pela fonte (ex.: "18.826 km²")'],
                ['populacao', 'inteiro|null', 'População total'],
                ['data_fundacao', 'data|null', 'AAAA-MM-DD'],
                ['numero_municipios', 'inteiro', 'Número de municípios'],
                ['governador', 'objecto|null', 'Só no detalhe ou com include=governo'],
                ['vice_governadores', 'objecto[]', 'Só no detalhe ou com include=governo'],
                ['municipios', 'objecto[]', 'Só no detalhe ou com include=municipios'],
            ],
            'Município' => [
                ['id', 'inteiro', 'Identificador'],
                ['nome', 'string', 'Nome do município'],
                ['provincia_id', 'inteiro', 'Código da província'],
                ['provincia', 'objecto', 'id e nome da província (nas listas e no detalhe)'],
                ['administrador', 'string|null', 'Administrador municipal'],
                ['data_fundacao', 'data|null', 'AAAA-MM-DD'],
                ['numero_comunas', 'inteiro', 'Número de comunas'],
                ['numero_distritos', 'inteiro', 'Número de distritos'],
                ['comunas', 'objecto[]', 'Só no detalhe'],
                ['distritos', 'objecto[]', 'Só no detalhe'],
            ],
            'Comuna / Distrito' => [
                ['id', 'inteiro', 'Identificador'],
                ['nome', 'string', 'Nome'],
                ['municipio_id', 'inteiro', 'Município a que pertence'],
                ['municipio', 'objecto', 'id, nome e província do município'],
            ],
            'Governador / Vice-governador' => [
                ['id', 'inteiro', 'Identificador'],
                ['nome', 'string', 'Nome'],
                ['setor', 'string|null', 'Só vice-governadores: sector que tutela'],
                ['data_nomeacao', 'data|null', 'AAAA-MM-DD'],
                ['imagem', 'string|null', 'URL da fotografia na fonte oficial'],
                ['provincia_id', 'inteiro', 'Código da província'],
            ],
        ];
    }

    /** Caminhos com exemplo de resposta (para os ir buscar à API). */
    public static function exemplos(): array
    {
        $caminhos = [];
        foreach (self::grupos() as $grupo) {
            foreach ($grupo['endpoints'] as $e) {
                if ($e[4]) {
                    $caminhos[] = $e[4];
                }
            }
        }
        return $caminhos;
    }
}
