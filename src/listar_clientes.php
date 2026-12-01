<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}
require_once 'config/db.php';
$clientes = $pdo->query("SELECT * FROM clientes ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Clientes Cadastrados — TechOS</title>
    <link rel="stylesheet" href="views/css/style.css">
</head>
<body>
    <header>
        <h2>TechOS | Lavínia Ramos</h2>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="novo_cliente.php">+ Novo Cliente</a>
        </nav>
    </header>
    <main>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h2>Lista de Clientes</h2>
            <a href="novo_cliente.php" class="btn">+ Cadastrar Cliente</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Razão Social / Nome</th>
                    <th>CPF/CNPJ</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $c): ?>
                <tr>
                    <td><strong>#<?= $c['id'] ?></strong></td>
                    <td><?= htmlspecialchars($c['nome_razao_social']) ?></td>
                    <td><?= htmlspecialchars($c['cpf_cnpj']) ?></td>
                    <td><?= htmlspecialchars($c['telefone']) ?></td>
                    <td><?= htmlspecialchars($c['email']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
