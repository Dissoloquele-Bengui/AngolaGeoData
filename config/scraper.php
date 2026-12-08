<?php

/*
| Scraper Python (scraper/app.py) que recolhe os dados das fontes oficiais
| (governo.gov.ao, iapi.gov.ao) para database/data/angola_municipios.json.
| Corre a partir do painel (Divisão Administrativa → Recolha de dados) ou com
| `php artisan angola:scrape`.
*/
return [
    // Executável do Python. Aponte para um virtualenv se for o caso:
    // SCRAPER_PYTHON=/var/www/angolageodata/scraper/.venv/bin/python
    'python' => env('SCRAPER_PYTHON', 'python3'),

    'script' => env('SCRAPER_SCRIPT', base_path('scraper/app.py')),

    // Ficheiro que o scraper escreve e o AngolaGeoDataSeeder lê.
    'data_file' => database_path('data/angola_municipios.json'),

    // Tempo máximo de uma execução, em segundos.
    'timeout' => (int) env('SCRAPER_TIMEOUT', 1800),

    // Recolha automática: expressão cron (ex.: "30 3 * * 1"). Vazio = desligada.
    'agendamento' => env('SCRAPER_AGENDAMENTO'),

    // Quantos caracteres do output guardar por execução (fica o final).
    'output_limit' => 200_000,
];
