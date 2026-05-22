# 🔐 Acessos para Testes

Utilize as credenciais abaixo para testar as diferentes visões e permissões do sistema. 
Todos os usuários foram gerados automaticamente via *Seeders*.

> **Senha Padrão para todos os perfis:** `password`

| E-mail | Perfil / Função | O que pode fazer? |
| :--- | :--- | :--- |
| **`gabriel@ponto.test`** | **Administrador** | Acesso total. (Criado especificamente para você). |
| `admin@ponto.test` | **Administrador** | Acesso total a configurações, departamentos, permissões e todos os relatórios. |
| `rh@ponto.test` | **RH** | Visão global da empresa. Pode ver os relatórios de todos os colaboradores e departamentos. |
| `gestor@ponto.test` | **Gestor** | Visão departamental. Visualiza e emite relatórios **apenas** dos colaboradores sob sua gerência. |
| `colab@ponto.test` | **Colaborador** | Visão restrita. Bate o próprio ponto e visualiza apenas o seu próprio relatório de horas. |

---

### 📝 Observações:
- O banco de dados já possui milhares de registros retroativos vinculados a esses usuários para facilitar a visualização e filtragem na tela de relatórios.
- Se o banco for apagado/resetado, basta rodar `php artisan migrate:fresh --seed` novamente para recriar todas essas credenciais.
