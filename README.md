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
`npm install && npm run build`. Os utilizadores iniciais são `superadmin@app.com` e
`admin@app.com`, ambos com a palavra-passe `password` (defina `SUPER_ADMIN_EMAIL`,
`SUPER_ADMIN_PASSWORD`, `ADMIN_EMAIL` e `ADMIN_PASSWORD` no `.env` antes do seed em
produção).

---

## 🐳 Deploy com Docker

A imagem tem tudo o que a aplicação precisa num só contentor: Apache + PHP 8.3, o
worker da fila (que corre o scraper), o scheduler e o Python 3 com as dependências
do scraper. O `docker-compose.yml` junta-lhe um MySQL 8.4.

```bash
cp .env.docker.example .env.docker
```

Edite `.env.docker`: passwords da base de dados e dos utilizadores iniciais,
`APP_URL`. Depois gere a chave da aplicação e cole-a em `APP_KEY`:

```bash
docker compose run --rm --no-deps app php artisan key:generate --show
```

```bash
docker compose up -d --build
```

A aplicação fica em `http://localhost:8080`. Para outra porta: `APP_PORT=9000 docker compose up -d`.

No arranque, o contentor:
1. espera pela base de dados;
2. faz cache da configuração, das rotas e das vistas;
3. corre as migrações;
4. **só no primeiro arranque** (base de dados sem utilizadores) cria os papéis, os
   utilizadores iniciais e importa os dados de Angola. Nos arranques seguintes não
   volta a importar nada, para não sobrepor o que for editado no painel.

| Volume     | Conteúdo                                           |
|------------|----------------------------------------------------|
| `mysql`    | Base de dados                                      |
| `storage`  | `storage/app` (uploads, como fotos de perfil)      |

A base de dados é a fonte de verdade. O ficheiro `database/data/angola_municipios.json`
que o scraper escreve dentro do contentor volta à versão da imagem quando o
contentor é recriado. Os dados já importados ficam na base de dados.

Comandos dentro do contentor (como `www-data`, para não criar ficheiros de root):

```bash
docker compose exec -u www-data app php artisan angola:scrape --importar
```

```bash
docker compose logs -f app
```

**Recolha automática:** defina `SCRAPER_AGENDAMENTO` com uma expressão cron (por
exemplo `30 3 * * 1`, segundas às 03:30). O scheduler já corre no contentor.

**Coolify:** há um compose próprio, `docker-compose.coolify.yml`, que gera a `APP_KEY` e as passwords da base de dados. Passo a passo em [`docs/deploy-coolify.md`](docs/deploy-coolify.md).

**Atrás de um proxy (Coolify, Traefik, Nginx):** a aplicação confia nos cabeçalhos
`X-Forwarded-*`; defina `APP_URL` com o endereço público (`https://...`). O
healthcheck usa `/up`.

---

## 🌐 Site público

A raiz da aplicação (`/`) é o site do projecto, com a identidade visual AngolaGeoData
(paleta escura e clara, Space Grotesk, Inter e JetBrains Mono):

- **`/`**: apresentação do projecto, números da base de dados e um exemplo real da API;
- **`/docs`**: documentação da API com todos os endpoints, parâmetros, exemplos de
  resposta reais e um botão "Experimentar" que chama a API a partir do browser.

O catálogo de endpoints da documentação está em `app/Support/DocumentacaoApi.php`; um
teste garante que cada rota pública da API está documentada. As fontes são servidas
pela própria aplicação (sem pedidos ao Google Fonts).

---

## 🖥️ Painel de administração

| Área                          | O que permite                                                        |
|-------------------------------|----------------------------------------------------------------------|
| **Divisão Administrativa**    | Gerir províncias, municípios, comunas, distritos, governadores e vice-governadores (criar, editar, eliminar, restaurar, exportar) |
| **Recolha de dados**          | Correr o scraper Python, acompanhar o output em directo e importar os dados para a base de dados |
| **Sistema → Papéis**          | Criar papéis e definir as permissões numa matriz Menu × Acção        |
| **Sistema → Utilizadores**    | Gerir utilizadores e o papel de cada um                              |
| **Sistema → Acções, Módulos, Grupos de Menu, Menus** | Gerir a estrutura de navegação e as acções usadas nas permissões |

### Permissões (RBAC)

Cada permissão é um par **menu × acção** (`read`, `create`, `update`, `delete`,
`restore`, `force_delete`, `export`, `reorder`) atribuído a um papel. As policies
consultam essas permissões através do `PermissionResolver`.

| Papel         | Acesso inicial                                                                 |
|---------------|--------------------------------------------------------------------------------|
| `super-admin` | Tudo, incluindo o RBAC (não precisa de permissões na tabela)                   |
| `admin`       | Dados nacionais, recolha de dados (ver e correr) e utilizadores; sem acesso ao RBAC |

As permissões iniciais estão em `database/seeders/RoleMenuPermissionSeeder.php`;
depois do seed alteram-se no painel, em **Sistema → Papéis → editar**.

**Contas:** não há registo público. As contas são criadas por um administrador em
**Sistema → Utilizadores**; cada utilizador altera o nome, o email e a password no seu
perfil. A recuperação de password ("Esqueci-me da password", no login) envia um email:
configure as variáveis `MAIL_*` para que chegue aos utilizadores.

Os módulos de RBAC (Acções, Módulos, Grupos de Menu, Menus, matriz de permissões
no papel e `PermissionResolver`) vêm do projecto **banco-sol**.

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
    "populacao": 8816297,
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

Instale as dependências do scraper no servidor:

```bash
pip install -r scraper/requirements.txt
```

**Pelo painel:** em **Divisão Administrativa → Recolha de dados**, clique em
**Correr o scraper**. A execução corre na fila de trabalhos, por isso o servidor
precisa de ter um worker activo:

```bash
php artisan queue:work --timeout=2000
```

A página da execução mostra o output em directo. No fim, os dados são importados
para a base de dados (se a opção estiver marcada) ou podem ser importados depois
com um clique.

**Pela linha de comandos:**

```bash
php artisan angola:scrape --importar     # corre o scraper e importa
php artisan db:seed --class=AngolaGeoDataSeeder   # só importa o ficheiro actual
```

Variáveis opcionais no `.env`: `SCRAPER_PYTHON` (executável do Python, por exemplo
de um virtualenv) e `SCRAPER_TIMEOUT` (segundos, por omissão 1800).

O scraper junta a recolha nova com o ficheiro que já existe (`scraper/dados.py`):
um valor novo só substitui o anterior se não vier vazio, e as listas de comunas e
distritos são unidas. Assim, se as fontes deixarem de publicar um campo (como
aconteceu com os administradores municipais), o ficheiro não o perde.

A importação é idempotente: actualiza os registos pelas suas chaves naturais
(código da província, nome do município dentro da província, etc.) sem os duplicar.
Um campo que a fonte deixe de publicar (vazio) não apaga o valor que já está na base
de dados. Cada província tem um governador: quando a fonte publica outro, o registo
é actualizado. Os vice-governadores que deixam de constar vão para os eliminados.

Os ficheiros `database/data/angola_municipios.json` e `angola_municipios.php`
continuam disponíveis para quem quiser usar os dados sem a API.

---

## 🧪 Testes

```bash
php artisan test
python3 -m unittest discover -s scraper      # junção dos dados do scraper
```

O CI (`.github/workflows/ci.yml`) corre os dois em cada pull request e em cada push
para `main`, e faz também o build da imagem Docker de produção.

---

## 🗂️ Estrutura

```
app/Http/Controllers/Site/          Site público (início e documentação)
resources/views/site/, resources/css/site.css, resources/js/site.js
app/Support/DocumentacaoApi.php     Catálogo de endpoints usado pela documentação
app/Http/Controllers/Api/Publico/   API pública (escrita à mão)
app/Http/Resources/Publico/         Formato JSON da API pública
routes/api/v1/publico.php           Rotas públicas
database/data/                      Dados extraídos (JSON e PHP)
database/seeders/AngolaGeoDataSeeder.php
app/Http/Controllers/Painel/Geografia/ScraperController.php   Ecrã "Recolha de dados"
app/Services/Scraper/ScraperService.php, app/Jobs/RunScraperJob.php
app/Http/Controllers/Painel/Sistema/   RBAC: papéis, utilizadores, acções, módulos, grupos, menus
app/Services/Auth/PermissionResolver.php
scraper/                            Scraper Python das fontes oficiais
expresscode/schema.json             Schema usado para gerar a base com o Express Code
```

---

## ⚠️ Avisos

- **Uso ético**: o scraper acede a sites governamentais. Respeite os termos de uso e
  não o execute com demasiada frequência.
- **Qualidade dos dados**: os dados são os publicados pelas fontes oficiais. Alguns
  campos vêm vazios (como alguns governadores ou a área de algumas províncias). Nesses
  casos a API devolve `null`.
- **`populacao`**: a fonte publica-a com o nome "Densidade Populacional", mas o valor é
  a população total da província (Luanda: 8 816 297). A API devolve-a como número
  inteiro, ou `null` quando a fonte não a publica.

## 🤝 Contribuir

Contribuições são bem-vindas: correcções de dados, novas fontes no scraper ou novos
endpoints. Abra uma *issue* ou um *pull request*.

## 📄 Licença

MIT — ver [`LICENSE`](LICENSE). Pode usar, modificar e distribuir o código, desde que
mantenha os créditos.

## 📬 Contacto

📧 **[dissoloquelebengui67@gmail.com](mailto:dissoloquelebengui67@gmail.com)**
