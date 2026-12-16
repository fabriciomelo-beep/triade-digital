# Diagrama de processos — Tríade Digital

Os fluxos resumem autenticação, preparação multi-escola, matrícula, chamada, alerta de evasão, comunicação e consulta escolar. Os papéis e limites foram conferidos nas rotas e controllers da aplicação em 16/12/2026. Cada diagrama cobre um processo para manter textos e decisões legíveis.

## Acesso e autenticação

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
flowchart TD
    Visitante["Visitante"] --> Home["Landing page pública"]
    Home --> Login["Login do portal"]
    Login --> Credenciais{"Credenciais válidas\ne conta ativa?"}
    Credenciais -- "Não" --> Login
    Credenciais -- "Sim" --> PrimeiroAcesso{"Troca inicial\nde senha pendente?"}
    PrimeiroAcesso -- "Sim" --> TrocaSenha["Criar senha com 12+ caracteres\ne confirmar ciência do aviso de privacidade"]
    TrocaSenha --> Painel["Painel conforme perfil e escopo escolar"]
    PrimeiroAcesso -- "Não" --> Painel
    Painel --> Logout["Logout"]
```

## Configuração da rede escolar

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
flowchart LR
    Gestao["Gestão"] --> Escola["Cadastrar escola"]
    Administrador["Administrador"] --> Escola
    Escola --> TurmaNova["Criar turma"]
    Secretaria["Secretaria"] --> TurmaNova
    Gestao --> TurmaNova
    Administrador --> TurmaNova
    TurmaNova --> Equipe["Associar professor/equipe\nà escola e à turma"]
    Secretaria --> Equipe
    Gestao --> Equipe
    Administrador --> Equipe
    Gestao --> VincularTurma["Vincular turma existente\nà escola"]
    Administrador --> VincularTurma
```

## Matrícula e vínculos familiares

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
flowchart LR
    Secretaria["Secretaria"] --> Matricula["Cadastrar/atualizar estudante"]
    Coordenacao["Coordenação"] --> Matricula
    Direcao["Direção"] --> Matricula
    Administrador["Administrador"] --> Matricula
    Matricula --> ContaFamilia["Criar ou vincular contas\nfamiliares/estudante"]
    ContaFamilia --> Permissoes["Definir permissões familiares\npara registros e mensagens"]
```

## Chamada e busca ativa

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
flowchart TD
    Professor["Professor"] --> Selecionar["Selecionar turma atribuída\ne data"]
    Selecionar --> Validar["Validar chamada completa\npara estudantes ativos"]
    Validar --> Salvar["Salvar/atualizar frequência\nem transação"]
    Salvar --> Observer["Avaliar o registro mais recente\npor data"]
    Observer --> Tres{"As três datas mais recentes\ncom chamada são ausências?"}
    Tres -- "Sim" --> Abrir["Criar ou atualizar\nalerta aberto"]
    Tres -- "Não" --> Resolver["Encerrar alerta aberto\nse a sequência foi interrompida"]
    Abrir --> Coord["Coordenação ou Administrador\nconsulta alertas no seu escopo"]
    Coord --> Acao{"Ação de busca ativa"}
    Acao -- "Notificar" --> VerificarResponsavel{"Há responsável ativo\nautorizado para mensagens?"}
    VerificarResponsavel -- "Não" --> SemResponsavel["Registrar contato por outro meio\nou atualizar vínculo familiar"]
    VerificarResponsavel -- "Sim" --> MensagemPortal["Criar conversa e mensagem\nno chat institucional"]
    Acao -- "Contato/encaminhamento" --> Historico["Registrar ação e notas\nno histórico do alerta"]
    Acao -- "Relatório" --> Relatorio["Imprimir ou salvar\nrelatório pelo navegador"]
    Acao -- "Encerrar" --> Encerrado["Marcar alerta resolvido"]
```

## Comunicados

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
flowchart LR
    Publicador["Professor, Secretaria,\nCoordenação, Direção ou Administrador"] --> Publicar["Publicar comunicado\ngeral ou segmentado"]
    Publicar --> Audiencia["Aplicar público e escopo\npor escola/turma/estudante"]
    Audiencia --> Leitor["Perfil autorizado consulta"]
    Leitor --> Confirmar["Confirmar leitura\n(registro único por conta)"]
    Direcao["Direção"] --> Engajamento["Consultar confirmações\nde leitura"]
    Coordenacao["Coordenação"] --> Engajamento
    Gestao["Gestão"] --> Engajamento
    Administrador["Administrador"] --> Engajamento
```

## Chat e fórum

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
flowchart LR
    Familiar["Responsável"] --> ChatCheck{"Vínculo ativo e\npermissão para mensagens?"}
    ChatCheck -- "Não" --> SemAcesso["Acesso negado"]
    ChatCheck -- "Sim" --> Horario{"Dentro do horário\nde atendimento da equipe?"}
    Horario -- "Não" --> Aguarde["Exibir orientação\npara horário permitido"]
    Horario -- "Sim" --> Chat["Enviar mensagem institucional"]
    Equipe["Equipe escolar autorizada"] --> Chat
    Chat --> Mensagem["Persistir mensagem e atualizar conversa"]
    Aluno["Estudante"] --> Forum["Consultar/criar tópicos\ne respostas do fórum"]
    Moderador["Professor, Coordenação,\nDireção, Gestão ou Administrador"] --> Moderacao["Bloquear ou reabrir tópico"]
```

## Consulta escolar e relatórios

```mermaid
%%{init: {"theme":"base","themeVariables":{"primaryColor":"#edf4fb","primaryTextColor":"#142b4a","primaryBorderColor":"#7795b5","lineColor":"#64748b","secondaryColor":"#e7f6f3","tertiaryColor":"#fff5df","fontFamily":"Arial"}}}%%
flowchart LR
    Responsavel["Responsável"] --> AreaFamilia["Consultar estudantes vinculados"]
    AreaFamilia --> PermissaoRegistro{"Permissão familiar para consultar\nregistros habilitada?"}
    PermissaoRegistro -- "Sim" --> Boletim["Ver frequência e notas\nno boletim"]
    PermissaoRegistro -- "Não" --> SecretariaAjuda["Solicitar revisão do vínculo\nà Secretaria"]
    Aluno["Estudante"] --> PortalAluno["Consultar o próprio boletim"]
    PortalAluno --> Boletim
    EquipeEscolar["Equipe institucional autorizada"] --> Boletim
    Boletim --> Exportar["Baixar boletim PDF\nou imprimir pelo navegador"]
    Gestao["Gestão"] --> Indicadores["Consultar indicadores regionais\nagregados e exportar CSV"]
    Administrador["Administrador"] --> Indicadores
```

## Regras de decisão

1. **Acesso:** contas inativas não entram. A troca ocorre quando `must_change_password` está ativo; a senha nova deve ter no mínimo 12 caracteres e a operação registra a ciência do aviso de privacidade. Não se trata de confirmação de leitura dos termos.
2. **Escopo:** usuários escolares ficam restritos à escola vinculada; professores também precisam de associação à turma. Gestão e Administrador têm acesso global nas operações autorizadas. Responsáveis e estudantes dependem dos vínculos e permissões cadastrados.
3. **Escolas e turmas:** Gestão e Administrador podem cadastrar escolas e vincular turmas existentes sem escola. Secretaria, Gestão e Administrador podem criar turmas e associar equipe dentro do escopo permitido. Apenas Gestão/Administrador podem excluir escola/turma; a exclusão remove os dados escolares vinculados.
4. **Estudantes:** Secretaria, Coordenação, Direção e Administrador podem consultar/cadastrar/atualizar estudantes pela interface. A exclusão é restrita a Secretaria/Administrador e é bloqueada quando há dados ou acessos vinculados.
5. **Regra de evasão:** o alerta abre na terceira falta entre as três datas mais recentes com frequência registrada, considerando um registro mais recente por data. O painel mostra os dias corridos desde a primeira falta registrada; esse intervalo não equivale a dias letivos. Não consulta calendário escolar; data sem chamada não conta como falta.
6. **Acompanhamento:** Coordenação e Administrador acessam o painel de alertas conforme o escopo. A notificação pelo painel vira mensagem interna do portal e requer responsável ativo com permissão para mensagens. Telefonemas, visitas e encaminhamentos são lançados como histórico; não há envio automático para WhatsApp ou integração com Conselho Tutelar.
7. **Comunicados:** Professor, Secretaria, Coordenação, Direção e Administrador podem publicar dentro do escopo permitido; professor fica restrito às turmas atribuídas. Confirmação de leitura é explícita, não equivale a presença em reunião. Engajamento fica disponível a Direção, Coordenação, Gestão e Administrador.
8. **Chat e fórum:** responsáveis podem conversar com a equipe quando o vínculo familiar permite mensagens e dentro dos horários configurados. Estudantes participam do fórum; moderação é restrita a Professor, Coordenação, Direção, Gestão e Administrador. Responsáveis não acessam o fórum.
9. **Boletim e relatórios:** perfis institucionais autorizados consultam dentro do escopo escolar; responsáveis dependem de vínculo e permissão `can_view_records`; estudantes consultam apenas o próprio boletim. O relatório de busca ativa é preparado para impressão pelo navegador; indicadores regionais agregados e exportação CSV são restritos a Gestão/Administrador.
10. **API:** os endpoints usam autenticação Sanctum e repetem a autorização por papel/escopo. Consultar a API não amplia permissões da interface; por exemplo, frequência só pode ser criada/atualizada por Professor.
