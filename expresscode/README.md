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
- `tests/Feature/ApiPublicaTest.php` e as variáveis SQLite em `phpunit.xml`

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
