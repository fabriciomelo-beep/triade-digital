# Diagrama de classes — Tríade Digital

Visão resumida dos modelos Eloquent do domínio escolar e de suas relações. As classes estão agrupadas por responsabilidade; atributos de infraestrutura e detalhes de implementação foram omitidos para manter a leitura objetiva.

- [Versão PDF](./diagrama-de-classes.pdf)

```mermaid
classDiagram
    direction LR

    namespace EstruturaEscolar {
        class School {
            id: bigint
            name: string
            municipality: string
            region: string
        }
        class SchoolClass {
            id: bigint
            name: string
            year: int
            shift: string
        }
        class User {
            id: bigint
            name: string
            email: string
            role: string
            is_active: boolean
        }
        class Student {
            id: bigint
            name: string
            status: string
        }
        class StudentGuardian {
            relationship: string
            can_view_records: boolean
            can_receive_messages: boolean
        }
    }

    namespace AcompanhamentoPedagogico {
        class Attendance {
            date: date
            status: string
        }
        class Grade {
            date: date
            subject: string
            assessment: string
            grade: decimal
        }
        class StudentOccurrence {
            date: date
            type: string
            description: text
        }
        class Alert {
            type: string
            description: text
            is_resolved: boolean
        }
        class AlertFollowup {
            action: string
            notes: text
            contacted_at: datetime
        }
        class ClassContent {
            date: date
            subject: string
            title: string
        }
    }

    namespace Comunicacao {
        class Announcement {
            title: string
            content: text
        }
        class AnnouncementRead {
            read_at: datetime
        }
        class ChatSchedule {
            weekday: int
            starts_at: time
            ends_at: time
            is_active: boolean
        }
        class ChatConversation {
            id: bigint
        }
        class ChatMessage {
            body: text
            read_at: datetime
        }
    }

    namespace Forum {
        class ForumTopic {
            subject: string
            title: string
            body: text
            is_locked: boolean
        }
        class ForumReply {
            body: text
        }
    }

    School "0..1" -- "0..*" User : vincula
    School "0..1" -- "0..*" SchoolClass : organiza
    User "0..*" -- "0..*" SchoolClass : equipe da turma
    SchoolClass "1" -- "0..*" Student : matricula
    User "0..1" -- "0..1" Student : conta do estudante
    Student "1" -- "0..*" StudentGuardian : vincula familia
    User "1" -- "0..*" StudentGuardian : responsavel

    Student "1" -- "0..*" Attendance : frequencia
    User "1" -- "0..*" Attendance : registra
    Student "1" -- "0..*" Grade : recebe
    User "1" -- "0..*" Grade : lanca
    Student "1" -- "0..*" StudentOccurrence : recebe
    User "1" -- "0..*" StudentOccurrence : registra
    Student "1" -- "0..*" Alert : pode gerar
    Alert "1" -- "0..*" AlertFollowup : historico
    User "1" -- "0..*" AlertFollowup : registra
    SchoolClass "1" -- "0..*" ClassContent : conteudo
    User "1" -- "0..*" ClassContent : publica

    User "1" -- "0..*" Announcement : publica
    School "0..1" -- "0..*" Announcement : destino
    SchoolClass "0..1" -- "0..*" Announcement : destino
    Student "0..1" -- "0..*" Announcement : destino
    Announcement "1" -- "0..*" AnnouncementRead : leituras
    User "1" -- "0..*" AnnouncementRead : confirma
    User "1" -- "0..*" ChatSchedule : define horario
    Student "1" -- "0..*" ChatConversation : contexto
    User "1" -- "0..*" ChatConversation : responsavel
    User "1" -- "0..*" ChatConversation : equipe
    ChatConversation "1" -- "0..*" ChatMessage : mensagens
    User "1" -- "0..*" ChatMessage : envia

    User "1" -- "0..*" ForumTopic : publica
    ForumTopic "1" -- "0..*" ForumReply : respostas
    User "1" -- "0..*" ForumReply : responde

    classDef structure fill:#eef5fb,stroke:#6283a1,color:#19324d
    classDef pedagogy fill:#eff7f4,stroke:#5f8c78,color:#234a3a
    classDef communication fill:#f5f2fa,stroke:#8572a6,color:#403657
    classDef community fill:#fbf5ea,stroke:#b08b4f,color:#5b4729

    class School,SchoolClass,User,Student,StudentGuardian structure
    class Attendance,Grade,StudentOccurrence,Alert,AlertFollowup,ClassContent pedagogy
    class Announcement,AnnouncementRead,ChatSchedule,ChatConversation,ChatMessage communication
    class ForumTopic,ForumReply community
```

## Leitura do diagrama

- `StudentGuardian` representa a tabela associativa entre estudante e responsável; cada vínculo guarda o parentesco e as permissões familiares.
- Uma conta de estudante e seu cadastro escolar podem estar vinculados; a conta no cadastro é opcional.
- Comunicados podem ter um destino opcional de escola, turma ou estudante. A aplicação valida a regra de destino.
- As multiplicidades mostram as relações do domínio; regras de autorização e escopo escolar também são aplicadas pela aplicação.
- Para campos, chaves estrangeiras e restrições completas do banco, consulte o [diagrama de relacionamento](./diagrama-relacionamento.md).
