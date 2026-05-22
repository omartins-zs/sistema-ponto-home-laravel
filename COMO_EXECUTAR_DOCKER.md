# 📘 Como Executar com Docker (Nginx + PHP-FPM)

Siga estas instruções para rodar o **Sistema Ponto Home** utilizando a infraestrutura Docker de alta performance (Nginx e PHP-FPM) customizada.

## 1) Preparar ambiente

O sistema acompanha o arquivo `.env.example`, você deve cloná-lo para `.env`:

```bash
cp .env.example .env
```

Abra o arquivo `.env` e **ative o bloco de Conexão Local do MySQL**, já que a nossa stack Docker possui apenas a camada Web (Nginx) e Aplicação (PHP-FPM). O seu banco de dados deve rodar no host (Windows) na porta 3307.

O bloco do Banco deve ficar assim:

```env
# ==========================================
# 💻 CONEXÃO LOCAL (MAMP/XAMPP/MANUAL)
# ==========================================
DB_CONNECTION=mysql
DB_HOST=host.docker.internal
DB_PORT=3307
DB_DATABASE=sistema_ponto_home
DB_USERNAME=root
DB_PASSWORD=
```
*(Atenção: `host.docker.internal` permite que o container do Docker acesse a porta 3307 do seu Windows).*

## 2) Subir containers

Inicie os containers em segundo plano executando o build da imagem customizada do FPM e do Nginx:

```bash
docker compose up -d --build
```

## 3) Inicialização e Migrations

Com os containers em execução, instale as dependências e gere as tabelas acessando o container do `app` (PHP-FPM):

```bash
# Dependências do backend
docker compose exec app composer install

# Gerar chave
docker compose exec app php artisan key:generate

# Migrations e popular banco
docker compose exec app php artisan migrate:fresh --seed

# Instalar dependências de frontend e efetuar o build
npm install
npm run build
```

## 4) Acessos e Performance

- **App Docker (Nginx):** `http://localhost`
- O container de PHP (`app`) já foi construído com otimizações nativas de **OPcache** e **realpath_cache** voltadas para alto rendimento no Docker Desktop com Windows, mitigando os gargalos de velocidade de leitura e gravação no disco.

## 5) Logs

Para monitorar em tempo real os acessos do Nginx ou possíveis erros do PHP-FPM:

```bash
# Ver todos os logs
docker compose logs -f

# Ver apenas logs do PHP-FPM
docker compose logs -f app
```
