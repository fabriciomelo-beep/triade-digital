# Manual do usuário — Tríade Digital

## Acesso

1. Inicie o MySQL no XAMPP e o servidor Laravel (`php artisan serve --host=127.0.0.1 --port=8000`).
2. Acesse `http://127.0.0.1:8000/login` e entre com a conta fornecida pela escola.
3. Use o menu lateral para abrir os módulos disponíveis ao seu perfil. Em telas pequenas, abra o menu pelo botão no cabeçalho.
4. Para encerrar a sessão, use **Sair** no cabeçalho.

No ambiente local, o seeder disponibiliza estas contas de demonstração:

| Perfil | E-mail |
|---|---|
| Professor | `professor@triadedigital.local` |
| Coordenação | `coordenacao@triadedigital.local` |
| Direção | `direcao@triadedigital.local` |
| Secretaria | `secretaria@triadedigital.local` |
| Gestão | `gestao@triadedigital.local` |
| Administrador | `admin@triadedigital.local` |

A senha inicial demonstrativa é `password`; essas contas só podem ser criadas em ambientes local e de testes. As contas-base institucionais e de Administrador não são configuradas para exigir troca no primeiro acesso (`must_change_password=false`). Se forem usadas em um ambiente compartilhado, troque as senhas antes de disponibilizar o acesso e não reutilize credenciais demonstrativas. O seeder não redefine senhas existentes, mas reaplica o estado de não exigir troca às contas institucionais e revoga seus tokens de API quando executado.

Para gerar os dados completos do portal de demonstração, execute `php artisan db:seed --class=DemoSchoolDataSeeder` em ambiente local. O seeder cria três escolas, turmas, estudantes, contas de professores, responsáveis e alunos, além de registros de frequência, notas, alertas, comunicados, conversas e fórum. Os dados pessoais são sintéticos.

| Perfil | E-mail de demonstração |
|---|---|
| Professor — escola 2 | `fernanda.oliveira@triadedigital.local` |
| Professor — escola 3 | `marcos.almeida@triadedigital.local` |
| Responsável | `mariana.martins@triadedigital.local` |
| Responsável | `patricia.costa@triadedigital.local` |
| Responsável | `renato.nunes@triadedigital.local` |
| Estudante | `ana.martins@triadedigital.local` |
| Estudante | `bruno.costa@triadedigital.local` |
| Estudante | `caio.nunes@triadedigital.local` |

Essas contas usam a senha inicial `password`. Responsáveis e estudantes precisam criar uma senha pessoal de pelo menos 12 caracteres e confirmar a leitura do aviso de privacidade e dos termos no primeiro acesso.

Contas de estudantes e responsáveis podem ser criadas pela Secretaria no cadastro do estudante. A pessoa recebe uma senha inicial definida pela escola e, no primeiro acesso, precisa criar uma senha com pelo menos 12 caracteres e confirmar que leu o aviso de privacidade e os termos. Compartilhe a senha inicial por um canal seguro.

## Professor

### Fazer a chamada

1. Abra **Diário de classe** e escolha uma turma vinculada à sua conta.
2. Selecione a data. A lista mostra os estudantes ativos, inicialmente marcados como presentes. Para usar o teclado sem clicar nos botões, pressione **Tab** até a linha ou uma opção do aluno e use **P** para presente, **A** para ausente ou **J** para justificada. Continue navegando pela lista com **Tab**.
3. A chamada pode ser corrigida para a mesma data. O sistema atualiza o registro existente e recalcula os alertas.

O alerta de evasão é aberto na terceira falta entre as três datas mais recentes com chamada registrada para o estudante. Uma data sem chamada não conta como falta. O painel e o relatório exibem as datas e os dias corridos desde a primeira falta registrada; esse total não representa dias letivos, pois o sistema não consulta um calendário escolar.

### Acompanhamento pedagógico

Em **Acompanhamento**, escolha uma turma e registre conteúdo da aula, notas e ocorrências pedagógicas. Os registros ficam associados ao professor e ao estudante/turma correspondentes.

### Comunicação com famílias

Use **Comunicação** para iniciar ou acompanhar conversas institucionais. Configure os horários de atendimento por dia da semana. Mensagens enviadas por responsáveis ficam disponíveis apenas durante os horários ativos; o canal não revela números pessoais dos professores.

## Coordenação

1. No painel inicial, consulte alertas em aberto, faltas sem justificativa e famílias notificadas no mês. Os totais consideram a escola vinculada e o período indicado.
2. Abra **Painel de evasão** para consultar os alertas em aberto da escola.
3. Use **Notificar responsável** para registrar uma mensagem no canal institucional, quando houver uma conta familiar ativa e autorizada. **Ver histórico da família** abre a conversa e suas mensagens anteriores.
4. Em **Registrar contato ou encaminhamento**, documente chamada telefônica, reunião, visita, encaminhamento à assistência social ou ao Conselho Tutelar, outra ação ou o encerramento do alerta. As ações ficam no histórico.
5. Abra **Relatório de busca ativa** para imprimir ou salvar o documento pelo navegador.

Os encaminhamentos à assistência social e ao Conselho Tutelar são registros internos, não notificações enviadas a esses serviços. Siga o protocolo oficial da rede. O total mensal de faltas conta registros de frequência com status **ausente**.

## Direção

- Consulte o mural em **Comunicados** e publique avisos gerais ou direcionados a uma escola, turma ou estudante. Para cada aviso, acompanhe a quantidade e a porcentagem de responsáveis ativos e autorizados que confirmaram a leitura; o indicador se atualiza automaticamente a cada 30 segundos.
- Use **Comunicação** para conversas institucionais e configure os horários de atendimento da equipe.
- Consulte o fórum, bloqueie/reabra tópicos e exclua publicações quando necessário. A exclusão também remove as respostas do tópico.

O indicador considera uma confirmação por conta de responsável. Para convocações, ele mede leitura confirmada do convite, não abertura sem confirmação nem presença na reunião.

## Secretaria

- Use **Alunos** para cadastrar ou atualizar estudantes; filtre por turma e busque por nome, telefone ou e-mail do aluno/responsável.
- Ao mudar a guarda, atualize o responsável principal, o vínculo e as permissões de consulta de boletins/frequência e recebimento de mensagens. Salvar substitui o vínculo anterior desse estudante; uma conta antiga só é desativada se não estiver ligada a outros estudantes.
- Marque separadamente se a pessoa responsável pode consultar registros e/ou receber mensagens.
- Abra **Boletim** para consultar frequência e notas compiladas do estudante e use **Baixar boletim PDF** para obter o arquivo. A impressão pelo navegador continua disponível.
- Use **Administração escolar** para cadastrar turmas e associar professores. Gestão também pode cadastrar escolas.
- Gestão e Administrador podem excluir escolas e turmas permanentemente. A exclusão remove os alunos e seus históricos, conversas e comunicados direcionados; contas institucionais permanecem sem vínculo, contas de estudantes são apagadas, contas familiares sem outros alunos são apagadas e contas compartilhadas com outros alunos são preservadas. Essa ação é irreversível.
- Consulte e publique comunicados.

Ao remover o e-mail de um vínculo familiar, a permissão daquele estudante é revogada. Contas sem estudantes vinculados são desativadas.

## Gestão

- Use **Administração escolar** para cadastrar escolas, turmas e vínculos institucionais.
- Consulte **Relatórios regionais** para ver indicadores agregados e exportar CSV sem nomes ou contatos de estudantes.
- Use o mural, o fórum e o canal institucional conforme as permissões do perfil.

No relatório regional, o ano selecionado é comparado com o anterior. A meta é reduzir em pelo menos 15% a taxa de risco, calculada a partir dos alertas automáticos; ela não mede abandono confirmado nem comprova redução real da evasão. O relatório indica por região se a meta foi atingida ou se faltam dados comparáveis. O engajamento familiar mede responsáveis ativos, autorizados a receber mensagens, que confirmaram no ano a leitura de pelo menos um comunicado publicado no mesmo ano. Regiões com menos de 10 estudantes no período e taxas baseadas em grupos pequenos são ocultadas na tela e no CSV. A atribuição histórica à região usa o vínculo atual do estudante, pois o sistema não mantém histórico de transferências entre turmas ou escolas.

## Administrador

- Use **Contas e senhas** para buscar qualquer conta, exceto a própria, e gerar uma senha temporária.
- A credencial é exibida uma única vez; entregue-a por um canal privado. A senha atual nunca pode ser consultada.
- No próximo acesso, a pessoa deve definir uma senha própria antes de continuar. As sessões anteriores e os tokens de API da conta são revogados.

## Responsáveis e estudantes

- Abra **Área da família** para ver os estudantes vinculados à conta.
- Abra **Consultar boletim** para consultar frequência e notas. Use **Baixar boletim PDF** para obter o arquivo ou **Imprimir** para impressão pelo navegador.
- Leia comunicados e confirme a leitura pelo botão **Li e estou ciente**.
- Use **Comunicação** para iniciar conversas permitidas com a equipe escolar.
- Estudantes também podem participar do **Fórum de estudos** e excluir os próprios tópicos. Moderadores podem excluir qualquer tópico; a ação remove também suas respostas. Evite publicar dados pessoais ou informações de outros menores.

O acesso a boletins e mensagens depende das permissões atribuídas pela Secretaria. Se um estudante ou módulo não aparecer, peça à escola para revisar o vínculo e as permissões da conta.

## Privacidade e limites

As páginas **Privacidade** e **Termos** descrevem o uso pretendido no protótipo, mas não substituem revisão jurídica, definição da base legal, políticas de retenção, controles operacionais ou avaliação formal de conformidade LGPD. HTTPS, backups, gestão de credenciais e implantação segura também precisam ser configurados no ambiente de produção.
