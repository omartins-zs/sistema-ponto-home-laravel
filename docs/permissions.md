# Permissões

## Roles (Spatie)

| Role | Descrição |
|------|-----------|
| admin | Acesso total |
| rh | Visão global de relatórios e departamentos |
| gestor | Equipe + relatórios filtrados por departamentos gerenciados |
| colaborador | Marcação própria + relatório próprio |

## Permissões

| Permissão | Colaborador | Gestor | RH | Admin |
|-----------|:-----------:|:------:|:--:|:-----:|
| ponto.marcar | ✓ | ✓ | ✓ | ✓ |
| ponto.equipe | | ✓ | ✓ | ✓ |
| relatorio.proprio | ✓ | ✓ | ✓ | ✓ |
| relatorio.filtrar | | ✓ | ✓ | ✓ |
| relatorio.todos | | | ✓ | ✓ |
| departamentos.todos | | | ✓ | ✓ |

## Equivalência legado

- Gestor: rotina `04031002` com `NIVVISUALIZA = 1`
- RH: departamento código `60202` (`departments.is_hr = true`)
