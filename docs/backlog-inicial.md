# Backlog inicial — Projeto 10

## Organização da equipe

**Grupo:** Paulo Bezerra Netto, Fabrício Melo e Hailton.


A visão do produto deve contemplar as funcionalidades da descrição-base. A priorização abaixo organiza as entregas acadêmicas, mas não elimina funcionalidades do escopo pretendido.

## Marco 1 — 02/12/2026 às 19h

- [x] Consolidar problema, público-alvo e visão do produto.
- [x] Revisar requisitos funcionais e não funcionais.
- [ ] Validar matriz de permissões e regras de negócio.
- [x] Registrar e revisar ADR de arquitetura.
- [x] Elaborar e revisar wireframes de baixa fidelidade para os módulos previstos.
- [x] Organizar backlog e quadro Kanban.
- [x] Definir entidades, relacionamentos e modelo conceitual do banco.
- [ ] Revisar documentação e preparar apresentação.

### Artefatos do Marco 1

- [Requisitos do sistema](requisitos-iniciais.md)
- [Matriz de permissões](matriz-permissoes.md)
- [ADR-001 — Arquitetura](ADR-001-arquitetura.md)
- [Wireframes de baixa fidelidade](wireframes-baixa-fidelidade.md)
- [Modelo inicial de dados](modelo-dados-inicial.md)
- [Kanban do Marco 1](kanban-marco-1.md)
- [Cronograma de encontros e marcos](cronograma-encontros.md)

**Posição em 02/12/2026:** documentação elaborada; validação de regras e apresentação ainda pendentes. A conclusão dos itens documentais não representa implementação ou aprovação docente.

- [x] Mapear histórias por sprint e estimar Story Points (proposta).
- [x] Documentar CONTRIBUTING e GitFlow adaptado.
- [x] Complementar ADR com C4 simplificado e wireframes com personas/cenários.
- [ ] Validar estimativas, capacidade, configuração efetiva do GitFlow e quadro Kanban.

[Histórias e sprints](historias-usuario-sprints.md)

## Marco 2 — 13/01/2027 às 19h

- [ ] Criar estrutura MVC em PHP.
- [ ] Configurar conexão MySQL via PDO e criar migrations e seeds reproduzíveis.
- [ ] Implementar primeiro CRUD funcional, priorizando autenticação, autorização e cadastros necessários.
- [ ] Implementar primeira versão do diário de classe e frequência.
- [ ] Entregar documentação funcional da API (Postman/Bruno ou Swagger OpenAPI).
- [ ] Produzir relatório Burndown/Kanban com evidências reais de commits e Pull Requests de todos os integrantes.

## Marco 3 — 17/02/2027 às 19h

- [ ] Integrar módulos priorizados: diário de classe (frequência, notas, conteúdos e ocorrências), comunicados com confirmação de leitura e painel de evasão.
- [ ] Implementar regras de justificativa, correção e transferência de turma.
- [ ] Implementar autorização por perfil e escopo de escola/turma.
- [ ] Implementar relatórios e controles de dados agregados/anonimizados.
- [ ] Avançar nos módulos de chat, fórum e boletim PDF conforme priorização e capacidade.
- [ ] Configurar pipeline automático de publicação em staging/preview.
- [ ] Executar testes e entregar checklist de critérios de aceite das histórias do MVP, incluindo acesso indevido.

## Marco 4 — 17/03/2027 às 19h

- [ ] Publicar aplicação em nuvem com URL pública operacional, sem erros impeditivos.
- [ ] Gravar vídeo/pitch de 3 a 5 minutos: problema (BRD), solução, demonstração ao vivo e impacto comunitário.
- [ ] Elaborar manual de instalação e manual do usuário.
- [ ] Completar README com instruções de instalação e execução e consolidar documentação técnica.
- [ ] Elaborar relatório individual de atividades extensionistas, atestando horas e contribuições reais de cada aluno.

## Fluxo Kanban

A fazer → Em andamento → Em revisão/teste → Concluído.

## Critérios gerais de conclusão

Uma tarefa só será considerada concluída quando estiver implementada ou produzida, revisada/testada no escopo previsto e documentada quando necessário. Decisões ainda não confirmadas devem permanecer registradas como pendências, sem serem tratadas como requisitos definitivos.

## Organização do Git

- `main`: versão estável.
- `dev`: integração do desenvolvimento.
- Branches curtas `feature/nome-da-funcionalidade` para funcionalidades futuras.
