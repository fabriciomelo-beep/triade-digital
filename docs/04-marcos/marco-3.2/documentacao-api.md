# Documentação da API

**Revisada em:** 16/12/2026  
**Base local:** `http://localhost/api`  
**Formato:** JSON

## Autenticação

| Método | Endpoint | Acesso | Resultado |
|---|---|---|---|
| `POST` | `/api/login` | Público | Valida e-mail e senha e retorna token Bearer e dados públicos da conta. Credenciais inválidas retornam `401`. |
| `POST` | `/api/logout` | Token Bearer | Revoga o token usado na requisição. |

Enviar o token nas rotas protegidas:

```http
Authorization: Bearer {token}
Accept: application/json
```

O login limita tentativas a cinco requisições por minuto por endereço IP. Contas que precisam trocar a senha não recebem token de API.

## Alunos

| Método | Endpoint | Perfis e escopo |
|---|---|---|
| `GET` | `/api/students` | Professor, Direção, Coordenação, Secretaria, Gestão e Administrador. Professor fica limitado às turmas atribuídas; equipe escolar à escola vinculada; Gestão e Administrador têm escopo de rede. |
| `GET` | `/api/students/{student}` | Mesmos perfis e limites de escopo da listagem. Um registro fora do escopo retorna `404`. |
| `POST` | `/api/students` | Secretaria e Administrador. A turma deve estar no escopo permitido. |
| `PUT` / `PATCH` | `/api/students/{student}` | Secretaria, Direção, Coordenação e Administrador, respeitando o escopo da conta. |
| `DELETE` | `/api/students/{student}` | Secretaria e Administrador. Retorna `409` se houver frequência, alerta, nota, ocorrência, conversa, vínculo familiar ou conta do próprio estudante associada. |

Campos: `name`, `class_id`, `guardian_name`, `guardian_phone` e `status` são obrigatórios na criação. `guardian_email` é opcional. O estado deve ser `ativo` ou `inativo`. Listagens aceitam `per_page` entre 1 e 100, com padrão 15.

## Frequência

| Método | Endpoint | Perfis e escopo |
|---|---|---|
| `GET` | `/api/attendances` | Professor, Direção, Coordenação, Secretaria e Administrador. Professor fica limitado às turmas atribuídas; equipe escolar à escola vinculada; Administrador tem escopo de rede. |
| `GET` | `/api/attendances/{attendance}` | Mesmos perfis e limites de escopo da listagem. |
| `POST` | `/api/attendances` | Professor, somente para estudantes de turmas atribuídas. O servidor define `user_id`. |
| `PUT` / `PATCH` | `/api/attendances/{attendance}` | Professor, somente para registros dentro do escopo de suas turmas. |

Os estados aceitos são `presente`, `ausente` e `justificada`. Só pode existir uma frequência por estudante e data. Reenviar `POST` para a mesma combinação atualiza o registro e retorna `200`; uma nova frequência retorna `201`. Uma edição que tentaria ocupar outra combinação já existente retorna `422`. A API não oferece exclusão de frequência.

As listagens aceitam `per_page` entre 1 e 100, com padrão 15.

## Documentação interativa e especificação

- Scribe: `http://localhost/docs`
- OpenAPI: `http://localhost/docs.openapi`

Esses endereços são locais e exigem que a aplicação esteja em execução. A disponibilidade das rotas de documentação é coberta por `test_scribe_documentation_is_available` em [ApiAccessTest.php](../../../tests/Feature/ApiAccessTest.php).
