# Prompt para protótipo Figma — Tríade Digital

## Contexto e limite

O briefing original do Figma não foi localizado nos arquivos disponíveis. Este prompt foi revisado com base nas telas, perfis e regras existentes no site. Ele orienta um protótipo coerente com o produto, mas não comprova que um arquivo/protótipo Figma foi criado ou publicado.

## Prompt

```text
Crie no Figma um protótipo responsivo, acessível e em português brasileiro para o sistema escolar “Tríade Digital”. O produto atende Professor, Coordenação, Direção, Secretaria, Gestão, Administrador, Responsável e Estudante.

OBJETIVO
Representar com fidelidade as funcionalidades existentes: painel por perfil, chamada, diário pedagógico, estudantes, escolas e turmas, alertas, comunicados, chat institucional, área da família, fórum e relatórios. Não prometa integrações ou permissões que não existem.

IDENTIDADE VISUAL
- Reproduza a identidade já usada no site: azul-marinho institucional (#142b4a), azul de apoio (#215783), verde institucional (#26734d), superfícies claras, texto escuro e estados de atenção em vermelho ou dourado.
- Mantenha os botões e ações consistentes com sua finalidade; evite destacar uma ação secundária com uma cor isolada.
- Use tipografia legível, hierarquia clara, espaçamento consistente, bordas discretas e densidade confortável.
- Priorize acessibilidade: contraste adequado, foco de teclado, labels associados a campos, mensagens de erro, ícones acompanhados por texto e estados que não dependam só de cor.
- Crie layouts desktop de 1440 px e mobile de 390 px, usando Auto Layout e componentes reutilizáveis.
- Use apenas dados fictícios em português; não invente dados pessoais reais.

TELAS E ESTADOS
1. Login e troca de senha
   - Apresente o acesso institucional, campos de e-mail e senha, validação, erro de credenciais e troca obrigatória de senha quando solicitada.

2. Painel inicial por perfil
   - Mostre navegação, identificação do perfil e indicadores permitidos para aquela conta.
   - Não mostre ações administrativas a perfis sem autorização.

3. Diário de classe e acompanhamento pedagógico (Professor)
   - Chamada de turma e data, lista de estudantes ativos e estados Presente, Ausente e Justificada.
   - Conteúdos, notas e ocorrências do estudante.
   - Exiba somente turmas associadas ao Professor e estados de validação, confirmação e erro.

4. Gestão de estudantes
   - Busca, lista, cadastro e edição de estudante, turma, situação e contatos familiares.
   - A Secretaria, Direção e Coordenação podem consultar, cadastrar e atualizar dentro do escopo escolar.
   - A exclusão é limitada à Secretaria e ao Administrador e deve mostrar confirmação e bloqueio quando houver dados vinculados.

5. Escolas, turmas e equipe
   - Cadastro e associação de escolas, turmas e equipe conforme o perfil.
   - A exclusão de escola/turma é restrita a Gestão e ao Administrador e deve explicar as consequências antes da confirmação.

6. Painel de evasão e busca ativa
   - Acesso da Coordenação, limitado à escola, e do Administrador, com escopo de rede. Não apresentar a Direção como autorizada nesta versão.
   - Lista de alertas abertos com estudante, turma, descrição, datas e acompanhamento.
   - Destaque os alertas com texto, ícone e cor; inclua estado vazio.
   - Permita registrar ações e encerrar alerta.
   - “Notificar responsável” envia uma mensagem pelo chat institucional somente quando existe conta familiar ativa e autorizada. Não abrir WhatsApp nem simular envio externo.
   - Inclua relatório imprimível sem expor informação pessoal desnecessária.

7. Mural e publicação de comunicados
   - Mural com título, conteúdo, autor, data, público e estados de leitura.
   - Estudantes e responsáveis veem apenas comunicados autorizados ao seu vínculo e podem confirmar a leitura.
   - Secretaria, Direção, Coordenação e Administrador publicam dentro do escopo permitido.
   - Professor publica somente para turma à qual está associado.
   - Um comunicado pode ter público específico de escola, turma ou estudante; mostre validação e confirmação de publicação.

8. Comunicação com famílias
   - Conversas entre equipe autorizada e responsáveis com vínculo ativo e permissão para receber mensagens.
   - Inclua horários de atendimento e estados de conversa; não mostrar acesso ao chat para Estudante.

9. Área da família e boletim
   - Responsável consulta somente estudantes vinculados e dados liberados pelas permissões familiares.
   - Estudante consulta somente o próprio boletim e comunicados autorizados.

10. Fórum de estudos
   - Acesso para Professor, Coordenação, Direção, Gestão, Administrador e Estudante.
   - Responsável e Secretaria não têm acesso ao fórum.
   - Inclua criação de tópico, respostas e moderação conforme perfil.

11. Relatórios regionais e contas
   - Relatórios regionais e exportação permitidos à Gestão e Administração, com dados agregados.
   - Gerenciamento de senhas temporárias permitido apenas ao Administrador.

PROTÓTIPO
- Crie fluxos clicáveis coerentes com as permissões por perfil.
- Inclua estados vazios, de carregamento, validação, sucesso e erro.
- Mostre claramente confirmação antes de exclusões permanentes.
- Identifique como “conceito” qualquer tela ou ação que venha a ser adicionada além do comportamento atual do site.
```

## Revisão antes de publicar

Compare o protótipo produzido com o [manual do usuário](../05-manuais/manual-usuario.md), com as permissões implementadas e com o site atual. O link do arquivo Figma final e a aprovação do briefing original ainda precisam ser registrados pela equipe, se forem exigidos na entrega.
