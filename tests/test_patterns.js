const DatabaseSingleton = require('../src/patterns/DatabaseSingleton');
const OrdemServicoFactory = require('../src/patterns/OrdemServicoFactory');

console.log("=== TESTANDO DESIGN PATTERNS (SINGLETON & FACTORY) — TECHOS ===");

// 1. Testando o Singleton
const db1 = DatabaseSingleton.getInstance();
const db2 = DatabaseSingleton.getInstance();
console.log("Instância única do DatabaseSingleton garantida?", db1 === db2);

// 2. Testando a Factory
const novaOS = OrdemServicoFactory.criarOS('PADRAO', 1, 10, 2, "Falha na inicialização do sistema");
console.log("Ordem de Serviço criada via Factory:", novaOS);

console.log("=== TESTES DE PADRÕES DE PROJETO CONCLUÍDOS COM SUCESSO ===");
