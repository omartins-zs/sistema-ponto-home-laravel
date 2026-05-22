# Banco de dados

## Tabelas principais

### departments
- `code` (único, ex: 60202 para RH)
- `name`, `is_hr`, soft deletes

### users
- `employee_code` (RE legado)
- `department_id`, `is_active`, soft deletes
- Campos Breeze (email, password, etc.)

### department_manager
- Pivot gestor ↔ departamento

### point_records
- Eventos imutáveis: `status` 1=início, 2=pausa, 3=fim
- Snapshot `employee_code`, `employee_name`
- Índices em `user_id+recorded_at`, `department_id+recorded_at`

### Spatie
- `roles`, `permissions`, pivots
- `activity_log` para auditoria

## Seed

```bash
php artisan migrate:fresh --seed
```

Gera ~25 usuários, 15 departamentos, vínculos gestor-depto e histórico de marcações (14 dias, 10 colaboradores).
