# Manual de instalação — Tríade Digital no XAMPP

Este manual prepara uma instalação local do Laravel usando o MySQL do XAMPP. O projeto fica na raiz `C:\xampp\htdocs`; a aplicação será iniciada pelo servidor local do Laravel, enquanto o XAMPP fornece o MySQL.

## 1. Requisitos

- XAMPP com PHP 8.2 ou superior e MySQL.
- Composer 2.
- Node.js 22 e npm.
- PowerShell.

Confira no PowerShell:

```powershell
php -v
composer --version
node --version
npm --version
```

Se `php` não for reconhecido, adicione `C:\xampp\php` ao `PATH` ou invoque o PHP do XAMPP pelo caminho completo. O projeto requer PHP `^8.2` e Laravel 12.

## 2. Iniciar o XAMPP e criar o banco

1. Abra o XAMPP Control Panel e inicie **MySQL**.
2. Abra `http://localhost/phpmyadmin`.
3. Crie um banco chamado `triade_digital`, preferencialmente com collation `utf8mb4_unicode_ci`.

O repositório não contém um dump `.sql`. Para esta versão, use as migrations Laravel na etapa 5 para criar as tabelas.

Se receber um arquivo `.sql` de backup para este mesmo projeto, selecione o banco `triade_digital` no phpMyAdmin, abra **Importar**, escolha o arquivo e execute a importação. Faça backup antes de substituir dados e verifique a tabela `migrations` antes de executar migrations sobre um banco importado; não importe um dump e tente recriar tabelas já existentes.

## 3. Instalar dependências

No PowerShell:

```powershell
Set-Location C:\xampp\htdocs
composer install
npm ci
```

`composer install` usa as versões travadas em `composer.lock`; `npm ci` usa `package-lock.json`.

## 4. Configurar o `.env`

Se ainda não existir, crie o arquivo local a partir do exemplo:

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

Edite `C:\xampp\htdocs\.env` e confira estes valores:

```dotenv
APP_NAME="Tríade Digital"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=triade_digital
DB_USERNAME=root
DB_PASSWORD=
```

No XAMPP local padrão, a senha de `root` fica vazia. Se você definiu uma senha no MySQL, informe-a em `DB_PASSWORD`. Essa configuração é apenas para desenvolvimento local; não use `root` sem senha em produção. Não compartilhe nem versione o `.env`.

Gere a chave da aplicação e limpe a configuração em cache:

```powershell
php artisan key:generate
php artisan config:clear
```

## 5. Criar as tabelas e contas locais

Com o banco `triade_digital` vazio, execute:

```powershell
php artisan migrate --seed
```

As migrations criam as tabelas da aplicação e o seeder cria cinco contas institucionais e uma conta administradora de demonstração somente em ambientes local ou de testes. Ele não cria turmas, alunos nem frequências. Essas contas-base usam a senha demonstrativa documentada no manual do usuário e, no código atual, não são forçadas a trocá-la no primeiro acesso (`must_change_password=false`). `db:seed` preserva senhas existentes, reaplica esse estado às contas institucionais e revoga seus tokens de API. Contas criadas pelo Administrador/Secretaria e contas familiares/estudantis adicionais podem exigir troca de senha; siga o fluxo apresentado pelo portal. Não use credenciais demonstrativas fora de um ambiente local controlado. O seeder interrompe a execução fora de `local` e `testing`; em produção, aplique apenas migrations aprovadas, sem `--seed`.

A migration de frequência adiciona uma restrição única por estudante e data. Se a base já tiver duplicidades, a migration interrompe sem apagar dados; revise e resolva esses registros antes de tentar novamente.

Confirme o estado das migrations:

```powershell
php artisan migrate:status
```

Opcionalmente, execute os testes automatizados:

```powershell
php artisan test
```

## 6. Compilar os arquivos da interface

```powershell
npm run build
```

Isso gera os arquivos estáticos em `public\build`, usados pelas telas Blade.

## 7. Iniciar a aplicação

Com o MySQL do XAMPP ativo:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Abra:

- Aplicação: `http://127.0.0.1:8000`
- Login web: `http://127.0.0.1:8000/login`
- Documentação Scribe: `http://127.0.0.1:8000/docs`
- Especificação OpenAPI: `http://127.0.0.1:8000/docs.openapi`

Para encerrar o servidor, volte ao PowerShell e pressione `Ctrl+C`.

### Usar o Apache do XAMPP (opcional)

O servidor embutido do Laravel é o caminho mais simples para desenvolvimento. Se preferir Apache, configure um VirtualHost com `DocumentRoot` apontando para `C:/xampp/htdocs/public`, habilite `mod_rewrite` e permita `AllowOverride All`. Nunca exponha a raiz do projeto Laravel como document root; a pasta pública correta é `public`.

## 8. Preparar dados para demonstração

O seeder cria somente as cinco contas institucionais; não cria escolas, turmas, estudantes nem frequências.

1. Entre com a conta Gestão e abra **Administração escolar** para cadastrar a escola.
2. Se já existirem turmas da instalação anterior, use **Vincular turma existente a uma escola**. A ação preserva os estudantes e associações de professores existentes. Para uma turma nova, use o formulário de cadastro de turma.
3. Entre com a conta Secretaria para cadastrar estudantes e, se necessário, vincular contas familiares.
4. Entre com a conta Professor e use **Diário de classe** para registrar a chamada.

As credenciais de demonstração descritas no manual do usuário são somente para desenvolvimento local. Estudantes e responsáveis recebem uma senha inicial definida durante o cadastro e devem alterá-la no primeiro acesso.
