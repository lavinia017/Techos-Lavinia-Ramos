# Requisitos Não Funcionais (RNF) — TechOS

- **RNF01 [Desempenho]:** Endpoints da API devem responder em até 250ms sob 50 requisições simultâneas.
- **RNF02 [Segurança - OWASP]:** Senhas armazenadas com hash bcrypt/password_hash (custo >= 10).
- **RNF03 [Segurança - JWT]:** Rotas privadas exigem token Bearer JWT com expiração de 8 horas.
- **RNF04 [Acessibilidade - WCAG 2.1]:** Contraste mínimo de 4.5:1 e navegação completa via teclado.
- **RNF05 [Confiabilidade]:** Disponibilidade mínima de 99.9% em ambiente de homologação.
- **RNF06 [Manutenibilidade]:** Código estruturado em arquitetura em camadas com separação clara de responsabilidades.
- **RNF07 [Portabilidade]:** Compatibilidade com navegadores modernos (Chrome, Firefox, Edge) e servidores PHP 8.2+.
- **RNF08 [Compatibilidade]:** Suporte a banco de dados relacional MySQL 8.0+ via PDO.
