# Diagrama de relacionamento — Tríade Digital

Este ERD representa o esquema de dados implementado pelas migrations atuais, conferido em 16/12/2026. Os diagramas foram separados por domínio para que entidades, campos e cardinalidades permaneçam legíveis. As cardinalidades refletem as chaves estrangeiras; regras de autorização podem ser mais restritivas.

## Rede escolar e equipe

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
erDiagram
    SCHOOLS {
        BIGINT id PK
        VARCHAR name
        VARCHAR municipality
        VARCHAR region
        VARCHAR address
        VARCHAR phone
        VARCHAR email
    }
    USERS {
        BIGINT id PK
        BIGINT school_id FK
        VARCHAR name
        VARCHAR email UK
        VARCHAR password
        VARCHAR role
        BOOLEAN is_active
        BOOLEAN must_change_password
        TIMESTAMP privacy_notice_acknowledged_at
    }
    CLASSES {
        BIGINT id PK
        BIGINT school_id FK
        VARCHAR name
        SMALLINT year
        VARCHAR shift
    }
    CLASS_USER {
        BIGINT id PK
        BIGINT class_id FK
        BIGINT user_id FK
    }

    SCHOOLS o|--o{ USERS : "vincula"
    SCHOOLS o|--o{ CLASSES : "organiza"
    USERS ||--o{ CLASS_USER : "participa"
    CLASSES ||--o{ CLASS_USER : "associa equipe"
```

## Matrícula e família

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
erDiagram
    USERS {
        BIGINT id PK
        BIGINT school_id FK
        VARCHAR name
        VARCHAR role
    }
    CLASSES {
        BIGINT id PK
        BIGINT school_id FK
        VARCHAR name
        SMALLINT year
        VARCHAR shift
    }
    STUDENTS {
        BIGINT id PK
        BIGINT class_id FK
        BIGINT user_id FK
        VARCHAR name
        VARCHAR guardian_name
        VARCHAR guardian_phone
        VARCHAR guardian_email
        VARCHAR status
    }
    STUDENT_GUARDIANS {
        BIGINT id PK
        BIGINT student_id FK
        BIGINT user_id FK
        VARCHAR relationship
        BOOLEAN can_view_records
        BOOLEAN can_receive_messages
    }

    CLASSES ||--o{ STUDENTS : "matricula"
    USERS o|--o| STUDENTS : "conta do estudante"
    USERS ||--o{ STUDENT_GUARDIANS : "responsavel"
    STUDENTS ||--o{ STUDENT_GUARDIANS : "vincula familia"
```

## Frequência e busca ativa

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
erDiagram
    USERS {
        BIGINT id PK
        VARCHAR name
        VARCHAR role
    }
    STUDENTS {
        BIGINT id PK
        BIGINT class_id FK
        VARCHAR name
        VARCHAR status
    }
    ATTENDANCES {
        BIGINT id PK
        BIGINT student_id FK
        BIGINT user_id FK
        DATE date
        VARCHAR status
    }
    ALERTS {
        BIGINT id PK
        BIGINT student_id FK
        VARCHAR type
        TEXT description
        DATE first_absence_on
        DATE last_absence_on
        BOOLEAN is_resolved
        TIMESTAMP resolved_at
    }
    ALERT_FOLLOWUPS {
        BIGINT id PK
        BIGINT alert_id FK
        BIGINT user_id FK
        VARCHAR action
        TEXT notes
        TIMESTAMP contacted_at
    }

    STUDENTS ||--o{ ATTENDANCES : "tem registros"
    USERS ||--o{ ATTENDANCES : "lanca"
    STUDENTS ||--o{ ALERTS : "pode gerar"
    ALERTS ||--o{ ALERT_FOLLOWUPS : "mantem historico"
    USERS ||--o{ ALERT_FOLLOWUPS : "registra acao"
```

## Diário pedagógico

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
erDiagram
    USERS {
        BIGINT id PK
        VARCHAR name
        VARCHAR role
    }
    CLASSES {
        BIGINT id PK
        BIGINT school_id FK
        VARCHAR name
    }
    CLASS_CONTENTS {
        BIGINT id PK
        BIGINT class_id FK
        BIGINT user_id FK
        DATE date
        VARCHAR subject
        VARCHAR title
        TEXT description
    }

    CLASSES ||--o{ CLASS_CONTENTS : "recebe conteudo"
    USERS ||--o{ CLASS_CONTENTS : "registra"
```

## Registros de estudantes

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
erDiagram
    USERS {
        BIGINT id PK
        VARCHAR name
        VARCHAR role
    }
    STUDENTS {
        BIGINT id PK
        BIGINT class_id FK
        VARCHAR name
    }
    GRADES {
        BIGINT id PK
        BIGINT student_id FK
        BIGINT user_id FK
        DATE date
        VARCHAR subject
        VARCHAR assessment
        DECIMAL grade
    }
    STUDENT_OCCURRENCES {
        BIGINT id PK
        BIGINT student_id FK
        BIGINT user_id FK
        DATE date
        VARCHAR type
        TEXT description
    }

    STUDENTS ||--o{ GRADES : "recebe nota"
    USERS ||--o{ GRADES : "lanca nota"
    STUDENTS ||--o{ STUDENT_OCCURRENCES : "recebe registro"
    USERS ||--o{ STUDENT_OCCURRENCES : "registra"
```

## Comunicados

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
erDiagram
    USERS {
        BIGINT id PK
        VARCHAR name
    }
    CLASSES {
        BIGINT id PK
        VARCHAR name
    }
    SCHOOLS {
        BIGINT id PK
        VARCHAR name
    }
    STUDENTS {
        BIGINT id PK
        VARCHAR name
    }
    ANNOUNCEMENTS {
        BIGINT id PK
        BIGINT user_id FK
        BIGINT target_class_id FK
        BIGINT target_school_id FK
        BIGINT target_student_id FK
        VARCHAR title
        TEXT content
    }

    USERS ||--o{ ANNOUNCEMENTS : "publica"
    CLASSES o|--o{ ANNOUNCEMENTS : "publico opcional"
    SCHOOLS o|--o{ ANNOUNCEMENTS : "publico opcional"
    STUDENTS o|--o{ ANNOUNCEMENTS : "publico opcional"
```

## Confirmações de leitura

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
erDiagram
    USERS {
        BIGINT id PK
        VARCHAR name
    }
    ANNOUNCEMENTS {
        BIGINT id PK
        VARCHAR title
    }
    ANNOUNCEMENT_READS {
        BIGINT id PK
        BIGINT announcement_id FK
        BIGINT user_id FK
        TIMESTAMP read_at
    }

    ANNOUNCEMENTS ||--o{ ANNOUNCEMENT_READS : "recebe confirmacoes"
    USERS ||--o{ ANNOUNCEMENT_READS : "confirma leitura"
```

## Chat institucional

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
erDiagram
    USERS {
        BIGINT id PK
        VARCHAR name
        VARCHAR role
    }
    STUDENTS {
        BIGINT id PK
        BIGINT class_id FK
        VARCHAR name
    }
    CHAT_SCHEDULES {
        BIGINT id PK
        BIGINT user_id FK
        TINYINT weekday
        TIME starts_at
        TIME ends_at
        BOOLEAN is_active
    }
    CHAT_CONVERSATIONS {
        BIGINT id PK
        BIGINT student_id FK
        BIGINT guardian_id FK
        BIGINT staff_id FK
    }
    CHAT_MESSAGES {
        BIGINT id PK
        BIGINT conversation_id FK
        BIGINT sender_id FK
        TEXT body
        TIMESTAMP read_at
    }
    
    USERS ||--o{ CHAT_SCHEDULES : "define horario"
    STUDENTS ||--o{ CHAT_CONVERSATIONS : "contextualiza"
    USERS ||--o{ CHAT_CONVERSATIONS : "responsavel"
    USERS ||--o{ CHAT_CONVERSATIONS : "equipe"
    CHAT_CONVERSATIONS ||--o{ CHAT_MESSAGES : "contem"
    USERS ||--o{ CHAT_MESSAGES : "envia"
```

## Fórum

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
erDiagram
    USERS {
        BIGINT id PK
        VARCHAR name
    }
    FORUM_TOPICS {
        BIGINT id PK
        BIGINT user_id FK
        VARCHAR subject
        VARCHAR title
        TEXT body
        BOOLEAN is_locked
    }
    FORUM_REPLIES {
        BIGINT id PK
        BIGINT forum_topic_id FK
        BIGINT user_id FK
        TEXT body
    }

    USERS ||--o{ FORUM_TOPICS : "publica topico"
    FORUM_TOPICS ||--o{ FORUM_REPLIES : "recebe respostas"
    USERS ||--o{ FORUM_REPLIES : "responde"
```

## Entidades e regras principais

| Grupo | Entidades | Regras implementadas |
|---|---|---|
| Rede escolar | `schools`, `users`, `classes`, `class_user` | Escola pode agrupar equipe e turmas. `class_user` associa usuários a turmas; o fluxo da aplicação usa essa associação para professores. `school_id` pode ser nulo em dados legados até a Gestão vincular a turma. |
| Matrícula e família | `students`, `student_guardians` | Estudante pertence a uma turma. `students.user_id` é opcional e único. Responsáveis são usuários ligados por tabela associativa com permissões independentes de consulta de registros e recebimento de mensagens. |
| Frequência e busca ativa | `attendances`, `alerts`, `alert_followups` | Frequências referenciam estudante e autor; há no máximo um registro por estudante/data (`UNIQUE(student_id, date)`). O Observer verifica as três datas mais recentes com frequência registrada; três ausências abrem/atualizam alerta. Correção que interrompe a sequência encerra alertas abertos. Ações da equipe ficam no histórico. |
| Diário pedagógico | `class_contents`, `grades`, `student_occurrences` | Conteúdos pertencem à turma; notas e ocorrências pertencem ao estudante. Todas registram o usuário autor. |
| Comunicados | `announcements`, `announcement_reads` | Cada comunicado tem autor e pode ter um destino opcional de escola, turma ou estudante. A aplicação valida que apenas um destino específico seja escolhido. Confirmações são únicas por comunicado e usuário. |
| Comunicação | `chat_schedules`, `chat_conversations`, `chat_messages` | Conversa identifica estudante, responsável e membro da equipe. A combinação é única. A permissão familiar e a janela de atendimento são verificadas pela aplicação. |
| Fórum | `forum_topics`, `forum_replies` | Tópicos e respostas guardam autor; tópicos podem ser bloqueados para novas respostas de estudantes. |

## Observações de implementação

- `users.role` inclui os perfis institucionais `professor`, `coordenacao`, `direcao`, `secretaria`, `gestao`, `administrador` e os perfis de comunidade `responsavel`, `aluno`.
- Os FKs de destino de comunicados, `users.school_id` e `classes.school_id` são opcionais. A aplicação faz verificações adicionais de escopo por escola.
- `class_user`, `student_guardians` e `announcement_reads` têm unicidade para impedir associações/leituras duplicadas.
- `chat_conversations` tem unicidade em `(student_id, guardian_id, staff_id)`.
- `attendances` tem unicidade em `(student_id, date)`, evitando duplicidade de chamada diária por estudante.
- Tokens Sanctum usam a tabela polimórfica `personal_access_tokens`; não há FK direta para `users`. Tabelas de infraestrutura Laravel (sessões, cache, fila e migrations) não estão detalhadas no ERD de domínio.
- O modelo não representa integração externa com WhatsApp ou Conselho Tutelar; os registros e mensagens atuais são internos ao portal.
