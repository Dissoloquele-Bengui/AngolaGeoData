# Base gerada pelo Express Code

O esqueleto Laravel deste projecto (modelos, migrações, repositórios, actions, DTOs,
requests, policies, controllers web e API autenticada, painel Sneat, seeders de
RBAC/menus) foi gerado pelo motor do **Express Code**
(`ExpressCodeFastApi/generator`) a partir de [`schema.json`](schema.json)
(formato JSON v4.0).

## Entidades do schema

| Entidade         | Tabela              | Relações                                              |
|------------------|---------------------|-------------------------------------------------------|
| `Provincia`      | `provincias`        | tem muitos `Municipio`, `Governador`, `ViceGovernador` |
| `Municipio`      | `municipios`        | pertence a `Provincia`; tem muitas `Comuna`, `Distrito` |
| `Comuna`         | `comunas`           | pertence a `Municipio`                                 |
| `Distrito`       | `distritos`         | pertence a `Municipio`                                 |
| `Governador`     | `governadores`      | pertence a `Provincia`                                 |
| `ViceGovernador` | `vice_governadores` | pertence a `Provincia`                                 |

## Código escrito à mão (não gerado)

Ao regenerar, preserve estes ficheiros:

- `database/data/` — dados extraídos pelo `scraper/`
- `database/seeders/AngolaGeoDataSeeder.php` e a chamada em `DatabaseSeeder.php`
  (substitui as factories de demonstração)
- `app/Http/Controllers/Api/Publico/`, `app/Http/Resources/Publico/`,
  `routes/api/v1/publico.php` e o `require` em `routes/api.php` — API pública
- o handler de 404 em JSON em `bootstrap/app.php`
- `tests/Feature/ApiPublicaTest.php`, `tests/Feature/PainelAdminTest.php` e as variáveis SQLite em `phpunit.xml`
- RBAC copiado do banco-sol: `app/Http/Controllers/Painel/Sistema/{Action,Module,Group,Menu}Controller.php`
  e respectivos Actions, DTOs, Requests, DataTables, Queries, Repositories, Policies e vistas;
  a matriz de permissões no formulário do papel; `app/Services/Auth/PermissionResolver.php`;
  `app/Observers/RoleMenuPermissionObserver.php`; a migração `add_soft_deletes_to_rbac_tables`
- Policies das entidades geográficas (`app/Policies/{Provincia,...}Policy.php`) — o schema
  original não as pedia; a versão actual do `schema.json` já as declara
- Recolha de dados: `config/scraper.php`, `app/Models/ScraperRun.php`, migração
  `create_scraper_runs_table`, `app/Services/Scraper/`, `app/Jobs/RunScraperJob.php`,
  `app/Console/Commands/ScrapeAngolaCommand.php`, `app/Policies/ScraperRunPolicy.php`,
  `app/Http/Controllers/Painel/Geografia/ScraperController.php`, `resources/views/geografia/scraper/`
- Menus e permissões: `database/seeders/MenuSeeder.php` e `RoleMenuPermissionSeeder.php`

## Regenerar

A partir de um clone do ExpressCodeFastApi, com `jinja2` instalado:

```python
import sys, json
sys.path.insert(0, "ExpressCodeFastApi/generator")
from core.orchestrator import Orchestrator
from core.config import criar_config

schema = "AngolaGeoData/expresscode/schema.json"
Orchestrator(json.load(open(schema)), "saida", schema,
             criar_config(templates_dir="ExpressCodeFastApi/generator/templates")).run()
```

Depois monte o projecto com `services/project_packager.build_project(...)`, usando
`generator/base_project.zip`, e volte a aplicar os ficheiros escritos à mão.
