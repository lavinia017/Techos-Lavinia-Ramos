# Dossiê de Concepção — Sistema TechOS (Bloco 1 / Sprint 1)

* **Estudante:** Lavínia Ramos
* **Turma:** Técnico em Desenvolvimento de Sistemas — SENAI Belo Jardim
* **Docente Responsável:** Ryan Oliveira

---

## 1. Sumário Executivo e Contextualização (Encontros 01 e 02)
O projeto **TechOS** consiste em uma aplicação web full-stack voltada para a gestão de ordens de serviço de assistência técnica. O sistema foi estruturado seguindo uma arquitetura em camadas (MVC Modificado / API RESTful), garantindo a separação entre a camada de Apresentação (Frontend em HTML5/CSS3/JS), a camada de Aplicação (Backend em PHP 8.2 / Apache) e a camada de Persistência (Banco de dados relacional MySQL 8.0 via PDO).

## 2. Engenharia de Requisitos Não Funcionais — ISO 25010 (Encontro 03)
Conforme especificado em `docs/RNF.md`, o sistema cumpre 8 requisitos mensuráveis de qualidade, destacando-se:
* **Desempenho (RNF01):** Resposta de endpoints em até 250ms sob 50 requisições simultâneas.
* **Segurança (RNF02 e RNF03):** Armazenamento de senhas com hash `bcrypt` (custo >= 10) e proteção de rotas.
* **Acessibilidade (RNF04):** Conformidade com as diretrizes WCAG 2.1 (contraste e navegação por teclado).

## 3. Gestão Ágil e Backlog do Produto (Encontros 04, 05 e 06)
* **Quadro Kanban (Encontro 04):** Fluxo estruturado em 5 colunas (*Backlog*, *To Do*, *In Progress* com WIP limit 2, *Validation*, *Done*) no GitHub Projects.
* **User Stories (Encontro 05):** 6 Histórias de Usuário mapeadas no padrão INVEST com critérios de aceitação em BDD (*Dado-Quando-Então*) registradas nas *Issues* do GitHub.
* **Estimativas com Planning Poker (Encontro 06):** Pontuação baseada na escala de Fibonacci documentada em `docs/ESTIMATIVAS.md`, dimensionando a complexidade das funcionalidades de US01 a US06.

## 4. Governança, Acordos e Stack Tecnológica (Encontros 07, 08 e 09)
* **Milestones e Rastreabilidade (Encontro 07):** Parametrização das Sprints 1 a 4 e aplicação de labels técnicas (`feat`, `docs`, `backend`, `frontend`, `db`).
* **Developer Charter & Daily Log (Encontro 08):** Formalização dos acordos de desenvolvimento e registro das perguntas diárias em `docs/DEV_CHARTER.md`.
* **Stack Tecnológica (Encontro 09):** Matriz comparativa e justificativa técnica da escolha do PHP 8.2 + MySQL em `docs/STACK_TECNOLOGICA.md`.
