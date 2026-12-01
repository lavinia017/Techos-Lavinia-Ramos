# Estimativas Técnicas e Dimensionamento (Planning Poker)

Dimensionamento de esforço das User Stories utilizando a **escala de Fibonacci** (1, 2, 3, 5, 8, 13):

| ID | User Story | Story Points | Sprint Alvo | Justificativa Técnica |
| :--- | :--- | :---: | :---: | :--- |
| **US01** | Autenticação e Controle de Acesso (Login/JWT) | **8** | Sprint 3 | Envolve criptografia de senhas, geração de tokens JWT, middleware de proteção de rotas e gestão de sessão no cliente. |
| **US02** | Cadastro e Listagem de Clientes | **3** | Sprint 3 | CRUD padrão com validação de CPF/CNPJ e máscaras de entrada no frontend. |
| **US03** | Cadastro e Vínculo de Equipamentos | **3** | Sprint 3 | Cadastro relacional vinculado ao ID do cliente e validação de número de série único. |
| **US04** | Abertura de Ordem de Serviço (OS) | **5** | Sprint 3 | Formulário composto com seleção dinâmica de cliente/equipamento, validação de regras de negócio e geração de protocolo. |
| **US05** | Atualização de Status e Laudo Técnico da OS | **5** | Sprint 4 | Exige transição controlada de estados (Aberta -> Em Análise -> Concluída) e transações SQL para integridade. |
| **US06** | Dashboard de Indicadores e Relatórios | **5** | Sprint 4 | Consultas SQL agregadas (`COUNT`, `GROUP BY`) para exibição dinâmica de métricas por status. |
