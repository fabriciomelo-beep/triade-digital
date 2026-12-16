# Entregas por marco — Tríade Digital

**Revisão documental e técnica:** 16/12/2026  
**Fonte dos prazos e critérios:** cronograma acadêmico e planejamento publicado na branch `dev`.

## Situação executiva

| Pasta local | Marco acadêmico | Prazo | Situação verificável |
|---|---|---|---|
| `marco-3.1` | Marco 1 | 02/12/2026, 19h | A equipe informa que foi entregue. O README desta pasta registra os materiais localizados, mas não contém um pacote completo de evidências nem aprovação docente. |
| `marco-3.2` | Marco 2 | 13/01/2027, 19h | CRUD, migrations, API Scribe/OpenAPI e testes estão publicados no fork público. Faltam Burndown/Kanban com dados reais e evidências válidas de contribuição de todos os integrantes. |
| `marco-3.3` | Marco 3 | 17/02/2027, 19h | Código e CI estão publicados; a execução [Actions #2](https://github.com/fabriciomelo-beep/triade-digital/actions/runs/49864599065) passou. Permanecem pendentes o deploy staging/preview e lacunas de aceite documentadas. |
| `marco-3.4` | Marco 4 | 17/03/2027, 19h | README e manuais estão no fork. URL de produção, pitch gravado/publicado e registros individuais confirmados continuam pendentes. |

**Atenção à numeração:** as pastas `marco-3.2`, `marco-3.3` e `marco-3.4` usam a numeração interna recebida para esta organização. No cronograma acadêmico publicado no GitHub, os mesmos prazos/entregas aparecem como Marcos 2, 3 e 4, respectivamente.

## Evidência dos repositórios

O repositório original [`nettopb/triade-digital`](https://github.com/nettopb/triade-digital/tree/dev) permanece na revisão de planejamento observada em 16/12/2026:

- HEAD observado: [`547c208d88d94c5fe6fe413c957cc18d86f5f551`](https://github.com/nettopb/triade-digital/commit/547c208d88d94c5fe6fe413c957cc18d86f5f551).
- A branch original contém documentos de planejamento; não contém a aplicação Laravel nem esta pasta `docs/04-marcos`.
- O histórico original tinha 71 commits atribuídos a `nettopb`; esse dado não comprova contribuições dos três integrantes.
- Há quatro issues abertas, todas referentes ao Marco 1. Isso não comprova o Burndown ou a execução dos Marcos 2–4.
- O README original afirma que a implementação começará no Marco 2.

A aplicação local e os documentos foram publicados no fork público [`fabriciomelo-beep/triade-digital`, branch `dev`](https://github.com/fabriciomelo-beep/triade-digital/tree/dev), preservando o histórico original. O branch está três commits à frente de `upstream/dev`. A execução [GitHub Actions CI #2](https://github.com/fabriciomelo-beep/triade-digital/actions/runs/49864599065) terminou com sucesso para o commit [`3ee93dc`](https://github.com/fabriciomelo-beep/triade-digital/commit/3ee93dc4e5a66d77b9fc13081ab84db1f478c3cf). O workflow valida testes e builds; **não executa deploy**. O fork ainda não tem Pull Requests.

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

Resultado reproduzido em 16/12/2026: suíte completa **66 testes/611 assertions**, API **13/75**. O critério acadêmico de Burndown/Kanban e evidências válidas de contribuição de todos os membros permanece pendente.

## Marco 3.3 — integração, regras, deploy e aceitação

- [Checklist de entrega](./marco-3.3/checklist-entrega.md) · [PDF](./marco-3.3/checklist-entrega.pdf)
- [Relatório da sprint](./marco-3.3/relatorio-sprint-3.3.md) · [PDF](./marco-3.3/relatorio-sprint-3.3.pdf)
- [Pipeline de CI e preparação para deploy](./marco-3.3/pipeline-deploy.md) · [PDF](./marco-3.3/pipeline-deploy.pdf)
- [Testes de aceitação e matriz CA01–CA12](./marco-3.3/testes-de-aceitacao.md) · [PDF](./marco-3.3/testes-de-aceitacao.pdf)

Resultado reproduzido em 16/12/2026: seleção chamada/alertas **9 testes/60 assertions**. O workflow publicado no fork concluiu testes, build de assets e imagem Docker com sucesso na [execução #2](https://github.com/fabriciomelo-beep/triade-digital/actions/runs/49864599065). Isso é CI, não deploy. As lacunas de aceite estão discriminadas na matriz.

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
