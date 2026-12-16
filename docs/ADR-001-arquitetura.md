# ADR-001 — Arquitetura da aplicação

- **Status:** proposta revisada para validação
- **Data:** 20/11/2026 — revisão de 02/12/2026
- **Contexto:** o Projeto 10 requer uma plataforma web de acompanhamento escolar, desenvolvida pelo grupo do projeto, e com escopo compatível com os marcos acadêmicos.
- **Decisão:** utilizar PHP 8.2+, MySQL, PDO e arquitetura MVC, com interface HTML, CSS, JavaScript e Bootstrap.
- **Organização:** separar responsabilidades em Models (dados e regras), Views (apresentação), Controllers (fluxo da aplicação) e camada de configuração/infraestrutura.
- **Ambiente local:** XAMPP.
- **Justificativa:** a stack permite desenvolvimento incremental, uso de tecnologias acessíveis no contexto acadêmico e implantação em hospedagens compatíveis com PHP/MySQL.
- **Consequências:** será necessário implementar roteamento, validação, tratamento de erros, autenticação, autorização e proteção contra CSRF. Segredos e credenciais não serão versionados.
- **Revisão:** esta decisão poderá ser atualizada caso os requisitos ou o ambiente de implantação exijam mudanças.

## Alternativas consideradas na revisão

| Alternativa | Avaliação |
|---|---|
| PHP sem separação MVC | Menor estrutura inicial, porém maior acoplamento e dificuldade de manutenção. |
| Python com framework web | Alternativa viável, mas não corresponde à stack PHP escolhida para o projeto. |
| PHP com framework completo | Oferece recursos integrados, mas introduz dependências e curva de aprendizagem adicionais. |
| PHP/PDO com MVC | Proposta selecionada: separação de responsabilidades e desenvolvimento incremental compatível com o contexto acadêmico. |

A comparação é uma justificativa técnica retrospectiva da revisão, não registro de testes de desempenho. A decisão permanece sujeita à validação docente.

## C4 simplificado — contexto e contêineres

~~~mermaid
flowchart TD
  U[Professor / Coordenação / Direção / Secretaria / Gestão] -->|HTTPS em produção| W[Aplicação web PHP MVC / Apache]
  R[Estudantes e responsáveis - acesso a validar] --> W
  W -->|PDO / consultas parametrizadas| D[(MySQL)]
  G[GitHub - código versionado] -. pipeline previsto Marco 3 .-> H[Hospedagem staging / produção]
  H -. executa .-> W
~~~

Local: navegador → Apache/PHP no XAMPP → MySQL. Produção: hospedagem PHP/MySQL com HTTPS, credenciais externas ao repositório e acesso restrito ao banco. Provedor e pipeline ainda não definidos; diagrama representa arquitetura proposta, não infraestrutura implantada.
