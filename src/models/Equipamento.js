class Equipamento {
  constructor(id, clienteId, tipo, marca, modelo, numeroSerie, problemaRelatado) {
    this.id = id;
    this.clienteId = clienteId;
    this.tipo = tipo;
    this.marca = marca;
    this.modelo = modelo;
    this.numeroSerie = numeroSerie;
    this.problemaRelatado = problemaRelatado;
  }
}

module.exports = Equipamento;
