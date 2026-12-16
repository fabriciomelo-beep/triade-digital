# Checklist de entrega final

**Prazo:** 17/03/2027, às 19h  
**Revisão do estado local e remoto:** 16/12/2026

## Materiais preparados

- [x] Manual de instalação para ambiente local.
- [x] Manual do usuário com instruções por perfil.
- [x] Roteiro de pitch de aproximadamente 4min35s com BRD/problema, solução, demonstração e impacto; o texto não é gravação.
- [x] README do projeto com execução local, testes, documentação e situação real do branch remoto.
- [x] Prompt de protótipo Figma revisado para refletir as funcionalidades atuais e suas permissões.
- [x] Relatório final com limitações e resultados reproduzíveis.
- [x] Modelo de contribuições da equipe, sem inventar horas ou atribuir tarefas.
- [x] Suíte automatizada validada em 16/12/2026: 66 testes aprovados, 611 assertions.

## Arquivos da entrega

| Material | Arquivos disponíveis | Situação de publicação |
|---|---|---|
| Manual de instalação | [Markdown](../../05-manuais/manual-instalacao.md) · [PDF](../../05-manuais/manual-instalacao.pdf) | Ainda sem URL pública registrada. |
| Manual do usuário | [Markdown](../../05-manuais/manual-usuario.md) · [PDF](../../05-manuais/manual-usuario.pdf) | Ainda sem URL pública registrada. |
| Roteiro do pitch de 3–5 minutos | [Markdown](./roteiro-video.md) · [PDF](./roteiro-video.pdf) | Roteiro pronto; vídeo obrigatório ainda não gravado/publicado. |
| Prompt Figma | [Markdown](../../06-figma/prompt-prototipo.md) · [PDF](../../06-figma/prompt-prototipo.pdf) | Prompt disponível; link do protótipo final não registrado. |
| Relatório final | [Markdown](./relatorio-final.md) · [PDF](./relatorio-final.pdf) | Documento local; publicação ainda não registrada. |
| Contribuições da equipe | [Markdown](./contribuicoes-equipe.md) · [PDF](./contribuicoes-equipe.pdf) | Modelo disponível; horas, atividades, evidências e assinaturas pendentes de confirmação. |

## Pendências obrigatórias antes do envio

- [ ] Definir e publicar a aplicação em um ambiente de produção; registrar a URL real.
- [ ] Gravar e publicar a demonstração com duração entre 3 e 5 minutos.
- [ ] Publicar os manuais e documentos se a instituição exigir links externos.
- [ ] Registrar o link do protótipo Figma, se houver, e compará-lo com o briefing original.
- [ ] Cada integrante confirmar horas, atividades, evidências e assinaturas no [modelo de contribuições](./contribuicoes-equipe.md).
- [ ] Executar smoke tests no ambiente publicado e guardar a evidência.
- [ ] Completar/validar as lacunas dos critérios CA01–CA12 listadas em [testes de aceitação](../marco-3.3/testes-de-aceitacao.md).
- [ ] Publicar no branch oficial o código e a documentação atualmente existentes apenas no workspace local.
- [ ] Obter Burndown/Kanban e contribuições/horas individuais reais, validadas pelos três integrantes.

## Estado do deploy

O workspace local possui Docker Compose e um arquivo de CI para testes/build, mas a consulta de 16/12/2026 mostrou que a branch pública `dev` não contém a aplicação nem workflows do Actions. O workflow local não publica em nuvem; não há provedor, segredos de deploy ou URL de produção configurados. Portanto, publicação remota e validação de produção permanecem pendentes.

Os campos externos dependem de decisões e dados reais da equipe; não foram preenchidos com valores fictícios.
