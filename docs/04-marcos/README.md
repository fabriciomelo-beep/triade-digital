# Entregas por marco — Tríade Digital

**Revisão documental e técnica:** 16/12/2026  
**Fonte dos prazos e critérios:** cronograma acadêmico e planejamento publicado na branch `dev`.

## Situação executiva

| Pasta local | Marco acadêmico | Prazo | Situação verificável |
|---|---|---|---|
| `marco-3.1` | Marco 1 | 02/12/2026, 19h | A equipe informa que foi entregue. O README desta pasta registra os materiais localizados, mas não contém um pacote completo de evidências nem aprovação docente. |
| `marco-3.2` | Marco 2 | 13/01/2027, 19h | O workspace local contém CRUD, migrations, API Scribe/OpenAPI e testes. Faltam o Burndown/Kanban da sprint e evidências reais de commits/PRs de todos os integrantes. O código local não está na branch pública `dev`. |
| `marco-3.3` | Marco 3 | 17/02/2027, 19h | Há módulos integrados e CI local, mas existem desvios nos critérios de aceite, não há pipeline de deploy staging/preview e o branch público ainda não contém o código local. |
| `marco-3.4` | Marco 4 | 17/03/2027, 19h | README local e manuais estão preparados. URL de produção, pitch gravado/publicado e registros individuais confirmados continuam pendentes. |

**Atenção à numeração:** as pastas `marco-3.2`, `marco-3.3` e `marco-3.4` usam a numeração interna recebida para esta organização. No cronograma acadêmico publicado no GitHub, os mesmos prazos/entregas aparecem como Marcos 2, 3 e 4, respectivamente.

## Evidência do repositório informado

Conferência da branch [`dev`](https://github.com/nettopb/triade-digital/tree/dev) em 16/12/2026:

- HEAD observado: [`547c208d88d94c5fe6fe413c957cc18d86f5f551`](https://github.com/nettopb/triade-digital/commit/547c208d88d94c5fe6fe413c957cc18d86f5f551).
- A branch contém documentação de planejamento do Marco 1; não contém a aplicação Laravel nem esta pasta `docs/04-marcos`.
- A listagem retornou 71 commits, todos atribuídos à conta `nettopb`; não há Pull Requests, workflows do GitHub Actions ou evidência publicada de contribuições dos três integrantes.
- Há quatro issues abertas, todas referentes ao Marco 1. Isso não comprova o Burndown ou a execução dos Marcos 2–4.
- O README remoto afirma que a implementação do código começará no Marco 2. Portanto, os resultados de testes e builds deste pacote são do workspace local e não podem ser atribuídos à branch remota.

Fontes oficiais: [README remoto](https://github.com/nettopb/triade-digital/blob/dev/README.md), [cronograma](https://github.com/nettopb/triade-digital/blob/dev/docs/cronograma-encontros.md), [histórias e sprints](https://github.com/nettopb/triade-digital/blob/dev/docs/historias-usuario-sprints.md) e [requisitos/critério de aceite](https://github.com/nettopb/triade-digital/blob/dev/docs/requisitos-iniciais.md).

## Marco 3.1 — informado como entregue

- [Índice dos materiais localizados](./marco-3.1/README.md)
- [Diagramas](../02-diagramas/)
- [Prompt de protótipo Figma](../06-figma/prompt-prototipo.md)

A entrega é tratada como concluída conforme a orientação da equipe; a pasta não arquiva comprovante de submissão ou aprovação.

## Marco 3.2 — CRUD, banco, API e métricas

- [Relatório da sprint](./marco-3.2/relatorio-sprint.md) · [PDF](./marco-3.2/relatorio-sprint.pdf)
- [Documentação da API](./marco-3.2/documentacao-api.md) · [PDF](./marco-3.2/documentacao-api.pdf)
- [Validação do CRUD e testes](./marco-3.2/validacao-crud-testes.md) · [PDF](./marco-3.2/validacao-crud-testes.pdf)

Resultado reproduzido em 16/12/2026: suíte completa **66 testes/611 assertions**, API **13/75**. O critério acadêmico de Burndown/Kanban e evidências de commits/PRs de todos os membros permanece pendente.

## Marco 3.3 — integração, regras, deploy e aceitação

- [Checklist de entrega](./marco-3.3/checklist-entrega.md) · [PDF](./marco-3.3/checklist-entrega.pdf)
- [Relatório da sprint](./marco-3.3/relatorio-sprint-3.3.md) · [PDF](./marco-3.3/relatorio-sprint-3.3.pdf)
- [Pipeline de CI e preparação para deploy](./marco-3.3/pipeline-deploy.md) · [PDF](./marco-3.3/pipeline-deploy.pdf)
- [Testes de aceitação e matriz CA01–CA12](./marco-3.3/testes-de-aceitacao.md) · [PDF](./marco-3.3/testes-de-aceitacao.pdf)

Resultado reproduzido em 16/12/2026: seleção chamada/alertas **9 testes/60 assertions**. O workflow local faz CI e build de imagem, não deploy. As lacunas de aceite estão discriminadas na matriz.

## Marco 3.4 — produção, pitch e documentação final

- [Checklist final](./marco-3.4/checklist-entrega-final.md) · [PDF](./marco-3.4/checklist-entrega-final.pdf)
- [Relatório final](./marco-3.4/relatorio-final.md) · [PDF](./marco-3.4/relatorio-final.pdf)
- [Modelo de contribuições](./marco-3.4/contribuicoes-equipe.md) · [PDF](./marco-3.4/contribuicoes-equipe.pdf)
- [Roteiro do pitch de 3–5 minutos](./marco-3.4/roteiro-video.md) · [PDF](./marco-3.4/roteiro-video.pdf)
- [Manuais](../05-manuais/) · [README do projeto](../../README.md)

O roteiro não equivale a vídeo gravado. Produção, URL operacional, smoke tests públicos, publicação do pitch e confirmação individual de horas/contribuições ainda dependem da equipe.

## Cronograma

- [Versão Markdown](./cronograma.md)
- [Versão PDF](./cronograma.pdf)

Os PDFs devem ser regenerados após qualquer edição dos Markdown. Resultados locais, dados de planejamento, contribuições e evidências externas devem ser identificados separadamente; nenhum valor foi estimado ou apresentado como confirmado sem evidência.
