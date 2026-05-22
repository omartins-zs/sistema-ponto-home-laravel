<div align="center">

<h1>
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg" width="40" height="40" />
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" width="40" height="40" />
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg" width="40" height="40" />
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" width="40" height="40" />
  <br>
  Sistema Ponto Home Laravel
</h1>

<cite>Sistema corporativo completo para registro e gestão de ponto eletrônico (Home Office/Presencial), construído com os mais altos padrões de arquitetura de software.</cite>

<br><br>

</div>

---

<h4 align="center"> ✅ Sistema Ponto Home Laravel 🚀 Concluído ⚙️ </h4>

---

## 🏗️ ARQUITETURA DO PROJETO

**Tipo:** Monólito (Backend + Frontend Integrados)

**Padrão de Arquitetura:**
O sistema foi construído utilizando os princípios de **Clean Architecture**, **SOLID** e **Domain-Driven Design (DDD)** adaptados ao ecossistema Laravel. O acoplamento foi severamente reduzido retirando a lógica de negócio dos Controllers e distribuindo a responsabilidade nas seguintes camadas:
- **Service Layer Pattern**: Orquestração de rotinas complexas.
- **Repository Pattern**: Centralização das consultas e abstração do Eloquent.
- **Action Pattern**: Classes de responsabilidade única para regras de negócio vitais.
- **DTO (Data Transfer Objects)**: Padronização do tráfego de dados internos.

---

## 🔥 PRÉ-REQUISITOS

- PHP 8.3+
- Node.js 18+
- Composer 2.7+
- MySQL 8.0+ / MariaDB 10.5+

---

## 🚀 TECNOLOGIAS UTILIZADAS

### Backend
- **PHP 8.3**
- **Laravel 12**
- **Spatie Laravel Permission** (Gestão avançada de perfis e acessos)
- **Breeze** (Autenticação robusta nativa)
- **Pest PHP** (Testes automatizados modernos)

### Frontend
- **Blade Components** (Reaproveitamento massivo de interface)
- **TailwindCSS 4**
- **Flowbite** (Componentes UI interativos e modernos)
- **Alpine.js** (Comportamentos reativos no frontend)
- **Blade Icons** (Lucide & Heroicons)
- **Vite** (Bundler ultrarrápido)

---

## 🔨 FUNCIONALIDADES

- **Autenticação Segura**: Login corporativo com proteção contra força bruta.
- **Registro de Ponto Interativo**: Controle de *Início*, *Pausa*, *Retorno* e *Término* diário.
- **Controle de Jornada**: Cálculo dinâmico das horas trabalhadas abatendo intervalos e pausas de forma automática.
- **Múltiplos Níveis de Acesso (ACL)**: 
  - *Colaborador*: Registra o ponto e visualiza o próprio relatório.
  - *Gestor*: Visualiza status em tempo real e emite relatórios dos colaboradores apenas de seus departamentos.
  - *RH / Admin*: Visualização global da empresa.
- **Relatórios Avançados**: Datatables com filtros dinâmicos por data, departamento e colaborador.
- **Dark Mode**: Suporte nativo à alternância de tema na interface Flowbite.
- **Notificações**: Toast alerts elegantes confirmando ações no sistema.

---

## 🎯 Sobre o Projeto

Sistema desenvolvido demonstrando boas práticas de desenvolvimento, arquitetura limpa e organização de código, com foco em escalabilidade e manutenção. Migrado de um legado em CodeIgniter, o sistema atual resolve falhas de modelagem de banco antigas através de tabelas consistentes com Chaves Estrangeiras, Índices, Soft Deletes e relacionamentos otimizados em Laravel.

---

## 📸 PREVIEW DO PROJETO 

🚧 Preview não disponível no projeto. (Adicione gifs ou capturas de tela das novas telas geradas via Flowbite aqui no futuro!)

---

## 📊 DOCUMENTAÇÃO DA API

🚧 O projeto não possui documentação automatizada ou collections disponíveis, por ser majoritariamente um Monólito focado na Renderização Server-Side (Blade).

---

## 💻 COMANDOS 

Siga os passos abaixo para colocar o ambiente em funcionamento a partir do zero:

### Instalação (Laravel)

```bash
# Instale as dependências do PHP
composer install

# Clone o arquivo de variáveis de ambiente
cp .env.example .env

# Gere a chave de segurança da aplicação
php artisan key:generate

# Execute as migrações de banco e os seeders (para popular dados e logins fakes)
php artisan migrate:fresh --seed

# Instale os pacotes Node
npm install

# Inicie o build dinâmico do Tailwind e JS
npm run dev

# Em outro terminal, inicie o servidor web do Laravel
php artisan serve
```

> ⚠️ Estes são comandos básicos. Verifique no projeto se você prefere utilizar o ambiente **Laravel Sail** (Docker), onde os comandos iniciam por `./vendor/bin/sail`.

---

## 🧱 ESTRUTURA DO PROJETO 

```text
app/
├── Actions/        # (Ex: RecordPointAction)
├── DTOs/           # (Ex: PointFilterDTO)
├── Enums/          # (Ex: PointStatusEnum)
├── Http/
│   ├── Controllers/# Thin Controllers, orquestradores de requisição
│   ├── Requests/   # Form Requests para validação
├── Models/         # (Ex: User, Department, PointRecord)
├── Repositories/   # Camada de consulta ao Eloquent isolada
├── Services/       # Regras de orquestração (Ex: AttendanceReportService)
└── Traits/         # Comportamentos reutilizáveis

resources/
├── views/
│   ├── auth/       # Telas do Breeze modernizadas
│   ├── components/ # Centenas de fragmentos reutilizáveis Tailwind/Flowbite
│   ├── dashboard/  # Relógios de ponto interativos
│   └── reports/    # Telas de relatórios organizadas
```

---

## 📝 MELHORIAS FUTURAS

- [ ] Implementar exportação dos relatórios para Excel (Maatwebsite/Excel) e PDF (DomPDF).
- [ ] Adicionar suporte a registro de ponto via Geolocalização (GeoAPI).
- [ ] Implementar a visualização completa de calendário (mês fechado) no dashboard do colaborador.
- [ ] Criação de endpoints (API) específicos para suportar futuramente um App Mobile em React Native ou Flutter.

---

## 🖋️ DICAS

**Logins para Teste:**
- Admin: `admin@ponto.test` | `gabriel@ponto.test`
- RH: `rh@ponto.test`
- Gestor: `gestor@ponto.test`
- Colab: `colab@ponto.test`
- **Senha padrão para todos:** `password`

---

<div align="center">

Feito com ❤️ por Gabriel Martins 🚀

</div>
