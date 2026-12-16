# Kanban — Marco 1

**Projeto:** Tríade Digital  
**Grupo:** Paulo Bezerra Netto, Fabrício Melo e Hailton.
**Prazo do marco:** 02/12/2026, às 19h  
**Branch de trabalho:** `dev`

## Fluxo

`A fazer` → `Em andamento` → `Em revisão/teste` → `Concluído`

A equipe deverá limitar o trabalho em andamento para manter o fluxo previsível, evitando excesso de tarefas simultâneas.

## Quadro atualizado — 02/12/2026

| ID | Tarefa | Prioridade | Estimativa | Estado atual |
|---|---|---:|---:|---|
| M1-01 | Revisar escopo e delimitar MVP | Alta | 1 h | Concluído |
| M1-02 | Detalhar requisitos funcionais e não funcionais | Alta | 2 h | Concluído |
| M1-03 | Validar regras de negócio pendentes | Alta | 2 h | Em revisão/teste |
| M1-04 | Revisar ADR-001 e justificativa tecnológica | Alta | 1 h | Concluído |
| M1-05 | Elaborar wireframes de baixa fidelidade | Alta | 3 h | Concluído |
| M1-06 | Elaborar modelo entidade-relacionamento | Alta | 2 h | Concluído |
| M1-07 | Organizar backlog priorizado e critérios de aceite | Alta | 1 h | Concluído |
| M1-08 | Organizar repositório, branches e documentação | Média | 1 h | Concluído |
| M1-09 | Revisar pacote de entrega e preparar apresentação | Alta | 2 h | Em andamento |

**Estimativa inicial total:** 15 horas. Estimativas são referência de planejamento, não compromisso de duração exata.

## Critérios de conclusão do Marco 1

- [x] Escopo do MVP documentado e funcionalidades fora do MVP identificadas.
- [x] Requisitos funcionais e não funcionais identificados e rastreáveis.
- [x] Regras ainda não confirmadas registradas como pendências, sem decisões inventadas.
- [x] ADR-001 documenta arquitetura proposta, alternativas e consequências.
- [x] Wireframes cobrem os principais fluxos do MVP.
- [x] Modelo ER inicial documenta entidades, relacionamentos e restrições propostas.
- [x] Backlog priorizado com tarefas pequenas e critérios de aceite.
- [x] Repositório possui documentação versionada e branches `main` e `dev`.
- [ ] Apresentação do marco preparada.

## Política de trabalho com Git

- `main`: versão estável; não desenvolver diretamente nela.
- `dev`: integração do desenvolvimento.
- Para funcionalidades futuras, criar branches curtas a partir de `dev`, por exemplo `feature/cadastro-alunos`.
- Commits pequenos, com mensagens objetivas.
- Revisar/testar antes de integrar em `dev`; promover para `main` somente versões estáveis.

## Métricas simples

Ao final de cada ciclo, registrar:
- Itens concluídos.
- Itens iniciados e não concluídos.
- Estimativa versus esforço realizado.
- Impedimentos e decisões pendentes.

Registrar métricas do fluxo da equipe com cautela; um único ciclo ainda não permite estabelecer uma velocidade estável.


**Balanço anterior à ampliação dos critérios em 02/12/2026:** 7 itens documentais concluídos, 1 em revisão e 1 em andamento. Conclusão documental não equivale à homologação docente. Esforço real não registrado. O quadro é mantido em Markdown; não há confirmação de quadro interativo no GitHub Projects.

## Adequação aos critérios detalhados

| ID | Tarefa adicional | Estado |
|---|---|---|
| M1-10 | Histórias por sprint e Story Points | Em revisão/teste |
| M1-11 | CONTRIBUTING e política GitFlow | Concluído (documentação) |
| M1-12 | Diagrama C4 simplificado | Em revisão/teste |
| M1-13 | Personas e cenários vinculados aos wireframes | Em revisão/teste |
| M1-14 | Validar quadro Kanban e configuração efetiva do GitFlow | A fazer |

[Histórias de usuário por sprint](historias-usuario-sprints.md). O quadro anterior não representa percentual de atendimento dos novos critérios. Proteções de branch, quadro interativo e homologação não confirmados.
