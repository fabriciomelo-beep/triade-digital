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

O código local foi publicado na branch `dev` do fork público [`fabriciomelo-beep/triade-digital`](https://github.com/fabriciomelo-beep/triade-digital/tree/dev), preservando o histórico do original. A execução [GitHub Actions CI #2](https://github.com/fabriciomelo-beep/triade-digital/actions/runs/49864599065) passou. O repositório original [`nettopb/triade-digital`](https://github.com/nettopb/triade-digital/tree/dev) continua no commit `547c208d88d94c5fe6fe413c957cc18d86f5f551` sem a aplicação. Ainda faltam Burndown/Kanban e evidências válidas das contribuições individuais; métricas ou atividades não foram inventadas.
