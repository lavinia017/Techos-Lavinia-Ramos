# Sistema TechOS — Gestão de Ordens de Serviço

Projeto desenvolvido de forma individual e autónoma na Unidade Curricular de **Desenvolvimento de Sistemas** (200h / 40 Encontros), com o objetivo de construir e publicar um sistema completo de gestão de ordens de serviço.

## Identificação
* **Aluna:** Lavínia Ramos dos Santos Bezerra
* **Instituição:** SENAI PE - Unidade Belo Jardim
* **Curso:** Técnico em Desenvolvimento de Sistemas
* **Docente Responsável:** Ryan Oliveira

## Arquitetura do Sistema
O sistema segue a arquitetura cliente-servidor em 3 camadas:
1. **Frontend (Camada de Apresentação):** HTML5 semântico, CSS3 responsivo e JavaScript (ES6+) comunicando via requisições HTTP/JSON assíncronas.
2. **Backend (Camada de Negócio / API REST):** PHP 8 (via XAMPP) / Node.js responsável pela validação das regras de negócio, autenticação JWT e controlo de acesso.
3. **Banco de Dados (Camada de Persistência):** MySQL Server (porta 3306) para armazenamento relacional de utilizadores, clientes, equipamentos e ordens de serviço.

## Estrutura do Repositório
* `/docs` — Documentação técnica, diagramas, requisitos e scripts SQL.
* `/src` — Código-fonte da aplicação estruturado em MVC.
* `/tests` — Testes automatizados de integração.
