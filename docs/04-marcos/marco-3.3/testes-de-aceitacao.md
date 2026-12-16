# Marco 3.3 — testes de aceitação e rastreabilidade CA01–CA12

**Revisão:** 16/12/2026  
**Escopo:** critérios oficiais de referência do projeto e evidências automatizadas disponíveis no workspace local.

## Origem dos critérios

Os critérios não estão limitados aos testes de chamada e alerta. A referência oficial do planejamento no repositório original é [docs/requisitos-iniciais.md](https://github.com/nettopb/triade-digital/blob/dev/docs/requisitos-iniciais.md), que registra CA01–CA12; as histórias estão em [docs/historias-usuario-sprints.md](https://github.com/nettopb/triade-digital/blob/dev/docs/historias-usuario-sprints.md). A matriz compara esses critérios com o código agora publicado no [fork `fabriciomelo-beep/triade-digital`, branch `dev`](https://github.com/fabriciomelo-beep/triade-digital/tree/dev). O repositório original continua no planejamento, sem a aplicação local.

Legenda:

- **Atende/testado:** evidência automatizada encontrada para o escopo descrito.
- **Parcial:** há implementação ou teste relacionado, mas existe diferença de regra ou falta cobertura de aceite.
- **Pendente:** o requisito não foi encontrado implementado/testado como definido.

## Matriz de aceitação

| Critério | Resultado esperado | Estado e evidência local |
|---|---|---|
| **CA01 — Chamada rápida** | Alunos da turma aparecem como presentes; professor registra a chamada. | **Atende/testado.** `test_roll_call_lists_only_active_students_and_defaults_them_to_present`; `test_web_roll_call_saves_attendance_updates_same_day_and_triggers_evasion_alert`. |
| **CA02 — Alerta** | Após três faltas consecutivas, aluno aparece para a Coordenação com duração e ação de busca ativa. | **Parcial.** Testes confirmam alerta após três datas mais recentes com chamada registrada e fluxo de acompanhamento. A regra não usa calendário escolar para comprovar consecutividade/dias letivos; confirmar a interpretação com PO/docente. `test_three_latest_recorded_attendance_dates_create_one_open_alert_and_updates_are_checked`; `test_coordinator_alert_dashboard_is_role_protected_and_notifies_through_the_portal`. |
| **CA03 — Escopo do professor** | Professor não acessa alunos/frequências de turmas não atribuídas. | **Atende/testado nos fluxos cobertos.** `test_teacher_cannot_open_or_save_roll_call_for_unassigned_class`; `test_professors_can_only_read_students_in_their_assigned_classes`; `test_professors_can_create_and_update_attendance_only_for_assigned_classes`. |
| **CA04 — Correção** | Professor e Coordenação corrigem; Coordenação não lança chamada inicial; a alteração mantém auditoria do valor anterior/novo, responsável e data/hora. | **Pendente como critério completo.** A API local permite criar/atualizar frequência ao Professor. Não foi encontrada operação de correção pela Coordenação nem trilha de auditoria com os campos exigidos. |
| **CA05 — Direção** | Direção não cria, edita ou exclui frequência. | **Cobertura insuficiente.** A API documenta escrita somente para Professor e a matriz de papéis é testada parcialmente; não foi encontrado teste de aceite explícito que tente todas as operações web/API com Direção. Adicionar/registrar essa verificação antes de marcar como aceito. |
| **CA06 — Secretaria** | Secretaria consulta frequência e emite boletim PDF, sem editar registros acadêmicos. | **Parcial/não comprovado por aceite.** Rotas e tela de boletim existem no workspace; os testes localizados de boletim verificam escopo entre escolas, mas não cobrem por completo consulta de frequência, emissão PDF e bloqueio de escrita pela Secretaria. |
| **CA07 — Gestão** | Telas/relatórios/exportações expõem apenas dados agregados e anonimizados. | **Parcial.** `EducationReportTest` verifica indicadores agregados e supressão de grupos pequenos; cobertura não comprova todas as telas, filtros e exportações. |
| **CA08 — Justificativa** | Descrição, início e duração em dias corridos; justificar somente dias letivos dentro do período. | **Pendente.** O estado de frequência `justificada` existe, mas não foi encontrada aplicação por intervalo, descrição da justificativa ou calendário letivo. |
| **CA09 — Transferência** | Mudança de turma preserva histórico e frequência ligados à turma/período anterior. | **Pendente.** Não foi localizado fluxo de transferência com histórico imutável nem teste correspondente. |
| **CA10 — Comunicados** | Professor, Coordenação e Direção publicam; destinatários confirmam leitura. | **Parcial/implementado.** Há testes de publicação, segmentação e confirmação idempotente por equipe, Professor e Direção. Confirmar todos os papéis, públicos e cenários do critério oficial na validação formal. `test_staff_can_publish_and_idempotently_confirm_announcement_reads`; `test_teacher_can_publish_only_to_an_assigned_class`; `test_director_sees_live_read_percentage_for_active_authorized_guardians_only`. |
| **CA11 — Chat** | Atendimento escolar em janelas fixas 09h–10h e 14h–15h; fora delas, resposta automática com os horários. | **Divergente/parcial.** O workspace permite agenda configurável por integrante da equipe e bloqueia mensagens após o fim do horário (`test_parent_messages_are_blocked_at_the_exact_end_of_the_teacher_schedule`). Não foi comprovada agenda fixa para toda a escola nem a resposta automática definida no critério. |
| **CA12 — Fórum** | Discussão por convite, criador como moderador, convites/removals/ocultação/encerramento auditáveis. | **Parcial.** Há persistência de tópicos/respostas e exclusão pelo autor/moderador (`test_forum_persists_topics_and_replies`; `test_forum_authors_and_moderators_can_delete_topics_with_replies`). Não foram encontrados convite restrito, ciclo completo de moderação ou auditoria exigidos. |

O documento oficial também registra decisões pendentes de escopo e permissão. Itens ainda não definidos devem permanecer negados por padrão até validação, não ser tratados como autorização implícita.

## Execuções reproduzidas

### Seleção de chamada e alerta

```powershell
php artisan test --filter='test_three_latest_recorded_attendance_dates_create_one_open_alert_and_updates_are_checked|test_moving_a_frequency_recalculates_alerts_for_both_students|test_repeated_api_attendance_for_the_same_student_and_date_updates_the_existing_record|test_database_rejects_duplicate_attendance_for_the_same_student_and_date|test_api_rejects_moving_attendance_to_an_occupied_student_date|test_web_roll_call_saves_attendance_updates_same_day_and_triggers_evasion_alert|test_teacher_cannot_open_or_save_roll_call_for_unassigned_class|test_coordinator_alert_dashboard_is_role_protected_and_notifies_through_the_portal|test_professors_can_create_and_update_attendance_only_for_assigned_classes'
```

**Resultado em 16/12/2026:** 9 testes aprovados, 60 assertions.

### Suíte completa e API

- `php artisan test`: **66 testes aprovados, 611 assertions**.
- `php artisan test tests\Feature\ApiAccessTest.php`: **13 testes aprovados, 75 assertions**.

As execuções acima foram realizadas no workspace local. A seleção de chamada/alerta e os testes da API estão incluídos na suíte completa; não some os totais. Esses resultados não comprovam execução no GitHub remoto nem em produção.

## Conclusão e evidências pendentes

O relatório documenta os resultados reais disponíveis, mas não deve ser interpretado como aprovação integral do Marco 3.3. A execução [CI #2](https://github.com/fabriciomelo-beep/triade-digital/actions/runs/49864599065) passou no fork; isso não substitui aceite funcional. Antes do aceite, resolver ou aprovar formalmente as divergências CA02, CA04, CA08, CA09, CA11 e CA12; completar a cobertura CA05–CA07/CA10; anexar o resultado final e obter validação do PO/docente. O PDF original de requisitos não foi localizado; a referência é a versão Markdown publicada no repositório original.
