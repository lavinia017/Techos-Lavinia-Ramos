const Usuario = require('../src/models/Usuario');
const Cliente = require('../src/models/Cliente');
const Equipamento = require('../src/models/Equipamento');
const OrdemServico = require('../src/models/OrdemServico');

console.log("=== TESTANDO ENCAPSULAMENTO E VALIDAÇÕES — TECHOS ===");

try {
  const user = new Usuario(1, "Maria Tech", "maria@techos.com", "$2y$10$hashsecreto");
  console.log("Usuário criado com sucesso:", user.email);
  // Tentando acessar atributo privado diretamente geraria erro de sintaxe. Acesso via método:
  console.log("Hash protegido recuperado via getter:", user.getSenhaHash());
} catch (e) {
  console.error(e.message);
}

try {
  // Testando validação de status inválido em OS
  const os = new OrdemServico(1, 5, 2, "Tela quebrada");
  os.atualizarStatus("STATUS_INVALIDO");
} catch (e) {
  console.log("Validação de status bloqueada com sucesso:", e.message);
}

console.log("=== TESTES DE ENCAPSULAMENTO FINALIZADOS ===");
