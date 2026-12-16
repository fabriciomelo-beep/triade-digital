# Marco 3.3 (Marco acadêmico 3) — checklist de integração e aceitação

**Prazo:** 17/02/2027, às 19h  
**Revisão do estado local e remoto:** 16/12/2026

Legenda: **[x]** implementado e coberto por teste localizado; **[~]** parcial, divergente ou cobertura incompleta; **[ ]** pendente/não comprovado.

## Regras acadêmicas e dados

- [x] Chamada web do professor lista alunos ativos como presentes e salva frequência de turma atribuída.
- [x] Unicidade de frequência por estudante/data; correção do próprio professor coberta na API e na chamada web.
- [~] Alerta após três chamadas com ausência: o código considera as três datas mais recentes com registro, não um calendário de dias letivos; confirmar se isso satisfaz “3 faltas consecutivas”.
- [ ] Correção de frequência pela Coordenação, sem permissão para lançamento inicial, com auditoria de valor anterior/novo, usuário e data/hora.
- [ ] Justificativa com descrição, duração em dias corridos e aplicação somente a dias letivos.
- [ ] Transferência entre turmas preservando o histórico de frequência associado à turma/período anterior.
- [~] Relatórios agregados e supressão de grupos pequenos têm testes; concluir a validação de todas as telas/exportações para os critérios de Gestão.

## Comunicados, chat e fórum

- [x] Comunicados com escopo de público e confirmação de leitura idempotente possuem testes.
- [~] Chat tem agenda configurável por integrante da equipe; o requisito oficial pede janelas fixas para a escola inteira e resposta automática fora delas.
- [~] Fórum permite criar tópicos, respostas e exclusão por autor/moderador; faltam convites restritos, controles completos de moderação e auditoria exigidos.
- [ ] Comparar todos os fluxos com os critérios oficiais e validar as lacunas restantes com o PO/docente.

## Relatório de aceitação

- [x] Matriz de critérios oficiais CA01–CA12 e referências de testes em [testes de aceitação](./testes-de-aceitacao.md).
- [x] Seleção de chamada/alertas executada em 16/12/2026: 9 testes aprovados, 60 assertions.
- [x] Suíte completa executada em 16/12/2026: 66 testes aprovados, 611 assertions.
- [x] Execução remota de CI arquivada: [GitHub Actions #2](https://github.com/fabriciomelo-beep/triade-digital/actions/runs/49864599065), concluída com sucesso.
- [ ] Aprovação formal do PO/docente ainda não foi arquivada.

## Pipeline

- [x] Workflow de CI publicado no fork; [execução #2](https://github.com/fabriciomelo-beep/triade-digital/actions/runs/49864599065) aprovou testes, assets e imagem Docker em `push`.
- [x] Docker Compose documentado para execução local; migrations são executadas explicitamente.
- [ ] Configurar pipeline automático de publicação em staging/preview.
- [ ] Definir provedor, domínio, segredos, migrations, smoke test e rollback.
- [x] Registrar execução remota real de CI (link acima); isso não comprova deploy.

## Situação da entrega

O fork público contém a aplicação e o workflow; a execução CI #2 está verde. A entrega acadêmica **não está completa**: há desvios e lacunas de aceite, não existe deploy staging/preview e as métricas/evidências colaborativas estão pendentes. O CI comprova testes e builds, não publicação remota.

Consulte [relatório da sprint](./relatorio-sprint-3.3.md), [matriz de aceitação](./testes-de-aceitacao.md) e [pipeline de CI e preparação para deploy](./pipeline-deploy.md).
