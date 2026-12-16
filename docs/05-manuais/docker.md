# Execução com Docker

## Preparar variáveis locais

1. Copie `.env.docker.example` para `.env.docker`.
2. Gere uma chave com `php artisan key:generate --show` e preencha `APP_KEY`.
3. Defina senhas fortes e diferentes em `DOCKER_DB_PASSWORD` e `DOCKER_DB_ROOT_PASSWORD`.

O arquivo `.env.docker` é ignorado pelo Git e não deve ser enviado ao repositório.

## Subir a aplicação

No PowerShell, na raiz do projeto:

```powershell
docker compose --env-file .env.docker up --build -d
docker compose --env-file .env.docker exec app php artisan migrate --force
```

A aplicação fica disponível em `http://localhost:8080`. O MySQL do container é publicado na porta `3307` do host para não conflitar com o MySQL do XAMPP em `3306`. Os dados do MySQL e do armazenamento Laravel ficam em volumes Docker.

Para acompanhar os serviços ou encerrá-los:

```powershell
docker compose --env-file .env.docker logs -f
docker compose --env-file .env.docker down
```

`docker compose down` mantém os volumes. Para remover os dados persistidos, use `docker compose --env-file .env.docker down --volumes` conscientemente.
