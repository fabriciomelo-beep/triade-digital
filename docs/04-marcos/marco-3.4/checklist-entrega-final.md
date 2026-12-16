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
- [x] Publicar aplicação e documentação no fork público [branch `dev`](https://github.com/fabriciomelo-beep/triade-digital/tree/dev); a execução [CI #2](https://github.com/fabriciomelo-beep/triade-digital/actions/runs/49864599065) passou.
- [ ] Confirmar com a instituição se o fork é o destino oficial da submissão; se for exigido o repositório original, abrir PR após aprovação da equipe.
- [ ] Obter Burndown/Kanban e contribuições/horas individuais reais, validadas pelos três integrantes.

## Estado do deploy

O código está publicado no fork e o CI remoto passou, mas a execução não publica em nuvem. O repositório original continua sem a aplicação local. Não há provedor, ambiente, segredos de deploy ou URL de produção configurados; publicação e validação de produção permanecem pendentes.

Os campos externos dependem de decisões e dados reais da equipe; não foram preenchidos com valores fictícios.

## Revisão de segurança do repositório

Em 16/12/2026, foi revisado o conteúdo versionado, as configurações de exemplo e os PDFs da entrega. Arquivos locais de ambiente e logs não são versionados; exemplos usam valores vazios ou demonstrativos; os seeders de demonstração só podem ser executados em ambientes local e de testes. As regras de exclusão também cobrem chaves privadas e dumps/backups de banco. O histórico de autoria foi preservado.
