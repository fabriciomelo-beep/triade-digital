# Cronograma e critérios de entrega

**Revisão do estado local e remoto:** 16/12/2026  
**Horários:** conforme o cronograma informado pela equipe.

| Pasta local / marco acadêmico | Prazo | Critérios oficiais | Situação comprovada e pendências |
|---|---|---|---|
| `marco-3.1` / Marco 1 | Entregue pela equipe; prazo 02/12/2026, 19h | Backlog/Kanban, README/CONTRIBUTING/GitFlow, ADR/C4 simplificado e wireframes ligados a personas e cenários. | A equipe informa que foi entregue. O índice local relaciona materiais, mas o repositório público registra pendências de validação docente e não contém comprovante de submissão. |
| `marco-3.2` / Marco 2 | 13/01/2027, 19h | CRUD executável, migrations/seeds, documentação funcional da API e relatório de Burndown/Kanban com evidências reais de commits e PRs de todos os integrantes. | Código, migrations e Scribe/OpenAPI estão publicados no fork; em 16/12: API 13/75, suíte completa 66/611 e migrations locais listadas como `Ran`. Burndown/Kanban e evidências válidas por integrante continuam pendentes. |
| `marco-3.3` / Marco 3 | 17/02/2027, 19h | Aplicação integrada e regras avançadas, pipeline automático de deploy staging/preview e relatório de testes com checklist dos critérios de aceite do MVP. | Aplicação e CI estão no fork. A [execução Actions #2](https://github.com/fabriciomelo-beep/triade-digital/actions/runs/49864599065) passou; a seleção de chamada/alertas local passou 9/60. O CI não faz deploy. Desvios CA02, CA04, CA08, CA09, CA11, CA12 e lacunas em outros critérios permanecem. |
| `marco-3.4` / Marco 4 | 17/03/2027, 19h | URL pública em produção; pitch de 3–5 minutos cobrindo BRD/problema, solução, demonstração e impacto; README/manual de instalação e uso; relatório individual de atividades extensionistas, horas e contribuições. | Código, README e manuais estão publicados no fork; ainda não há URL de produção, vídeo publicado, smoke test público nem horas/atividades individuais confirmadas. O roteiro não substitui a gravação. |

## Evidência do repositório

O repositório original [`nettopb/triade-digital`](https://github.com/nettopb/triade-digital/tree/dev) permanece no commit `547c208d88d94c5fe6fe413c957cc18d86f5f551`, com planejamento e sem a aplicação. O código e os documentos estão publicados no fork [`fabriciomelo-beep/triade-digital`, branch `dev`](https://github.com/fabriciomelo-beep/triade-digital/tree/dev), três commits à frente do upstream. A [execução CI #2](https://github.com/fabriciomelo-beep/triade-digital/actions/runs/49864599065) terminou com sucesso; ela valida testes/build, não deploy. O fork não tem Pull Requests.

## Validações reproduzidas no workspace local

| Validação em 16/12/2026 | Resultado | Comando |
|---|---:|---|
| Suíte completa | 66 testes aprovados, 611 assertions | `php artisan test` |
| API | 13 testes aprovados, 75 assertions | `php artisan test tests\Feature\ApiAccessTest.php` |
| Seleção de aceitação de chamada/alertas | 9 testes aprovados, 60 assertions | Comando completo em [relatório da sprint 3.3](./marco-3.3/relatorio-sprint-3.3.md) |
| Build dos assets | Concluído | `npm run build` |
| Migrations do banco local | Todas as 9 listadas como `Ran` | `php artisan migrate:status` |

Os testes utilizam a configuração automatizada do projeto e não constituem validação de produção. Os resultados da API e da seleção de aceitação fazem parte da suíte completa; não devem ser somados novamente.

## Próximos passos exigidos para entrega

1. Confirmar com a instituição se o fork é o repositório de entrega aceito; se for exigido o repositório original, abrir PR após aprovação da equipe.
2. Anexar o quadro Kanban/Burndown e evidências autênticas das atividades de cada pessoa; não converter Story Points estimados em velocidade ou horas.
3. Decidir com a equipe/PO os desvios e critérios pendentes de aceite documentados no relatório do Marco 3.
4. Definir provedor e configurar/testar deploy automático em staging/preview e, depois, produção.
5. Gravar e publicar o pitch de 3–5 minutos; obter a URL operacional e executar smoke tests.
6. Obter registros reais, validados individualmente, das atividades extensionistas e horas.

Não foram inventados URLs, execuções remotas, métricas de sprint, contribuições, aprovações ou resultados de produção.
