# Marco 3.2 (Marco acadêmico 2) — relatório da sprint

| Item | Detalhe |
|---|---|
| Projeto | Tríade Digital |
| Entrega prevista | 13/01/2027, às 19h |
| Escopo | CRUD, estrutura do banco, API e métricas da sprint |
| Revisão do documento | 16/12/2026 |
| Situação local | API e banco implementados; métricas de planejamento e evidências por integrante precisam ser anexadas pela equipe. |

## 1. Resumo executivo

Esta entrega estabelece a base de dados e a API para operações de estudantes e frequência. O projeto usa Laravel Sanctum para autenticação Bearer, middleware de perfil e restrições por turma ou escola. As rotas estão documentadas pelo Scribe e pela especificação OpenAPI.

As telas web e regras adicionadas posteriormente não devem ser apresentadas como escopo original da sprint. A documentação da API descreve o estado atual das rotas e distingue essa evolução.

## 2. Ambiente e tecnologias

- PHP 8.2 ou superior e Laravel 12.
- Eloquent ORM e migrations para versionar o esquema.
- Sanctum para tokens da API.
- MySQL no ambiente local documentado pelo projeto; a suíte automatizada usa SQLite.
- Scribe para documentação navegável e geração de OpenAPI.

## 3. Estrutura de dados

O núcleo inicial cobre usuários, escolas, turmas, estudantes, frequências, alertas, comunicados, vínculos professor–turma e leitura de comunicados. As migrations posteriores expandiram o produto com vínculos familiares, conteúdo e notas, ocorrências, chat, fórum e histórico de busca ativa.

| Grupo | Tabelas principais |
|---|---|
| Acesso e organização | `users`, `schools`, `classes`, `class_user` |
| Estudantes e vínculos | `students`, `student_guardians` |
| Acompanhamento escolar | `attendances`, `alerts`, `alert_followups`, `class_contents`, `grades`, `student_occurrences` |
| Comunicação e comunidade | `announcements`, `announcement_reads`, `chat_schedules`, `chat_conversations`, `chat_messages`, `forum_topics`, `forum_replies` |
| Tokens de API | `personal_access_tokens` |

As migrations aplicadas no banco local foram verificadas em 16/12/2026 com `php artisan migrate:status`; todas as 9 migrations listadas pelo ambiente retornaram `Ran`. Esse resultado não é uma validação de banco de produção.

## 4. Autenticação, perfis e escopos

- `POST /api/login` valida as credenciais e emite token pessoal Sanctum.
- `POST /api/logout` revoga o token apresentado.
- As rotas protegidas exigem `Authorization: Bearer {token}` e `auth:sanctum`.
- O login limita tentativas a cinco por minuto por endereço IP.
- Uma conta que precisa trocar a senha não recebe token de API.

| Operação | Perfis e limites implementados |
|---|---|
| Consultar estudantes | Professor, Direção, Coordenação, Secretaria, Gestão e Administrador. Professor fica limitado às turmas atribuídas; equipe escolar à escola vinculada; Gestão e Administrador têm escopo de rede. |
| Criar estudante pela API | Secretaria e Administrador. |
| Atualizar estudante pela API | Secretaria, Direção, Coordenação e Administrador, dentro do escopo de escola. |
| Excluir estudante pela API | Secretaria e Administrador. A exclusão retorna `409` se houver frequência, alerta, nota, ocorrência, conversa, vínculo familiar ou conta do estudante. |
| Consultar frequência pela API | Professor, Direção, Coordenação, Secretaria e Administrador; cada perfil fica restrito ao escopo permitido. |
| Criar ou atualizar frequência pela API | Professor, apenas para turmas associadas. O servidor define o usuário que registra a chamada. |

## 5. Endpoints e documentação

A API inclui autenticação, CRUD de estudantes e consulta/criação/atualização de frequência. Os estados aceitos para frequência são `presente`, `ausente` e `justificada`. Só existe um registro por estudante e data; uma chamada `POST` repetida para a mesma combinação atualiza o registro.

- [Documentação detalhada da API](./documentacao-api.md)
- Scribe local: `http://localhost/docs`
- OpenAPI local: `http://localhost/docs.openapi`

Os endereços de documentação exigem a aplicação local em execução.

## 6. Validação e métricas verificáveis

| Medida | Resultado em 16/12/2026 | Comando/evidência |
|---|---:|---|
| Testes específicos de API | 13 aprovados, 75 assertions | `php artisan test tests/Feature/ApiAccessTest.php` |
| Suíte completa do projeto | 66 aprovados, 611 assertions | `php artisan test` |
| Migrations no banco local configurado | Todas listadas como `Ran` | `php artisan migrate:status` |
| Rotas documentadas de API | Login/logout, estudantes e frequência | `routes/api.php` e Scribe |

Os números são uma fotografia do workspace local em 16/12/2026 e incluem evoluções posteriores ao escopo original da sprint. O resultado da suíte de API está incluído na suíte completa e não deve ser somado novamente.

### Métricas e evidências da sprint ainda necessárias

O item “métricas da sprint” depende de informações de planejamento que não estão arquivadas nesta pasta. Antes da entrega, a equipe deve completar com evidência real:

- período efetivo da sprint;
- itens planejados e concluídos;
- gráfico Burndown ou captura/exportação do Kanban usado pela equipe;
- Story Points concluídos, somente se registrados no quadro e identificados como estimativa/medida adequada;
- links de commits e Pull Requests atribuíveis a cada integrante;
- horas, somente se houver registro validado e se a disciplina as exigir.

O repositório público conferido em 16/12/2026 apresenta 71 commits atribuídos à conta `nettopb`, nenhum Pull Request e nenhuma evidência remota dos demais integrantes. Não é possível atribuir esses commits a pessoas do grupo nem calcular contribuição ou horas a partir deles. O workspace local não está conectado ao histórico Git do código. Não foram estimados pontos, horas ou produtividade.

## 7. Critérios de aceite e próximos passos

- CRUD de estudantes e endpoints de frequência disponíveis com validação.
- Autenticação Bearer e autorização por perfil implementadas.
- Escopo de acesso por escola/turma coberto pelos testes.
- Documentação Scribe/OpenAPI disponível e coberta por teste.
- Completar métricas reais e anexar Kanban/Burndown e evidências de commits/PRs de todos os integrantes antes da entrega.

Consulte também [validação do CRUD e testes](./validacao-crud-testes.md) e o [cronograma geral](../cronograma.md).
