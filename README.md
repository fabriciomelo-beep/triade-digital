# Tríade Digital

Portal web acadêmico para apoiar o acompanhamento escolar, reunindo diário de classe, frequência, alertas, comunicados e comunicação institucional.

## Visão geral

O sistema oferece:

- autenticação web e API com autorização por perfil, escola e turma;
- cadastro e gestão de estudantes, escolas, turmas e vínculos familiares;
- chamada de frequência pela interface web e API;
- alertas de acompanhamento baseados nas três datas mais recentes com chamada registrada;
- comunicados segmentados com confirmação de leitura;
- diário de conteúdos, notas e ocorrências;
- chat institucional, fórum de estudos e área da família;
- indicadores regionais e documentos escolares em PDF.

Os perfis e limites de acesso são descritos no [manual do usuário](docs/05-manuais/manual-usuario.md). O sistema é um projeto acadêmico e ainda não está publicado em produção.

## Tecnologias

- PHP 8.2+ e Laravel 12
- MySQL 8.4 no ambiente Docker; MySQL do XAMPP no ambiente local documentado
- Laravel Sanctum para tokens da API
- Blade, Bootstrap 5, JavaScript e Vite
- Scribe e OpenAPI para documentação da API
- PHPUnit, Docker e GitHub Actions

## Executar localmente

Requisitos: PHP 8.2+, Composer 2, Node.js 22, npm e MySQL. O guia detalhado está em [docs/05-manuais/manual-instalacao.md](docs/05-manuais/manual-instalacao.md).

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

A aplicação fica em `http://127.0.0.1:8000`. As contas de demonstração e o seeder opcional com dados sintéticos estão descritos no [manual do usuário](docs/05-manuais/manual-usuario.md). Não use credenciais de demonstração em ambientes compartilhados ou em produção.

## Testes e documentação da API

```powershell
php artisan test
php artisan test tests\Feature\ApiAccessTest.php
npm run build
```

Com a aplicação em execução, a documentação interativa fica em `/docs` e a especificação OpenAPI em `/docs.openapi`.

## Documentação do projeto

- [Índice e situação dos marcos](docs/04-marcos/README.md)
- [Manual de instalação](docs/05-manuais/manual-instalacao.md)
- [Manual do usuário](docs/05-manuais/manual-usuario.md)
- [Diagramas](docs/02-diagramas/)
- [Prompt de protótipo Figma](docs/06-figma/prompt-prototipo.md)

## Estado da entrega

Em 16/12/2026, a aplicação local passou em 66 testes (611 assertions), a seleção de testes de aceitação em 9 testes (60 assertions), os testes de API em 13 testes (75 assertions) e o build de produção do Vite. Esses resultados verificam o workspace local, não uma publicação em produção.

**Divergência de publicação:** a branch `dev` do repositório informado foi conferida em 16/12/2026 no commit `547c208d88d94c5fe6fe413c957cc18d86f5f551`. Ela ainda contém documentos de planejamento do Marco 1; não inclui esta aplicação, `docs/04-marcos` ou workflows do GitHub Actions. A branch também não apresenta Pull Requests. A aplicação e os documentos locais precisam ser publicados no repositório antes de serem considerados evidência remota de entrega.

Continuam pendentes a configuração de deploy staging/preview e produção, a URL pública operacional, a gravação e publicação do pitch de 3–5 minutos e os registros reais de horas/contribuições individuais. O índice de [docs/04-marcos](docs/04-marcos/README.md) separa evidências verificadas de itens que dependem da equipe.
