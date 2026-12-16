# Diagrama de casos de uso — Tríade Digital

Este documento foi conferido contra as rotas web/API, middleware, controllers e regras de autorização do projeto em 16/12/2026. A autorização é aplicada no servidor; esconder um link na navegação não concede nem revoga acesso.

Os diagramas abaixo agrupam casos por domínio para facilitar a leitura. A matriz e as regras seguintes detalham as permissões de cada perfil.

## Acesso e conta

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
flowchart TD
    Visitante(["Visitante"])
    Perfis(["Perfis autenticados"])

    subgraph Acesso["Acesso ao portal"]
        Publico(["Landing page, privacidade\ne termos"])
        Login(["Entrar e sair"])
        Painel(["Consultar painel\nconforme perfil e escopo"])
        PrimeiroAcesso(["Trocar senha e confirmar\naviso de privacidade\nquando exigido"])
    end

    Visitante --> Publico
    Visitante --> Login
    Perfis --> Login
    Perfis --> Painel
    Login -->|"se a troca inicial estiver pendente"| PrimeiroAcesso
    PrimeiroAcesso --> Painel
```

## Ensino, estudantes e rede escolar

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
mindmap
  root((Equipe escolar))
    Professor
      Chamada e diário pedagógico
      Boletim das turmas atribuídas
      Leitura e escrita de frequência pela API
    Coordenação
      Alertas e busca ativa
      Gestão de estudantes
      Boletim no escopo da escola
    Direção
      Gestão de estudantes
      Boletim no escopo da escola
    Secretaria
      Gestão de estudantes
      Criar turmas e associar equipe
      Boletim no escopo da escola
    Gestão
      Cadastrar escolas e organizar turmas
      Vincular turmas existentes
      Indicadores regionais e boletins
    Administrador
      Operações globais autorizadas
      Alertas, estudantes, escolas e turmas
      Gerenciar contas e senhas temporárias
```

## Comunicação, família e fórum

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
mindmap
  root((Comunicação e comunidade))
    Comunicados
      Publicar: Professor, Secretaria, Coordenação, Direção e Administrador
      Consultar e confirmar leitura: perfis autorizados
      Engajamento: Direção, Coordenação, Gestão e Administrador
    Chat institucional
      Equipe: Professor, Coordenação, Direção, Secretaria, Gestão e Administrador
      Responsável: vínculo e permissão para mensagens obrigatórios
      Equipe: configurar horários de atendimento
    Fórum
      Participar: Professor, Coordenação, Direção, Gestão, Administrador e Estudante
      Moderar: Professor, Coordenação, Direção, Gestão e Administrador
    Portal familiar e estudantil
      Responsável: estudantes vinculados e permissões familiares
      Estudante: próprio boletim e participação no fórum
```

## Escopos da API

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
flowchart LR
    subgraph Alunos["Alunos"]
        LeituraAlunos["GET · Professor, Direção,\nCoordenação, Secretaria,\nGestão e Administrador"]
        CriarExcluir["POST/DELETE · Secretaria\ne Administrador"]
        Atualizar["PUT/PATCH · Secretaria,\nDireção, Coordenação\ne Administrador"]
    end
    subgraph Frequencia["Frequência"]
        LeituraFrequencia["GET · Professor, Direção,\nCoordenação, Secretaria\ne Administrador"]
        EscritaFrequencia["POST/PUT/PATCH · Professor"]
    end
```

## Matriz resumida de permissões

| Perfil | Casos de uso centrais | Limites de autorização |
|---|---|---|
| Visitante | Landing page, termos/privacidade e login | Sem acesso a dados escolares autenticados. |
| Professor | Chamada, diário pedagógico, comunicados, chat, fórum, boletim e leitura API | Atua somente nas turmas atribuídas; publica comunicado somente para turma atribuída; não cria/edita estudantes pela API. |
| Coordenação | Alertas, busca ativa, gestão de estudantes, comunicados, engajamento, chat, fórum e leitura API | Escopo da escola vinculada; pode atualizar estudante pela API, mas não criar/excluir por esse canal. |
| Direção | Gestão de estudantes, comunicados, engajamento, chat, fórum, boletim e leitura API | Escopo da escola vinculada; sem acesso ao painel de evasão nesta versão. |
| Secretaria | Estudantes, turmas/equipe, comunicados, chat, boletim e API | Escopo da escola vinculada; pode criar/excluir estudante via API, mas não lançar frequência pela API. |
| Gestão | Escolas, turmas/equipe, indicadores regionais, consulta de comunicados, fórum, boletim e leitura API | Acesso de rede conforme a rota; API de estudantes é somente leitura; não publica comunicados. |
| Administrador | Acesso global às operações autorizadas, alertas, escolas, estudantes, relatórios, comunicados e contas | Único perfil que gerencia senhas temporárias; exclusões de escola/turma e estudantes têm regras específicas. |
| Responsável | Área da família, boletim, comunicados e chat | Apenas estudantes vinculados; boletim e mensagens dependem das permissões familiares. Não acessa o fórum. |
| Estudante | Portal estudantil, próprio boletim, comunicados e fórum | Consulta somente o próprio boletim; não acessa o chat institucional. |

## Escopos da API

- **Alunos — leitura:** Professor, Direção, Coordenação, Secretaria, Gestão e Administrador. Professores ficam restritos às turmas atribuídas; equipe escolar à escola; Gestão/Administrador têm escopo de rede.
- **Alunos — criação/exclusão:** Secretaria e Administrador. **Atualização:** Secretaria, Direção, Coordenação e Administrador.
- **Frequência — leitura:** Professor, Direção, Coordenação, Secretaria e Administrador. **Criação/atualização:** somente Professor, em turma atribuída.
- O token Sanctum autentica uma conta existente; não há um perfil genérico de cliente API que ignore as permissões por papel.

## Casos de uso condicionais e limites

- Contas com `must_change_password` precisam trocar a senha (mínimo de 12 caracteres) e confirmar o aviso de privacidade antes de continuar.
- A exclusão de estudante é bloqueada quando há frequência, alerta, nota, ocorrência, conversa, vínculo familiar ou conta do estudante associada.
- Exclusões de escola/turma são restritas a Gestão e Administrador e removem os dados escolares vinculados.
- A notificação de alerta cria uma mensagem dentro do portal; não envia WhatsApp, e-mail ou encaminhamento eletrônico ao Conselho Tutelar.
- O boletim é gerado em PDF no servidor; o relatório de busca ativa é preparado para impressão pelo navegador.
- O fórum não permite acesso à Secretaria nem a responsáveis. A moderação é permitida a Professor, Coordenação, Direção, Gestão e Administrador.
- Relatórios regionais mostram indicadores agregados e permitem exportação CSV para Gestão e Administrador.
