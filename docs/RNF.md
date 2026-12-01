# Requisitos Não Funcionais (RNF) — TechOS

Especificação dos requisitos de qualidade baseados na norma **ISO/IEC 25010**:

* **RNF01 [Desempenho — Eficiência de Performance]:** Os endpoints da API REST devem responder em até **250ms** sob uma carga de 50 requisições simultâneas.
* **RNF02 [Segurança — Confidencialidade OWASP]:** Todas as senhas de utilizadores devem ser armazenadas exclusivamente em formato de hash criptográfico forte (`password_hash` / `bcrypt` com custo mínimo >= 10).
* **RNF03 [Segurança — Autenticação JWT]:** Todas as rotas privadas de manipulação de Ordens de Serviço exigem autenticação via Token Bearer JWT com tempo de expiração configurado para **8 horas**.
* **RNF04 [Usabilidade — Acessibilidade WCAG 2.1]:** A interface web deve garantir uma taxa de contraste mínima de **4.5:1** entre texto e fundo, além de permitir navegação completa via teclado (`tabindex` e atributos `aria-label`).
* **RNF05 [Compatibilidade — Responsividade]:** O layout das telas deve adaptar-se sem quebra ou rolagem horizontal desde dispositivos móveis (**375px** de largura) até monitores desktop Full HD.
* **RNF06 [Confiabilidade — Integridade Transacional]:** Operações críticas de fechamento e faturação de Ordens de Serviço no MySQL devem utilizar transações ACID (`COMMIT` e `ROLLBACK`) para evitar inconsistência de dados.
* **RNF07 [Manutenibilidade — Arquitetura]:** O código-fonte deve seguir rigorosamente a separação de responsabilidades no padrão **MVC (Model-View-Controller)**, sem mistura de consultas SQL nas camadas de visualização.
* **RNF08 [Portabilidade — Configuração]:** Todas as credenciais sensíveis e parâmetros de conexão com o banco de dados devem ser geridos via variáveis de ambiente (`.env`), isolados do código versionado.
