# Validação do CRUD e da API

**Execução registrada:** 16/12/2026  
**Banco de testes:** SQLite, conforme configuração automatizada do projeto.

## Resultado reproduzível

Comando para validar a API:

```powershell
php artisan test tests/Feature/ApiAccessTest.php
```

**Resultado:** 13 testes aprovados, 75 assertions.

Na mesma revisão, a suíte completa apresentou **66 testes aprovados e 611 assertions**. Esse total inclui funcionalidades de marcos posteriores e não deve ser usado como métrica isolada desta sprint.

## Cobertura verificada

| Área | Verificação |
|---|---|
| Autenticação | Login emite token Bearer; logout revoga o token; contas que precisam trocar a senha não emitem token. |
| Alunos | Leitura dentro do escopo de escola/turma; matriz de autorização para criar, atualizar e excluir. |
| Frequência | Leitura e escrita limitadas ao escopo do professor; reenvio no mesmo estudante/data atualiza o registro; duplicidade é rejeitada. |
| Permissões | Perfis e escopos de equipe escolar, Gestão e Administração são verificados. |
| Documentação | Rota Scribe disponível; rotas correspondem às definições em `routes/api.php`. |

Os casos detalhados estão em [ApiAccessTest.php](../../../tests/Feature/ApiAccessTest.php). A regra de bloqueio de exclusão de estudante também está implementada no modelo [Student.php](../../../app/Models/Student.php); a API responde `409` quando há registros dependentes.

## Banco de dados

O comando `php artisan migrate:status` foi executado em 16/12/2026; as 9 migrations listadas pelo ambiente local apareceram como aplicadas (`Ran`). Os testes automatizados usam banco isolado e não substituem essa conferência local.

## Evidências a anexar se forem exigidas pela instituição

- Registro do resultado do comando acima ou link da execução automatizada.
- Evidência do Kanban referente ao CRUD, banco e documentação.
- Pull requests ou commits do marco, se disponíveis.

O branch público `dev` conferido em 16/12/2026 não contém a aplicação local, não apresenta Pull Requests nem workflow de CI. Os 71 commits retornados são atribuídos à conta `nettopb`; não há evidência suficiente para associá-los aos três integrantes ou calcular contribuições. Os materiais externos não foram inventados nem simulados neste documento.
