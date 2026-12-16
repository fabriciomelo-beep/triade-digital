# Marco 3.4 — roteiro do pitch de 3–5 minutos

**Duração planejada:** 4 minutos e 35 segundos  
**Revisão:** 16/12/2026  
**Estado:** roteiro preparado; gravação e publicação ainda pendentes.

## Objetivo e estrutura

O pitch deve cobrir explicitamente **problema/BRD, solução, demonstração e impacto**. O texto abaixo propõe aproximadamente 4min35s; ensaie com cronômetro e mantenha a gravação final entre 3 e 5 minutos.

## Preparação

- Use uma cópia local ou ambiente de demonstração com dados sintéticos e conta de cada perfil necessário.
- Confirme login, vínculos de turma, comunicado e dados exibidos antes de gravar; não use informações reais de estudantes ou responsáveis.
- A aplicação local está em `http://127.0.0.1:8000`. Não a apresente como URL pública ou produção.
- O pitch final precisa apontar para a URL de produção real depois que ela existir e passar smoke tests. Enquanto não houver URL, declare a publicação pendente.
- Não mostre senhas, tokens, telefones ou dados pessoais. Troque de perfil explicitamente quando abrir uma área restrita.
- A regra local usa as três datas mais recentes com chamada registrada; não diga que valida consecutividade em calendário escolar. Não prometa integração com WhatsApp nem impacto medido.

## Roteiro cronometrado

### 00:00–00:35 — Problema e contexto do BRD

**Mostrar:** título do projeto ou página inicial.

**Falar:**  
“O Tríade Digital parte de um problema identificado no briefing do projeto: informações de rotina escolar podem ficar dispersas entre registros, avisos e contatos, dificultando o acompanhamento oportuno. O BRD descreve a necessidade de apoiar professores, coordenação, direção, secretaria, gestão e famílias com acesso adequado a cada perfil. O objetivo aqui é demonstrar a solução proposta, não afirmar que já medimos uma redução de evasão.”

### 00:35–01:05 — Solução

**Mostrar:** acesso e navegação principal, ocultando credenciais.

**Falar:**  
“A aplicação reúne diário de classe, frequência, acompanhamento de alertas, comunicados e comunicação institucional. O servidor restringe operações por perfil e escopo escolar ou de turma. Os registros apresentados nesta demonstração são fictícios. O ambiente público de produção ainda precisa ser publicado e validado.”

### 01:05–01:45 — Demonstração: painel e chamada

**Mostrar:** conta Professor, painel inicial, turma vinculada e Diário de Classe. Mostrar estudantes já carregados como presentes e alterar um estado na demonstração.

**Falar:**  
“No painel do Professor, o acesso rápido leva às turmas vinculadas. No Diário de Classe, a lista mostra os estudantes ativos e inicia com presença marcada; o professor registra a situação e pode corrigir a chamada da mesma data. O acesso a uma turma não atribuída é bloqueado.”

**Ação:** se salvar, faça isso somente com banco descartável ou dados sintéticos que a equipe possa restaurar. Não grave sobre dados reais.

### 01:45–02:25 — Demonstração: alerta e busca ativa

**Mostrar:** trocar para Coordenação e abrir o painel de alertas. Exibir um alerta preparado por frequências sintéticas e o histórico de acompanhamento.

**Falar:**  
“O fluxo local abre ou atualiza um alerta quando as três datas mais recentes com chamadas registradas estão como ausentes. A Coordenação pode acompanhar o caso e registrar ações no histórico; a mensagem demonstrada é interna ao portal. A regra ainda precisa ser alinhada ao critério acadêmico de faltas consecutivas e calendário letivo antes do aceite final.”

### 02:25–03:05 — Demonstração: comunicados

**Mostrar:** abrir um comunicado de demonstração, seu público e a confirmação de leitura. Não publique um aviso em ambiente compartilhado durante a gravação.

**Falar:**  
“Os comunicados podem ser direcionados conforme as permissões e o público selecionado. A confirmação de leitura fica associada à conta, permitindo acompanhar o recebimento sem confundir leitura com presença em uma reunião. O chat disponível é institucional e interno; não há envio via WhatsApp.”

### 03:05–03:40 — Proteção de dados e validação

**Mostrar:** apenas tela de acesso ou um relatório agregado, sem nomes/contatos.

**Falar:**  
“As permissões são verificadas no servidor, e os relatórios regionais trabalham com dados agregados e supressão de grupos pequenos. Os testes locais cobrem cenários de chamada, autorização, comunicados e relatórios. Ainda há critérios em aberto, incluindo justificativa por período, transferência com histórico, janelas fixas do chat e moderação por convite no fórum.”

### 03:40–04:20 — Impacto esperado e limites

**Mostrar:** resumo visual do fluxo professor → acompanhamento → comunicação.

**Falar:**  
“O impacto esperado é reduzir a fragmentação do acompanhamento e ajudar a equipe a identificar situações que merecem contato humano mais cedo. Isso é uma intenção do projeto, não um resultado quantitativo comprovado: ainda não há piloto institucional, avaliação com usuários ou métrica de impacto. O uso de dados reais depende de implantação segura, validação institucional e controles de privacidade.”

### 04:20–04:35 — Encerramento

**Mostrar:** marca e endereço de produção, somente se já estiver operacional e validado; caso contrário, encerrar sem inventar URL.

**Falar:**  
“Esse é o Tríade Digital: uma proposta de acompanhamento escolar integrado, com limites de acesso e pontos de melhoria documentados. Obrigado.”

## Checklist de gravação e publicação

- [ ] Confirmar autorização para publicar o vídeo e usar marcas/imagens.
- [ ] Confirmar a URL de produção; realizar smoke tests e não substituir por endereço local.
- [ ] Verificar duração final entre 3 e 5 minutos e presença das quatro partes: BRD/problema, solução, demonstração e impacto.
- [ ] Rever a gravação inteira: dados fictícios, nenhum segredo e nenhum resultado encenado.
- [ ] Publicar no destino indicado pela instituição e registrar o link nesta pasta e no checklist final.

Um clipe técnico curto, se criado para demonstrar uma tela, é material suplementar e **não substitui** este pitch obrigatório.
