# Cronograma e critérios de entrega

**Revisão do estado local e remoto:** 16/12/2026  
**Horários:** conforme o cronograma informado pela equipe.

| Pasta local / marco acadêmico | Prazo | Critérios oficiais | Situação comprovada e pendências |
|---|---|---|---|
| `marco-3.1` / Marco 1 | Entregue pela equipe; prazo 02/12/2026, 19h | Backlog/Kanban, README/CONTRIBUTING/GitFlow, ADR/C4 simplificado e wireframes ligados a personas e cenários. | A equipe informa que foi entregue. O índice local relaciona materiais, mas o repositório público registra pendências de validação docente e não contém comprovante de submissão. |
| `marco-3.2` / Marco 2 | 13/01/2027, 19h | CRUD executável, migrations/seeds, documentação funcional da API e relatório de Burndown/Kanban com evidências reais de commits e PRs de todos os integrantes. | No workspace local existem CRUD, migrations, Scribe/OpenAPI e testes. Em 16/12: API 13/75, suíte completa 66/611; migrations locais listadas como `Ran`. Burndown/Kanban e evidências por integrante não foram localizados. O branch `dev` não contém a aplicação. |
| `marco-3.3` / Marco 3 | 17/02/2027, 19h | Aplicação integrada e regras avançadas, pipeline automático de deploy staging/preview e relatório de testes com checklist dos critérios de aceite do MVP. | Módulos locais estão integrados; seleção de chamada/alertas 9/60. Foram identificados desvios nos critérios CA02, CA04, CA08, CA09, CA11 e CA12 e lacunas de cobertura em outros critérios. O workflow local faz CI/build, não deploy; o branch remoto não contém workflow. |
| `marco-3.4` / Marco 4 | 17/03/2027, 19h | URL pública em produção; pitch de 3–5 minutos cobrindo BRD/problema, solução, demonstração e impacto; README/manual de instalação e uso; relatório individual de atividades extensionistas, horas e contribuições. | README e manuais locais preparados. Não há URL pública, vídeo publicado, smoke test de produção nem horas/atividades confirmadas. O roteiro completo está preparado, mas não substitui a gravação. |

## Evidência do repositório

O branch [`dev`](https://github.com/nettopb/triade-digital/tree/dev) foi conferido em 16/12/2026 no commit `547c208d88d94c5fe6fe413c957cc18d86f5f551`. O histórico retornado contém 71 commits atribuídos a `nettopb`, nenhum Pull Request e nenhum workflow do GitHub Actions. O README remoto diz que a implementação começa no Marco 2. Assim, os testes, migrations e o CI descritos aqui são evidência do workspace local, não do branch remoto.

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

1. Publicar o código e os documentos locais no repositório oficial, preservando histórico real de cada integrante.
2. Anexar o quadro Kanban/Burndown e os commits/PRs correspondentes às atividades de cada pessoa; não converter Story Points estimados em velocidade ou horas.
3. Decidir com a equipe os desvios e critérios pendentes de aceite documentados no relatório do Marco 3.
4. Definir o provedor e configurar/testar o deploy automático em staging/preview e, depois, produção.
5. Gravar e publicar o pitch de 3–5 minutos; obter a URL operacional e executar smoke tests.
6. Obter registros reais, validados individualmente, das atividades extensionistas e horas.

Não foram inventados URLs, execuções remotas, métricas de sprint, contribuições, aprovações ou resultados de produção.
