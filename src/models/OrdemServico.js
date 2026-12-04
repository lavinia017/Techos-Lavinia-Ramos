class OrdemServico {
  constructor(id, clienteId, equipamentoId, descricaoDefeito) {
    this.id = id;
    this.clienteId = clienteId;
    this.equipamentoId = equipamentoId;
    this.descricaoDefeito = descricaoDefeito;
    this.status = 'ABERTA';
    this.laudoTecnico = '';
    this.valorServico = 0.0;
    this.dataAbertura = new Date();
    this.dataFechamento = null;
  }

  atualizarStatus(novoStatus, laudo = '', valor = 0.0) {
    this.status = novoStatus;
    this.laudoTecnico = laudo;
    this.valorServico = valor;
    if (novoStatus === 'CONCLUIDA') {
      this.dataFechamento = new Date();
    }
  }
}

module.exports = OrdemServico;
