# Como executar — Ponto Home Laravel

## Opção 1: Local (mais simples)

```bash
cd sistema-ponto-home-laravel
composer install
cp .env.example .env   # se ainda não tiver .env
php artisan key:generate
npm install && npm run build
php artisan migrate:fresh --seed
php artisan serve
```

Acesse: **http://127.0.0.1:8000**

Login: `colab@ponto.test` / senha: `password`

> O `.env` padrão usa **SQLite** (`database/database.sqlite`). Não precisa de MySQL instalado.

## Opção 2: Docker (Laravel + MySQL + Apache)

```bash
cd sistema-ponto-home-laravel
docker compose up -d --build
docker compose exec laravel composer install --no-interaction
docker compose exec laravel php artisan key:generate
docker compose exec laravel npm install && npm run build
docker compose exec laravel php artisan migrate:fresh --seed
```

| Serviço | URL |
|---------|-----|
| Laravel | http://localhost:8086 |
| PHPMyAdmin | http://localhost:8087 (root / **rootpassword**) |

CodeIgniter legado: http://localhost:8084

## CodeIgniter legado (porta 8084)

O projeto antigo em `ponto_home/` continua em:

```bash
cd ponto_home
docker compose up -d --build
```

App: http://localhost:8084

## Problemas comuns

| Problema | Solução |
|----------|---------|
| Erro `getaddrinfo for db failed` | Você está fora do Docker com `DB_HOST=db`. Use SQLite local ou `127.0.0.1`. |
| Botões de ponto não funcionam | Rode `npm run build` e confirme login com usuário que tem role `colaborador`. |
| Tela branca após login | `php artisan migrate:fresh --seed` e verifique `storage/logs/laravel.log`. |
