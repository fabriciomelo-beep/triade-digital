# Relatório da sprint

| Item | Detalhe |
|---|---|
| Projeto | Tríade Digital |
| Entrega prevista | 17/02/2027, às 19h |
| Escopo | Aplicação integrada, regras avançadas, pipeline e testes de aceitação |
| Revisão documental | 16/12/2026 |
| Situação | Código publicado no fork e CI remoto aprovado; deploy staging/preview ainda pendente. |

## 1. Resumo

Esta entrega reúne a chamada web, a regra automática de alerta por ausências, o acompanhamento pela Coordenação e a comunicação institucional. O sistema registra ações de busca ativa, publica comunicados segmentados e confirma leituras. A notificação de responsáveis por alerta ocorre no chat interno; não há integração com WhatsApp.

## 2. Regra automática de evasão

O `AttendanceObserver` é executado ao criar ou atualizar uma frequência. Para cada estudante, considera as três datas mais recentes com registros e seleciona um registro por data. Se as três situações forem `ausente`, cria ou atualiza um alerta aberto do tipo `evasao`.

- Datas sem chamada não contam como ausência e não é consultado um calendário letivo.
- Registros duplicados para o mesmo estudante/data são impedidos no banco.
- Reenvio pela API para a mesma data atualiza o registro existente.
- Uma correção pode resolver um alerta que deixou de atender à regra.
- Se a frequência muda de estudante, os alertas do estudante de origem e do destino são recalculados.
- O sistema evita criar outro alerta aberto do mesmo tipo para o estudante usando `firstOrCreate`.

## 3. Painel e busca ativa

- Rota: `GET /coordenacao/alertas`.
- Acesso: Coordenação da escola vinculada e Administrador com escopo de rede; Direção não tem acesso nesta versão.
- Lista alertas abertos com dados do estudante/turma e paginação de 20 registros.
- Coordenação pode registrar acompanhamento, notificar conta familiar autorizada pelo chat e encerrar o alerta.
- O acompanhamento e o encerramento ficam registrados no histórico.
- Filtros e ordenação ainda não estão disponíveis.

## 4. Comunicados e comunicação familiar

Secretaria, Direção, Coordenação e Administrador podem publicar comunicados dentro do escopo de sua conta. Professor pode publicar somente para uma turma atribuída. A escolha de público é limitada a uma escola, turma ou estudante por comunicado.

O mural aplica o escopo do público e as permissões familiares. Os perfis institucionais, estudantes e responsáveis autorizados podem consultar e confirmar a leitura; o registro fica associado ao usuário e não é duplicado.

Quando existe vínculo familiar ativo e autorizado, a ação de notificação do painel cria uma conversa e uma mensagem no portal e registra o contato no histórico do alerta. Telefone, visita, reunião e outros encaminhamentos são registrados manualmente. Não há integração com WhatsApp, e-mail ou Conselho Tutelar.

## 5. Resultados de validação

Em 16/12/2026, a seleção de testes de chamada e alerta passou com **9 testes e 60 assertions**:

```powershell
php artisan test --filter='test_three_latest_recorded_attendance_dates_create_one_open_alert_and_updates_are_checked|test_moving_a_frequency_recalculates_alerts_for_both_students|test_repeated_api_attendance_for_the_same_student_and_date_updates_the_existing_record|test_database_rejects_duplicate_attendance_for_the_same_student_and_date|test_api_rejects_moving_attendance_to_an_occupied_student_date|test_web_roll_call_saves_attendance_updates_same_day_and_triggers_evasion_alert|test_teacher_cannot_open_or_save_roll_call_for_unassigned_class|test_coordinator_alert_dashboard_is_role_protected_and_notifies_through_the_portal|test_professors_can_create_and_update_attendance_only_for_assigned_classes'
```

Na mesma revisão, a suíte completa passou com **66 testes e 611 assertions**. O grupo direcionado está incluído na suíte completa e não deve ser somado novamente.

Os resultados podem ser repetidos com os comandos indicados em [testes de aceitação](./testes-de-aceitacao.md). As métricas são fotografias do workspace local em 16/12/2026, não resultados retroativos da sprint.

### Evidência remota de integração contínua

A execução [GitHub Actions CI #2](https://github.com/fabriciomelo-beep/triade-digital/actions/runs/49864599065), no commit [`3ee93dc`](https://github.com/fabriciomelo-beep/triade-digital/commit/3ee93dc4e5a66d77b9fc13081ab84db1f478c3cf) da branch `dev` do fork, terminou com sucesso. Os passos de testes, build Vite e build da imagem Docker passaram. Esta é evidência de **CI e build**, não de publicação ou deploy em staging/produção.

## 6. Divergências frente aos critérios oficiais

O documento de requisitos da branch `dev` define CA01–CA12. A comparação detalhada está na [matriz de aceitação](./testes-de-aceitacao.md). As lacunas de maior impacto são:

- o alerta considera as três datas mais recentes com chamada registrada; não há calendário escolar para validar consecutividade/dias letivos;
- a Coordenação não corrige chamadas com a auditoria exigida; a justificativa não possui descrição e aplicação por período;
- não foi localizado fluxo de transferência preservando histórico;
- o chat usa agendas configuráveis por integrante da equipe, em vez de janelas fixas da escola e resposta automática;
- o fórum não implementa o ciclo completo de convites, moderação e auditoria;
- os testes de relatórios precisam comprovar todas as telas/exportações para Gestão.

## 7. Pendências para concluir a entrega

- Definir o provedor e configurar um pipeline de publicação remota em staging/preview; CI verde não atende ao requisito de deploy.
- Confirmar com a instituição se o fork é o repositório de submissão; se for exigido o original, abrir PR somente após aprovação da equipe.
- Anexar o link/captura do Kanban e os registros reais da sprint se a instituição exigir evidência visual.
- Validar formalmente com PO/docente as lacunas CA02, CA04, CA08, CA09, CA11 e CA12.

Consulte o [checklist de entrega](./checklist-entrega.md) para o estado por requisito.
