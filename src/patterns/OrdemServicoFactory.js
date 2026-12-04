const OrdemServico = require('../models/OrdemServico');

class OrdemServicoFactory {
  static criarOS(tipo, id, clienteId, equipamentoId, descricaoDefeito) {
    switch (tipo) {
      case 'URGENTE':
        const osUrgente = new OrdemServico(id, clienteId, equipamentoId, `[URGENTE] ${descricaoDefeito}`);
        return osUrgente;
      case 'PADRAO':
      default:
        return new OrdemServico(id, clienteId, equipamentoId, descricaoDefeito);
    }
  }
}

module.exports = OrdemServicoFactory;
