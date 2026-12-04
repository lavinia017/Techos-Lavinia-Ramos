# Seleção de Linguagens e Stack Tecnológica — TechOS

## 1. Matriz Comparativa de Backend (Node.js vs. PHP 8)

| Critério Técnico | Node.js + Express | PHP 8.2 + Apache (XAMPP) |
| :--- | :--- | :--- |
| **Tipagem e Ecossistema** | JavaScript dinâmico (ou TypeScript); gerenciador de pacotes **NPM** com amplo ecossistema assíncrono. | Tipagem gradual evoluída (Union Types, strict_types); gerenciador **Composer** e biblioteca padrão robusta para web. |
| **Modelo de Execução** | **Event Loop assíncrono** (single-thread não bloqueante), ideal para alta concorrência de I/O. | **Request/Response isolado** gerenciado pelo servidor Apache, garantindo isolamento de memória por requisição. |
| **Integração JSON e MySQL** | Manipulação nativa de JSON em memória; conexão com MySQL via drivers externos (`mysql2` ou ORMs). | Funções nativas (`json_encode`/`json_decode`) e extensão **PDO (PHP Data Objects)** nativa com *Prepared Statements* para MySQL Workbench. |

---

## 2. Declaração Explícita da Stack Escolhida

Para o desenvolvimento do **Sistema TechOS**, foi selecionada a seguinte arquitetura tecnológica:
* **Frontend:** HTML5 semântico, CSS3 (Tema *Azultrilho Clean*) e JavaScript ES6.
* **Backend:** **PHP 8.2** executado em ambiente servidor **Apache (XAMPP)**.
* **Banco de Dados:** **MySQL 8.0** (gerenciado via MySQL Workbench / phpMyAdmin).

---

## 3. Justificativa Técnica Vinculada aos RNFs (Encontro 03)

A escolha pelo ecossistema **PHP 8.2 + MySQL (PDO)** atende diretamente aos Requisitos Não Funcionais especificados na documentação (`docs/RNF.md`):
1. **Segurança (RNF02 e RNF05 - OWASP):** O PHP oferece nativamente a função `password_hash()` com algoritmo `bcrypt` (custo >= 10) e o driver **PDO** com *Prepared Statements*, mitigando ataques de SQL Injection e garantindo a integridade das credenciais.
2. **Desempenho e Confiabilidade (RNF01 e RNF06):** A execução via Apache + PHP 8 (com OPcache) entrega tempos de resposta inferiores a 250ms nas operações CRUD de clientes, equipamentos e ordens de serviço, além de isolar falhas por requisição.
3. **Portabilidade e Manutenibilidade (RNF07, RNF08 e RNF09):** O ambiente XAMPP padroniza a implantação local e em servidores de homologação sem dependências complexas de build, facilitando a manutenção da arquitetura em camadas.
