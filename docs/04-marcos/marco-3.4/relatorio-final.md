# Relatório final — Tríade Digital

**Revisão:** 16/12/2026  
**Prazo de entrega:** 17/03/2027, às 19h  
**Estado:** aplicação/documentação publicadas no fork e CI aprovado; deploy em produção e demonstração gravada ainda pendentes.

## 1. Resumo executivo

O Tríade Digital é uma aplicação web e API para apoiar rotinas escolares: estudantes, frequência, acompanhamento de alertas, comunicados e comunicação institucional. O acesso é controlado por perfil e escopo escolar/turma.

O projeto tem autenticação Sanctum, API de estudantes e frequência, interfaces web para chamada e gestão escolar, área da família, fórum, comunicados segmentados, chat institucional, relatórios e infraestrutura de CI/Docker. A aplicação ainda não foi publicada em produção.

## 2. Objetivo

Reduzir a dispersão do acompanhamento escolar, permitindo que a equipe registre e consulte informações, identifique sinais de evasão e comunique-se com estudantes e responsáveis conforme permissões configuradas.

## 3. Tecnologias e infraestrutura

| Camada | Tecnologias |
|---|---|
| Backend | PHP 8.2+, Laravel 12, Eloquent ORM e migrations |
| Banco de dados | MySQL no ambiente local documentado; SQLite nos testes automatizados |
| Autenticação API | Laravel Sanctum com tokens Bearer |
| Interface web | Blade, Bootstrap 5, JavaScript e Vite |
| Documentação API | Scribe e especificação OpenAPI |
| Testes | PHPUnit executado por `php artisan test` |
| Containers | Dockerfile multi-stage, Docker Compose, PHP/Apache e MySQL 8.4 |
| CI | GitHub Actions: testes, build dos assets e build da imagem Docker |

O workflow atual é CI e validação de build. Não existe etapa de publicação em nuvem ou deploy remoto.

## 4. Funcionalidades implementadas

### Acesso, API e dados

- Login web e API com controle de tentativas; tokens Sanctum para rotas protegidas.
- CRUD de estudantes pela API e interface web de gestão de estudantes.
- Consulta, criação e atualização de frequência pela API; o Professor também registra a chamada no Diário de Classe.
- Migrations para usuários, escolas, turmas, estudantes, vínculos familiares, frequência, alertas, comunicados, notas, ocorrências, chat, fórum e tokens.
- Documentação Scribe e OpenAPI.

### Rotinas escolares e comunicação

- Diário de classe e registro de conteúdos, notas e ocorrências do Professor, limitados às turmas atribuídas.
- Gestão de estudantes com cadastro e atualização por Secretaria, Direção e Coordenação; exclusão web/API por Secretaria e Administrador, bloqueada quando há dependências.
- Cadastro e administração de escolas/turmas conforme o perfil; exclusão de escola/turma limitada à Gestão e Administração.
- Regra automática de alerta quando as três datas mais recentes com chamada registrada estão como ausentes.
- Painel de alertas para Coordenação no escopo da escola e Administração no escopo da rede. Direção não tem acesso nesta versão.
- Registro de busca ativa, encerramento e relatório imprimível; filtros e ordenação ainda não disponíveis.
- Mural com segmentação por escola, turma ou estudante e confirmação de leitura.
- Publicação por Secretaria, Direção, Coordenação e Administrador dentro do escopo permitido; Professor pode publicar para turma atribuída.
- Chat institucional com famílias autorizadas; não há integração com WhatsApp ou e-mail.
- Fórum para os perfis permitidos; Responsáveis e Secretaria não têm acesso ao fórum.
- Área familiar e boletim para estudante/responsável, condicionados ao vínculo e às permissões cadastradas.
- Relatórios regionais para Gestão e Administração.

## 5. Perfis e limites de acesso

O sistema contém os perfis `professor`, `coordenacao`, `direcao`, `secretaria`, `gestao`, `administrador`, `responsavel` e `aluno`.

- Professores acessam somente turmas associadas e não lançam frequência para outras turmas.
- Coordenação, Direção e Secretaria ficam limitadas à escola vinculada nas operações de escopo escolar.
- Gestão e Administração têm acesso global em operações autorizadas; isso não concede automaticamente todas as ações. Por exemplo, somente Administrador pode gerenciar senhas de contas, e exclusões de escolas/turmas são limitadas a Gestão/Administrador.
- Responsáveis e estudantes veem apenas dados e comunicados autorizados pelos vínculos familiares e pelo escopo.
- As regras são verificadas no servidor, além da apresentação condicional dos links na interface.

## 6. Regras de negócio relevantes

- Frequência aceita `presente`, `ausente` e `justificada`; há unicidade por estudante/data.
- Reenviar pela API a frequência da mesma data atualiza o registro existente.
- Três datas mais recentes com frequência `ausente` geram alerta aberto do tipo `evasao`; dias sem chamada não contam.
- Um alerta aberto do mesmo tipo para o estudante é reaproveitado; uma correção pode resolvê-lo.
- Exclusão de estudante é bloqueada quando há frequências, alertas, notas, ocorrências, conversas, vínculos familiares ou conta vinculada.
- Comunicados respeitam público selecionado e escopo da conta. A confirmação de leitura é persistida por usuário.
- Notificações de busca ativa são mensagens internas do portal, não envio externo.

## 7. Validação reproduzível

Resultados executados em **16/12/2026**:

| Validação | Resultado |
|---|---:|
| Suíte completa (`php artisan test`) | 66 testes aprovados, 611 assertions |
| Testes da API (`php artisan test tests/Feature/ApiAccessTest.php`) | 13 testes aprovados, 75 assertions |
| Seleção de aceitação de chamada/alertas | 9 testes aprovados, 60 assertions |
| `php artisan migrate:status` no banco local configurado | 9 migrations listadas como `Ran` |

Os resultados direcionados fazem parte da suíte completa e não devem ser somados ao total. A execução de teste não representa validação de produção. O build Vite também foi reproduzido em 16/12/2026 com `npm run build`.

## 8. Pendências e limitações conhecidas

- URL de produção, provedor de nuvem e deploy remoto não configurados.
- Demonstração de 3–5 minutos ainda precisa ser gravada e publicada.
- Pipeline automático de deploy staging/preview não configurado. A execução [GitHub Actions CI #2](https://github.com/fabriciomelo-beep/triade-digital/actions/runs/49864599065) aprovou testes e builds, mas não faz deploy.
- A aplicação e esta documentação estão no fork público [`fabriciomelo-beep/triade-digital`, branch `dev`](https://github.com/fabriciomelo-beep/triade-digital/tree/dev), três commits à frente do repositório original. O original `nettopb/triade-digital` permanece no planejamento; o fork não tem Pull Requests.
- Métricas do planejamento da sprint (itens planejados/concluídos, Burndown/Kanban e evidências de commits/PRs por integrante) não estão arquivadas; obter os dados reais da equipe.
- A matriz oficial CA01–CA12 tem lacunas e desvios documentados em [testes de aceitação](../marco-3.3/testes-de-aceitacao.md); não tratar a aprovação da suíte como aceite de todos os requisitos.
- Pipeline remoto precisa de provedor, segredos e etapa de publicação.
- Painel de alertas não oferece filtros/ordenação e não é acessível à Direção nesta versão.
- O PDF original de requisitos e o briefing original do Figma não foram localizados no workspace. Os critérios CA01–CA12 estão disponíveis em Markdown na branch remota `dev`; a matriz local usa essa referência.
- Horas e atividades individuais dependem de confirmação dos integrantes; o modelo não deve ser enviado sem preenchimento e validação.

## 9. Documentos relacionados

- [Índice dos marcos](../README.md)
- [Cronograma](../cronograma.md)
- [Checklist final](./checklist-entrega-final.md)
- [Manual de instalação](../../05-manuais/manual-instalacao.md)
- [Manual do usuário](../../05-manuais/manual-usuario.md)
- [Pipeline de CI e preparação para deploy](../marco-3.3/pipeline-deploy.md)
- [Testes de aceitação](../marco-3.3/testes-de-aceitacao.md)
- [Documentação da API](../marco-3.2/documentacao-api.md)
