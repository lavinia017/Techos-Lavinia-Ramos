CREATE DATABASE IF NOT EXISTS techos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE techos;

-- 1. Tabela de Usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(120) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    perfil ENUM('admin', 'tecnico') DEFAULT 'admin'
);

-- 2. Tabela de Clientes
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_razao_social VARCHAR(150) NOT NULL,
    nome VARCHAR(150) NOT NULL,
    cpf_cnpj VARCHAR(20) UNIQUE NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    endereco TEXT,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabela de Equipamentos
CREATE TABLE IF NOT EXISTS equipamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    tipo VARCHAR(50) NULL,
    marca VARCHAR(50) NULL,
    modelo VARCHAR(100) NOT NULL,
    numero_serie VARCHAR(80) UNIQUE,
    problema_relatado TEXT NULL,
    descricao_problema TEXT NULL,
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes (id) ON DELETE CASCADE
);

-- 4. Tabela de Ordens de Serviço (OS)
CREATE TABLE IF NOT EXISTS ordens_servico (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    equipamento_id INT NULL,
    usuario_id INT NOT NULL,
    equipamento VARCHAR(100) NOT NULL,
    descricao_problema TEXT NOT NULL,
    defeito_relatado TEXT NULL,
    laudo_tecnico TEXT,
    valor_servico DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('Aberta', 'Em Análise', 'Aguardando Peça', 'Concluída', 'Cancelada', 'EM_ANDAMENTO') DEFAULT 'Aberta',
    data_abertura TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_fechamento TIMESTAMP NULL,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (equipamento_id) REFERENCES equipamentos(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Dados Iniciais (Seed) - Ignora se já existirem
INSERT IGNORE INTO usuarios (id, nome, email, senha, perfil) 
VALUES (1, 'Administrador', 'admin@techos.com', '123456', 'admin');

INSERT IGNORE INTO clientes (id, nome_razao_social, nome, cpf_cnpj, telefone, email, endereco) VALUES
(1, 'Indústria Pernambucana Ltda', 'Indústria Pernambucana Ltda', '12.345.678/0001-90', '(81) 99999-1111', 'contato@industriape.com', 'Av. Principal, 100 - Belo Jardim'),
(2, 'Comércio Belo Jardim S/A', 'Comércio Belo Jardim S/A', '98.765.432/0001-12', '(81) 98888-2222', 'suporte@comerciobj.com', 'Rua do Comércio, 500 - Belo Jardim');

INSERT IGNORE INTO equipamentos (id, cliente_id, tipo, marca, modelo, numero_serie, problema_relatado, descricao_problema) VALUES
(1, 1, 'Servidor', 'Dell', 'PowerEdge T40', 'SN-BR-2026-001', 'Servidor não liga após queda de energia.', 'Servidor não liga após queda de energia.'),
(2, 2, 'Workstation', 'Lenovo', 'ThinkStation', 'SN-BR-2026-002', 'Lentidão extrema ao abrir softwares de projeto.', 'Lentidão extrema ao abrir softwares de projeto.');

INSERT IGNORE INTO ordens_servico (id, cliente_id, equipamento_id, usuario_id, equipamento, descricao_problema, defeito_relatado, status) VALUES
(1, 1, 1, 1, 'Servidor Dell PowerEdge T40', 'Servidor não liga após queda de energia.', 'Servidor não liga após queda de energia.', 'Aberta'),
(2, 2, 2, 1, 'Workstation Lenovo ThinkStation', 'Lentidão extrema ao abrir softwares de projeto.', 'Lentidão extrema ao abrir softwares de projeto.', 'Em Análise');
