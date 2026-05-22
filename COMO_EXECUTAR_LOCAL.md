# 📗 Como Executar Localmente

Siga estas instruções para rodar o **Sistema Ponto Home** em um ambiente local configurado manualmente (ex: XAMPP, Laragon, WAMP).

## 1) Preparar ambiente

O sistema já acompanha o arquivo `.env` configurado, porém você pode restaurá-lo a partir do arquivo base:

```bash
cp .env.example .env
```

Abra o arquivo `.env` e **ative o bloco de Conexão Local**, que aponta para o MySQL local na porta `3307`. O bloco deve ficar desta forma:

```env
# ==========================================
# 💻 CONEXÃO LOCAL (MANUAL)
# ==========================================
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=sistema_ponto_home
DB_USERNAME=root
DB_PASSWORD=
```

> ⚠️ Certifique-se de comentar as variáveis do bloco Docker para não haver conflitos.

**Importante:** Crie um banco de dados chamado `sistema_ponto_home` manualmente no seu MySQL.

## 2) Instalar dependências

A aplicação exige a instalação das dependências do backend (PHP) e do frontend (Node):

```bash
# Dependências do backend
composer install

# Dependências do frontend
npm install
```

## 3) Inicialização e Migrations

Gere a chave da aplicação e as tabelas do banco de dados (isso irá criar as estruturas e inserir os dados falsos):

```bash
php artisan key:generate
php artisan migrate:fresh --seed
```

## 4) Rodar aplicação

Para rodar a aplicação em ambiente de desenvolvimento, inicie os dois servidores abaixo (em abas de terminal separadas):

```bash
# Inicia o servidor PHP do Laravel
php artisan serve

# Inicia o servidor Vite (para o Tailwind e JS)
npm run dev
```

## 5) URLs

- **App local:** `http://localhost:8000` (disponibilizado pelo artisan) ou diretamente via `http://localhost/sistema-ponto-home-laravel/public` se estiver no XAMPP rodando pelo Apache.
- **Vite Hot Reload:** `http://localhost:5173`

> ⚠️ Estes são comandos básicos. Verifique sempre se sua versão do PHP (8.3+) e do Node (18+) atendem aos pré-requisitos do sistema.
