# Pipeline de CI e preparação para deploy

**Revisado em:** 16/12/2026  
**Status:** workflow local de CI e build de imagem existem; publicação automática em staging/preview e produção não está configurada.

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

O arquivo de workflow [`.github/workflows/ci.yml`](../../../.github/workflows/ci.yml), presente no workspace local, é configurado para `push` e `pull_request` e executa:

1. Configuração de PHP 8.2, SQLite e Node.js 22.
2. Instalação de dependências PHP e JavaScript.
3. Geração da chave de aplicação para a execução de CI.
4. Suíte automatizada com `php artisan test`.
5. Build dos assets com `npm run build`.
6. Build da imagem com `docker build`.

Os testes usam SQLite, conforme configuração da suíte, e não dependem das credenciais do MySQL local. O workflow valida integração e build, mas não publica a imagem nem executa migrations ou deploy remoto. Na consulta do repositório público `nettopb/triade-digital` em 16/12/2026, a branch `dev` não contém esse arquivo, não há workflows cadastrados e não foi possível localizar uma execução remota. Portanto, o arquivo local não deve ser apresentado como CI publicado ou pipeline ativo no GitHub informado.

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

Não há captura de uma execução do GitHub Actions arquivada nesta pasta. O workflow local e os comandos acima são as referências reproduzíveis disponíveis; não comprovam execução no repositório remoto. Não foram criados segredos, serviços, ambientes ou URLs fictícios.
