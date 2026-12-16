# Pipeline de CI e preparação para deploy

**Revisado em:** 16/12/2026  
**Status:** CI publicado no fork e execução #2 aprovada; publicação automática em staging/preview e produção não está configurada.

## 1. Arquitetura local com Docker

O [Dockerfile](../../../Dockerfile) usa build em múltiplos estágios:

1. Instala dependências PHP de produção com Composer.
2. Instala dependências JavaScript com Node.js 22 e compila os assets com Vite.
3. Monta a aplicação em PHP 8.3 com Apache e extensões necessárias.

O [Docker Compose](../../../docker-compose.yml) define:

| Serviço | Responsabilidade | Porta publicada |
|---|---|---|
| `app` | Aplicação Laravel servida pelo Apache. | `8080:80` |
| `db` | MySQL 8.4 com healthcheck. | `3307:3306` |

A porta 3307 evita conflito com instalações locais do MySQL na porta 3306. Volumes nomeados mantêm dados do banco e arquivos persistentes da aplicação.

Para executar localmente, copie `.env.docker.example` para `.env.docker`, preencha os valores locais e rode:

```powershell
docker compose --env-file .env.docker up --build -d
docker compose --env-file .env.docker exec app php artisan migrate --force
```

Aplicação local: `http://localhost:8080`. As migrations são executadas explicitamente pelo segundo comando; não são aplicadas automaticamente na inicialização.

**Segurança:** não versionar `.env.docker` com valores reais nem incluir chaves, senhas ou tokens em logs e capturas.

## 2. Integração contínua configurada

O workflow [`.github/workflows/ci.yml`](../../../.github/workflows/ci.yml) está publicado na branch `dev` do fork e é acionado por `push` e `pull_request`. A [execução GitHub Actions CI #2](https://github.com/fabriciomelo-beep/triade-digital/actions/runs/49864599065), no commit [`3ee93dc`](https://github.com/fabriciomelo-beep/triade-digital/commit/3ee93dc4e5a66d77b9fc13081ab84db1f478c3cf), terminou com sucesso e executou:

1. Configuração de PHP 8.2, SQLite e Node.js 22.
2. Instalação de dependências PHP e JavaScript.
3. Geração da chave de aplicação para a execução de CI.
4. Suíte automatizada com `php artisan test`.
5. Build dos assets com `npm run build`.
6. Build da imagem com `docker build`.

Os testes usam SQLite em memória e não dependem das credenciais do MySQL local. O workflow valida integração e build da imagem, mas não publica a imagem, não executa migrations nem faz deploy remoto. O repositório original [`nettopb/triade-digital`](https://github.com/nettopb/triade-digital) permanece sem esse workflow; a execução verde refere-se somente ao fork `fabriciomelo-beep/triade-digital`.

A primeira execução (#1) falhou no build Docker porque o arquivo de configuração do Scribe referenciava um pacote instalado somente em desenvolvimento. A configuração foi corrigida no commit `3ee93dc`; a execução #2 acima passou em todas as etapas.

## 3. Lacuna em relação ao entregável “pipeline de deploy”

O requisito acadêmico especifica publicação automática em **staging/preview**. No estado verificado, há CI e validação local da imagem Docker, mas **não há CD nem deploy remoto**. Para concluir esse item, a equipe precisa definir e configurar:

- provedor e ambiente de hospedagem;
- URL/domínio de staging e estratégia de publicação;
- segredos do ambiente no gerenciador seguro do provedor;
- etapa de deploy e política de migrations;
- procedimento de rollback e smoke tests após publicação.

Esses dados não estão disponíveis no projeto e não foram simulados. A configuração remota deve ser feita depois que a equipe escolher o provedor e autorizar o ambiente.

## 4. Referências e validação

- [Manual de execução Docker](../../05-manuais/docker.md)
- [Checklist de entrega](./checklist-entrega.md)
- Para testar localmente: `docker compose config`, `php artisan test`, `npm run build` e `docker build --tag triade-digital:ci .`

A [execução CI #2](https://github.com/fabriciomelo-beep/triade-digital/actions/runs/49864599065) é a evidência remota de integração contínua arquivada. Não comprova deploy, URL pública ou ambiente de produção. Não foram criados segredos, serviços, ambientes ou URLs fictícios.
