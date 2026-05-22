# 📘 Como Executar com Docker (Laravel Sail)

Siga estas instruções para rodar o **Sistema Ponto Home** utilizando a stack Docker oficial do ecossistema (Laravel Sail).

## 1) Preparar ambiente

O sistema acompanha o arquivo `.env` configurado, porém você pode cloná-lo:

```bash
cp .env.example .env
```

Abra o arquivo `.env` e **ative o bloco de Conexão Docker**, comentando as variáveis de conexão Local. O bloco Docker deve ficar desta forma:

```env
# ==========================================
# 🐳 CONEXÃO DOCKER (SAIL)
# ==========================================
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=sistema_ponto_home
DB_USERNAME=sail
DB_PASSWORD=password
```

## 2) Subir containers

Inicie os containers em segundo plano executando o build. O Sail já possui as imagens de PHP 8.3 e MySQL 8 integradas:

```bash
./vendor/bin/sail up -d --build
```

*(No Windows, você pode rodar através do WSL2)*

## 3) Inicialização e Migrations

Com os containers em execução, instale as dependências e gere as tabelas rodando os comandos através do contêiner (`sail`):

```bash
# Dependências do backend
./vendor/bin/sail composer install

# Gerar chave
./vendor/bin/sail artisan key:generate

# Migrations e popular banco
./vendor/bin/sail artisan migrate:fresh --seed

# Instalar dependências de frontend e efetuar o build
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

*(Opcional: você pode rodar `./vendor/bin/sail npm run dev` em outra aba se quiser hot-reload).*

## 4) Acessos

- **App Docker:** `http://localhost`
- **Banco de Dados Externo:** Você pode conectar seu DBeaver/HeidiSQL usando a porta `3306` (ou a porta exposta mapeada no docker-compose), no host `127.0.0.1`, usuário `sail`, senha `password`.

## 5) Logs

Para monitorar em tempo real os acessos e possíveis erros do PHP ou do banco de dados:

```bash
./vendor/bin/sail logs -f
```

> ⚠️ Estes são comandos básicos do Laravel Sail. O Sail é essencialmente uma interface por cima do `docker compose`, portanto os mesmos atalhos e lógicas se aplicam se você utilizar os comandos nativos do Docker.
