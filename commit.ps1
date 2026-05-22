git init
git add bootstrap public resources/css resources/js artisan composer.json composer.lock package.json package-lock.json vite.config.js tailwind.config.js .editorconfig .gitattributes .gitignore config database/migrations/0001* routes tests storage
git commit -m ":tada: init: inicializando projeto base laravel 12"

git add config/app.php
git commit -m ":wrench: chore: ajustando timezone para america/sao_paulo"

git add .env.example
git commit -m ":wrench: chore: configurando blocos de ambiente docker e local"

git add COMO_EXECUTAR_LOCAL.md
git commit -m ":books: docs: criando guia de execucao local"

git add COMO_EXECUTAR_DOCKER.md
git commit -m ":books: docs: criando guia de execucao docker"

git add README.md
git commit -m ":books: docs: criando readme principal padrao portfolio"

git add Acessos_Testes.md
git commit -m ":books: docs: documentando credenciais de acesso para testes"

git add database/migrations/2026_05_20_205907_create_permission_tables.php
git commit -m ":card_file_box: data: adicionando migrations do spatie permission"

git add database/migrations/2026_05_20_210000_create_departments_table.php
git commit -m ":sparkles: feat: criando migration de departamentos"

git add database/migrations/2026_05_20_210001_add_domain_fields_to_users_table.php
git commit -m ":card_file_box: data: atualizando tabela de usuarios com campos de dominio"

git add database/migrations/2026_05_20_210002_create_department_manager_table.php
git commit -m ":sparkles: feat: criando migration pivot para gerentes de departamento"

git add database/migrations/2026_05_20_210003_create_point_records_table.php
git commit -m ":sparkles: feat: criando migration de registros de ponto"

git add app/Models/User.php
git commit -m ":recycle: refactor: ajustando model user para regras de negocio"

git add app/Models/Department.php
git commit -m ":sparkles: feat: criando model de departamento"

git add app/Models/PointRecord.php
git commit -m ":sparkles: feat: criando model de registro de ponto"

git add app/Enums/PointRecordStatus.php
git commit -m ":sparkles: feat: criando enum de status de ponto"

git add app/DTOs/Point/PointDaySummaryData.php
git commit -m ":sparkles: feat: implementando dto de resumo diario do ponto"

git add app/Services/Point/WorkedHoursCalculator.php
git commit -m ":sparkles: feat: criando calculador de horas trabalhadas"

git add app/Services/Point/PointDaySummaryService.php
git commit -m ":sparkles: feat: adicionando servico de sumario do dia do colaborador"

git add app/Repositories/Contracts/PointRecordRepositoryInterface.php
git commit -m ":wrench: chore: definindo interface de repositorio de ponto"

git add app/Repositories/Eloquent/EloquentPointRecordRepository.php
git commit -m ":sparkles: feat: implementando repositorio eloquent de registros de ponto"

git add database/seeders/DepartmentSeeder.php
git commit -m ":sparkles: feat: criando seeder de departamentos"

git add database/seeders/RolePermissionSeeder.php
git commit -m ":sparkles: feat: criando seeder de regras e permissoes"

git add database/seeders/UserSeeder.php
git commit -m ":sparkles: feat: adicionando seeder populado de usuarios e cargos"

git add database/seeders/PointRecordSeeder.php
git commit -m ":sparkles: feat: desenvolvendo gerador fake realista de espelhos de ponto"

git add database/seeders/DatabaseSeeder.php database/seeders/DepartmentManagerSeeder.php database/factories
git commit -m ":recycle: refactor: orquestrando classes seeders"

git add resources/views/layouts/topbar.blade.php
git commit -m ":zap: perf: otimizando relogio com javascript reativo"

git add .
git commit -m ":sparkles: feat: finalizando configuracoes e views do sistema"
