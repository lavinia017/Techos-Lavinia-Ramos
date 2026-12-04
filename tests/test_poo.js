const Usuario = require('../src/models/Usuario');
const Equipamento = require('../src/models/Equipamento');
const OrdemServico = require('../src/models/OrdemServico');

console.log("=== INICIANDO TESTE DE INSTANCIAÇÃO POO - TECHOS ===");

const user = new Usuario(1, "Carlos Admin", "carlos@techos.com", "$2y$10$xyz...", "admin");
const eqp = new Equipamento(1, 10, "Notebook", "Dell", "Latitude 3420", "SN123456", "Não liga após queda de energia");
const os = new OrdemServico(1, 10, 1, "Notebook não carrega");

console.log("Usuário instanciado:", user);
console.log("Equipamento instanciado:", eqp);
console.log("OS Inicial:", os);

os.atualizarStatus("CONCLUIDA", "Substituição do conector de carga realizada com sucesso.", 150.00);
console.log("OS Atualizada:", os);

console.log("=== TESTES EXECUTADOS COM SUCESSO ===");
