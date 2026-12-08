# Deploy no Coolify

O AngolaGeoData corre no Coolify com o build pack **Docker Compose**, a partir de
[`docker-compose.coolify.yml`](../docker-compose.coolify.yml): um contentor da
aplicação (Apache + PHP, worker da fila, scheduler e Python para o scraper) e um
MySQL 8.4.

O Coolify gera sozinho o domínio, a `APP_KEY` e as passwords da base de dados.
Só tem de preencher as credenciais dos utilizadores iniciais.

## 1. Criar o recurso

1. **Projects → (projecto) → + New → Public/Private Repository**, e escolha este
   repositório e o branch `main`.
2. **Build Pack:** `Docker Compose`.
3. **Docker Compose Location:** `/docker-compose.coolify.yml`.
4. Guarde. O Coolify lê o ficheiro e mostra os serviços `app` e `db`.

## 2. Domínio

No serviço **app**, em **Domains**, ponha o domínio com a porta interna 80:

```
https://api.angolageodata.ao:80
```

O `:80` só diz ao proxy do Coolify para que porta do contentor encaminhar; o
público continua a usar 443 (HTTPS, com certificado Let's Encrypt automático).
Se deixar o domínio gerado pelo Coolify, também funciona.

O DNS do domínio tem de apontar (registo A) para o IP do servidor do Coolify.

## 3. Variáveis de ambiente

Em **Environment Variables** aparecem:

| Variável | O que fazer |
|----------|-------------|
| `SUPER_ADMIN_EMAIL`, `SUPER_ADMIN_PASSWORD` | **Obrigatórias.** Conta com acesso total (incluindo papéis e permissões) |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | **Obrigatórias.** Conta que gere os dados nacionais e corre o scraper |
| `SERVICE_URL_APP`, `SERVICE_REALBASE64_APPKEY`, `SERVICE_USER_MYSQL`, `SERVICE_PASSWORD_MYSQL`, `SERVICE_PASSWORD_MYSQLROOT` | Geradas pelo Coolify. **Não as altere depois do primeiro deploy**: a `APP_KEY` cifra sessões e dados, e as passwords da BD ficam gravadas no volume do MySQL |
| `SCRAPER_AGENDAMENTO` | Opcional. Expressão cron para a recolha automática, por exemplo `30 3 * * 1` (segundas às 03:30). Vazia = desligada |
| `SCRAPER_TIMEOUT` | Opcional. Segundos por execução do scraper (por omissão 1800) |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | Opcionais. Servidor SMTP para os emails de recuperação de password (`MAIL_MAILER=smtp`). Sem isto, os emails só ficam no log e a recuperação de password não chega aos utilizadores |
| `APP_NAME`, `LOG_LEVEL` | Opcionais |

O deploy fica bloqueado enquanto as obrigatórias estiverem vazias.

As credenciais dos utilizadores só são usadas **no primeiro arranque**. Depois,
mudam-se no painel (perfil do utilizador).

## 4. Deploy

Carregue em **Deploy**. O primeiro demora alguns minutos (build da imagem). No
arranque, o contentor:

1. espera pelo MySQL;
2. faz cache da configuração, rotas e vistas;
3. corre as migrações;
4. no primeiro arranque, cria os papéis e os utilizadores e importa os dados de
   Angola (21 províncias, 326 municípios, 378 comunas…).

Nos deploys seguintes os dados não são reimportados: o que foi editado no painel
mantém-se.

Para confirmar:

- `https://<domínio>/up` → página de estado do Laravel;
- `https://<domínio>/api/v1/estatisticas` → totais em JSON;
- `https://<domínio>/login` → painel de administração.

## 5. Depois do deploy

- **Backups:** os dados ficam no volume `mysql` e os uploads no `storage`. Configure
  backups do servidor ou do volume no Coolify. Um backup lógico pode fazer-se com:

  ```bash
  docker exec <contentor-db> sh -c 'mysqldump -u root -p"$MYSQL_ROOT_PASSWORD" angolageodata' > angolageodata.sql
  ```

- **Logs:** separador **Logs** do serviço `app` (Apache, worker, scheduler e
  Laravel vão todos para o stdout).
- **Comandos:** no **Terminal** do serviço `app`, como `www-data`:

  ```bash
  su -s /bin/sh -c "php artisan angola:scrape --importar" www-data
  ```

## Problemas comuns

**`getaddrinfo for … failed: Temporary failure in name resolution` e o contentor fica
"unhealthy"**: a aplicação não encontra a base de dados. Quase sempre é o build pack
errado: se o log do deploy diz *"Dockerfile or Docker Image based deployment detected"*,
o recurso foi criado com o build pack **Dockerfile**, que só constrói a aplicação. O
MySQL não existe e o `DB_HOST` aponta para um nome que o contentor não alcança.

Recrie o recurso com o build pack **Docker Compose** e
`/docker-compose.coolify.yml` (passo 1). Esse compose cria o MySQL junto da aplicação
e liga-os pelo nome `db`. Não defina `DB_HOST`, `DB_USERNAME` nem `DB_PASSWORD` à mão.

Se preferir mesmo uma base de dados MySQL criada à parte no Coolify, ela tem de estar
a correr, no mesmo servidor e na mesma rede (*destination*) da aplicação, e o
`DB_HOST` tem de ser o nome interno que o Coolify mostra na base de dados.

**Aviso `SecretsUsedInArgOrEnv` no build**: o Coolify passa as variáveis de ambiente
ao build como `ARG`. Não deixe no recurso variáveis que esta aplicação não usa (por
exemplo `AWS_*` copiadas de outro projecto) e, nas que são segredos, desmarque
*Available at Buildtime*.

**O entrypoint diz ao fim de 2 minutos o que falhou**: nome que não existe na rede,
credenciais recusadas, etc. Veja-o no separador **Logs** do serviço `app`.

## Notas

- Não há `ports:` no compose: todo o tráfego entra pelo proxy do Coolify, que
  termina o HTTPS. A aplicação confia nos cabeçalhos `X-Forwarded-*` do proxy e gera
  todos os URLs em `https://`.
- O ficheiro `database/data/angola_municipios.json` que o scraper escreve dentro do
  contentor volta à versão do repositório em cada deploy. A base de dados é que
  guarda os dados; para actualizar o ficheiro no repositório, corra o scraper
  localmente e faça commit.
