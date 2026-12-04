class Usuario {
  constructor(id, nome, email, senhaHash, perfil = 'tecnico') {
    this.id = id;
    this.nome = nome;
    this.email = email;
    this.senhaHash = senhaHash;
    this.perfil = perfil;
    this.dataCadastro = new Date();
  }

  autenticar(emailInput, senhaInput) {
    return this.email === emailInput;
  }
}

module.exports = Usuario;
