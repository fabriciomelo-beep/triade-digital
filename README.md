# Tríade Digital

## Projeto 10 — Plataforma Unificada de Acompanhamento Escolar

Portal acadêmico para apoiar o acompanhamento escolar. A aplicação reúne diário de classe, frequência, alertas, comunicados, comunicação institucional e informações para os diferentes perfis da comunidade escolar.

## Objetivo e escopo

O sistema oferece:

- autenticação web e API com autorização por perfil, escola e turma;
- cadastro e gestão de estudantes, escolas, turmas e vínculos familiares;
- chamada de frequência pela interface web e API;
- alertas de acompanhamento baseados nas três datas mais recentes com chamada registrada;
- comunicados segmentados com confirmação de leitura;
- diário de conteúdos, notas e ocorrências;
- chat institucional, fórum de estudos, área da família, indicadores regionais e documentos escolares em PDF.

O escopo inicial também contempla autenticação, cadastros, frequência, comunicados, painel e relatórios. Notificações push e integrações externas não fazem parte do MVP inicial. Os perfis previstos incluem professor, coordenação, direção, secretaria, gestão, responsáveis e alunos; os limites aplicados estão descritos no [manual do usuário](docs/05-manuais/manual-usuario.md).

## Tecnologias

- PHP 8.2+ e Laravel 12
- MySQL 8.4 no Docker e MySQL do XAMPP no ambiente local documentado
- Laravel Sanctum, Blade, Bootstrap 5, JavaScript e Vite
- Scribe e OpenAPI para documentação da API
- PHPUnit, Docker e GitHub Actions

## Equipe e marcos acadêmicos

**Grupo:** Paulo Bezerra Netto, Fabrício Melo e Hailton.

| Marco | Prazo | Entrega prevista |
|---|---|---|
| 1 | 02/12/2026, 19h | Backlog e Kanban, histórias com Story Points, CONTRIBUTING/GitFlow, ADR, C4 simplificado e wireframes ligados a personas e cenários. |
| 2 | 13/01/2027, 19h | CRUD executável, migrations e seeds, documentação funcional da API e relatório Burndown/Kanban com evidências reais. |
| 3 | 17/02/2027, 19h | Aplicação integrada, regras avançadas, pipeline automático de deploy staging/preview e relatório de testes de aceitação. |
| 4 | 17/03/2027, 19h | URL pública em produção, pitch de 3–5 minutos, manuais e relatório individual de horas e contribuições. |

O planejamento original permanece disponível em [cronograma](docs/cronograma-encontros.md), [backlog](docs/backlog-inicial.md), [Kanban do Marco 1](docs/kanban-marco-1.md), [histórias e sprints](docs/historias-usuario-sprints.md), [requisitos](docs/requisitos-iniciais.md), [ADR](docs/ADR-001-arquitetura.md) e [CONTRIBUTING](CONTRIBUTING.md).

## Executar localmente

Requisitos: PHP 8.2+, Composer 2, Node.js 22, npm e MySQL. O passo a passo está no [manual de instalação](docs/05-manuais/manual-instalacao.md).

No PowerShell, na pasta do projeto:

```powershell
composer install
npm ci
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

Configure `.env` com `APP_ENV=local`, `APP_DEBUG=true` e os dados do banco local. Depois:

```powershell
php artisan key:generate
php artisan config:clear
php artisan migrate --seed
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

A aplicação fica em `http://127.0.0.1:8000`. Contas de demonstração e dados sintéticos estão descritos no [manual do usuário](docs/05-manuais/manual-usuario.md). Não use credenciais de demonstração nem dados reais de estudantes em ambientes compartilhados ou em produção.

## Testes e documentação da API

```powershell
php artisan test
php artisan test tests\Feature\ApiAccessTest.php
npm run build
```

Com a aplicação em execução, a documentação interativa fica em `/docs` e a especificação OpenAPI em `/docs.openapi`.

## Documentação

- [Índice e situação dos marcos](docs/04-marcos/README.md)
- [Manual de instalação](docs/05-manuais/manual-instalacao.md) e [manual do usuário](docs/05-manuais/manual-usuario.md)
- [Diagramas](docs/02-diagramas/)
- [Prompt de protótipo Figma](docs/06-figma/prompt-prototipo.md)

## Estado da entrega

Em 16/12/2026, a aplicação local passou em 66 testes (611 assertions), incluindo 13 testes de API (75 assertions) e 9 testes de aceitação (60 assertions); o build de produção do Vite também foi concluído. Esses resultados verificam o workspace local, não uma publicação em produção.

O fork público [fabriciomelo-beep/triade-digital](https://github.com/fabriciomelo-beep/triade-digital/tree/dev) contém a aplicação e a documentação na branch `dev`, preservando o histórico original e estando três commits à frente de `upstream/dev` (`547c208d88d94c5fe6fe413c957cc18d86f5f551`). A execução [CI #2](https://github.com/fabriciomelo-beep/triade-digital/actions/runs/49864599065) para o commit [`3ee93dc`](https://github.com/fabriciomelo-beep/triade-digital/commit/3ee93dc4e5a66d77b9fc13081ab84db1f478c3cf) terminou com sucesso: testes, build Vite e build Docker. Essa evidência comprova CI e build, não deploy.

Continuam pendentes a configuração de deploy staging/preview e produção, a URL pública operacional, a gravação e publicação do pitch de 3–5 minutos e os registros reais de horas/contribuições individuais. O índice de [docs/04-marcos](docs/04-marcos/README.md) separa evidências verificadas de itens que dependem da equipe.
