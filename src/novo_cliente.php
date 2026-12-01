<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}
require_once 'config/db.php';

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome_razao = $_POST['nome_razao_social'];
    $nome = $_POST['nome'];
    $cpf_cnpj = $_POST['cpf_cnpj'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];
    $endereco = $_POST['endereco'];

    $stmt = $pdo->prepare("INSERT INTO clientes (nome_razao_social, nome, cpf_cnpj, telefone, email, endereco) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$nome_razao, $nome, $cpf_cnpj, $telefone, $email, $endereco])) {
        header('Location: listar_clientes.php');
        exit;
    } else {
        $mensagem = "Erro ao cadastrar cliente.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Cliente — TechOS</title>
    <link rel="stylesheet" href="views/css/style.css">
</head>
<body>
    <header>
        <h2>TechOS | Lavínia Ramos</h2>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="listar_clientes.php">Listar Clientes</a>
        </nav>
    </header>
    <main>
        <div class="card" style="max-width: 650px; margin: 0 auto;">
            <h2 style="margin-bottom: 1.5rem; color: var(--primary);">Cadastrar Novo Cliente</h2>
            <?php if ($mensagem): ?>
                <p style="color: red; margin-bottom: 1rem;"><?= $mensagem ?></p>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Nome / Razão Social</label>
                    <input type="text" name="nome_razao_social" required>
                </div>
                <div class="form-group">
                    <label>Nome de Contato</label>
                    <input type="text" name="nome" required>
                </div>
                <div class="form-group">
                    <label>CPF / CNPJ</label>
                    <input type="text" name="cpf_cnpj" required>
                </div>
                <div class="form-group">
                    <label>Telefone</label>
                    <input type="text" name="telefone" required>
                </div>
                <div class="form-group">
                    <label>E-mail</label>
                    <input type="email" name="email">
                </div>
                <div class="form-group">
                    <label>Endereço</label>
                    <textarea name="endereco" rows="3"></textarea>
                </div>
                <button type="submit" class="btn">Salvar Cliente</button>
            </form>
        </div>
    </main>
</body>
</html>
