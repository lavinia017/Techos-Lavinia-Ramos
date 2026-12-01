# Matriz de Decisão e Stack Tecnológica — TechOS

## Comparativo de Tecnologias Backend

| Critério Técnico | Node.js + Express | PHP 8 + Apache (XAMPP) |
| :--- | :--- | :--- |
| **Ecossistema e Pacotes** | NPM (vasto ecossistema JSON nativo) | Composer (maduro para aplicações web tradicionais) |
| **Modelo de Execução** | Event Loop assíncrono (non-blocking I/O) | Request/Response síncrono gerido pelo servidor Apache |
| **Integração com MySQL** | Excelente via `mysql2/promise` ou ORMs | Nativa e robusta via extensão **PDO** com Prepared Statements |
| **Curva de Deploy Local** | Requer terminal Node ativo na porta 3000 | Execução imediata via painel de controle do **XAMPP** |

## Decisão Oficial para o Projeto
Para o desenvolvimento do **TechOS**, adotou-se a arquitetura híbrida/modular suportada pelo ambiente **XAMPP (PHP 8 + MySQL 8)** no servidor de aplicação e persistência, integrada a uma interface web moderna em **HTML5, CSS3 e JavaScript (ES6+)**, atendendo plenamente aos requisitos de desempenho (RNF01) e segurança via PDO/JWT (RNF02/RNF03).
