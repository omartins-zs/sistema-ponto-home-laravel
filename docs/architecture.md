# Arquitetura

## Visão geral

```mermaid
flowchart LR
    UI[Blade + Alpine + Flowbite] --> Controllers
    Controllers --> Actions
    Actions --> Services
    Services --> Repositories
    Repositories --> MySQL
    Actions --> Events
    Events --> Jobs
```

## Camadas

| Camada | Responsabilidade |
|--------|------------------|
| **Controllers** | HTTP, autorização, delegação |
| **Form Requests** | Validação de entrada |
| **Actions** | Casos de uso (`CreatePointRecordAction`) |
| **Services** | Regras de negócio (`WorkedHoursCalculator`, `AttendanceReportService`) |
| **Repositories** | Persistência desacoplada |
| **DTOs** | Transporte tipado entre camadas |
| **Policies / Spatie** | Autorização |

## Fluxo de marcação

1. Colaborador envia `POST /ponto` com `action=iniciar|pausa|finalizar`
2. `CreatePointRecordAction` valida transição via `PointDaySummaryService`
3. Registro imutável em `point_records` com snapshot de nome/RE
4. Evento `PointRecordCreated` dispara job de notificação (se configurado)

## Legado → novo modelo

| Legado | Laravel |
|--------|---------|
| PONTO_HOME | point_records |
| IAUSUARIO | users |
| SUDEPARTAMENTO | departments |
| IALOGINDEPTO | department_manager |
