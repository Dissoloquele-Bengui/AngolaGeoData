# 🇦🇴 AngolaGeoData — API REST

API REST em **Laravel 11** com a divisão político-administrativa de Angola:
**províncias, municípios, comunas, distritos, governadores e vice-governadores**.

Os dados vêm de fontes oficiais (`governo.gov.ao`, `iapi.gov.ao`). São recolhidos
pelo scraper em Python ([`scraper/`](scraper)) e carregados na base de dados por um
seeder. A base Laravel foi gerada com o **Express Code**
(ver [`expresscode/`](expresscode)).

| Dado                 | Total |
|----------------------|------:|
| Províncias           | 21    |
| Municípios           | 326   |
| Comunas              | 378   |
| Governadores         | 17    |
| Vice-Governadores    | 33    |

> A fonte actual não publica distritos, por isso a tabela `distritos` está vazia.
> Os endpoints já existem e passam a devolver dados assim que o scraper os recolher.

---

## 🚀 Instalação

Requisitos: PHP 8.2+ (extensões `pdo_sqlite` ou `pdo_mysql`, `mbstring`, `gd`, `zip`,
`intl`), Composer 2. Node.js só é necessário para o painel web.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # SQLite por omissão; para MySQL edite o .env
php artisan migrate --seed            # cria as tabelas e carrega os dados de Angola
php artisan serve
```

A API fica disponível em `http://localhost:8000/api/v1`.

Para o painel de administração (`http://localhost:8000`) execute também
`npm install && npm run build`. O utilizador inicial é `superadmin@app.com` com a
palavra-passe `password` (defina `SUPER_ADMIN_EMAIL` e `SUPER_ADMIN_PASSWORD` no
`.env` antes do seed em produção).

---

## 📡 API pública (só leitura, sem autenticação)

Base: `/api/v1` · Limite: 120 pedidos/minuto por IP · Respostas em JSON.

| Método | Endpoint                              | Descrição                                                   |
|--------|---------------------------------------|-------------------------------------------------------------|
| GET    | `/estatisticas`                       | Totais de cada tipo de dado                                 |
| GET    | `/pesquisa?q=termo`                   | Pesquisa por nome em províncias, municípios, comunas e distritos |
| GET    | `/provincias`                         | Lista de províncias (`?q=`, `?include=governo,municipios`)  |
| GET    | `/provincias/{id}`                    | Província com governo e municípios                          |
| GET    | `/provincias/{id}/municipios`         | Municípios da província (`?q=`)                             |
| GET    | `/provincias/{id}/governo`            | Governador e vice-governadores                              |
| GET    | `/municipios`                         | Municípios, paginado (`?q=`, `?provincia_id=`, `?per_page=`) |
| GET    | `/municipios/{id}`                    | Município com província, comunas e distritos                |
| GET    | `/municipios/{id}/comunas`            | Comunas do município                                        |
| GET    | `/municipios/{id}/distritos`          | Distritos do município                                      |
| GET    | `/comunas`                            | Comunas, paginado (`?q=`, `?municipio_id=`, `?provincia_id=`) |
| GET    | `/comunas/{id}`                       | Comuna com município e província                            |
| GET    | `/distritos`                          | Distritos, paginado (mesmos filtros das comunas)            |
| GET    | `/distritos/{id}`                     | Distrito com município e província                          |
| GET    | `/governadores`                       | Governadores provinciais (`?q=`, `?provincia_id=`)          |
| GET    | `/vice-governadores`                  | Vice-governadores (`?q=`, `?provincia_id=`)                 |

O `id` de cada província é o **código oficial** usado pelas fontes governamentais
(1–18 e 22–24), por isso `/provincias/11` é sempre Luanda.

Listas paginadas aceitam `per_page` (1–500, por omissão 50) e `page`, e devolvem
`links` e `meta` no formato padrão do Laravel. Um recurso inexistente devolve
`404 {"message": "Recurso não encontrado."}`.

### Exemplos

```bash
curl http://localhost:8000/api/v1/provincias/11
```

```json
{
  "data": {
    "id": 11,
    "codigo": 11,
    "nome": "LUANDA",
    "capital": "INGOMBOTA",
    "linguas": ["Português", "Kimbundu"],
    "etnias": ["Ambundu"],
    "extensao": "18.826 km²",
    "densidade_populacional": null,
    "data_fundacao": "1576-01-25",
    "numero_municipios": 16,
    "governador": {
      "id": 9,
      "nome": "Luís Manuel da Fonseca Nunes",
      "data_nomeacao": "2024-10-31",
      "imagem": "https://plataformacipra.gov.ao/...",
      "provincia_id": 11
    },
    "vice_governadores": [ ... ],
    "municipios": [
      { "id": 171, "nome": "BELAS", "provincia_id": 11, "administrador": "...", "data_fundacao": null, "numero_comunas": 4, "numero_distritos": 0 }
    ]
  }
}
```

```bash
curl "http://localhost:8000/api/v1/municipios?provincia_id=1&per_page=2"
curl "http://localhost:8000/api/v1/pesquisa?q=kilamba"
```

---

## 🔐 API de gestão (autenticada)

O Express Code gerou também um CRUD completo, protegido por **Laravel Sanctum** e
pelas policies de cada entidade, para quem administra os dados:

```bash
# Obter token
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Accept: application/json" -d email=superadmin@app.com -d password=password

# Usar o token
curl -H "Authorization: Bearer <token>" -H "Accept: application/json" \
  http://localhost:8000/api/v1/geografia/provincia/index
```

Rotas por entidade (`provincia`, `municipio`, `comuna`, `distrito`, `governador`,
`vice_governador`) em `/api/v1/geografia/{entidade}/`: `index`, `show/{id}`, `store`,
`update/{id}`, `destroy/{id}`, `restore/{id}`, `trashed`, entre outras. A mesma
gestão está disponível no painel web.

---

## 🔄 Actualizar os dados

```bash
pip install -r scraper/requirements.txt
python scraper/app.py                                 # escreve em database/data/
php artisan db:seed --class=AngolaGeoDataSeeder       # actualiza a base de dados
```

O seeder é idempotente: actualiza os registos pelas suas chaves naturais (código da
província, nome do município dentro da província, etc.) sem os duplicar.

Os ficheiros `database/data/angola_municipios.json` e `angola_municipios.php`
continuam disponíveis para quem quiser usar os dados sem a API.

---

## 🧪 Testes

```bash
php artisan test tests/Feature/ApiPublicaTest.php
```

---

## 🗂️ Estrutura

```
app/Http/Controllers/Api/Publico/   API pública (escrita à mão)
app/Http/Resources/Publico/         Formato JSON da API pública
routes/api/v1/publico.php           Rotas públicas
database/data/                      Dados extraídos (JSON e PHP)
database/seeders/AngolaGeoDataSeeder.php
scraper/                            Scraper Python das fontes oficiais
expresscode/schema.json             Schema usado para gerar a base com o Express Code
```

---

## ⚠️ Avisos

- **Uso ético**: o scraper acede a sites governamentais. Respeite os termos de uso e
  não o execute com demasiada frequência.
- **Qualidade dos dados**: os dados são os publicados pelas fontes oficiais. Alguns
  campos vêm vazios (densidade populacional, algumas capitais e governadores). Nesses
  casos a API devolve `null`.

## 🤝 Contribuir

Contribuições são bem-vindas: correcções de dados, novas fontes no scraper ou novos
endpoints. Abra uma *issue* ou um *pull request*.

## 📄 Licença

MIT. Pode usar, modificar e distribuir o código, desde que mantenha os créditos.

## 📬 Contacto

📧 **[dissoloquelebengui67@gmail.com](mailto:dissoloquelebengui67@gmail.com)**
