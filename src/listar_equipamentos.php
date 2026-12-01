<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}
require_once 'config/db.php';

$sql = "SELECT eq.*, c.nome_razao_social AS cliente_nome 
        FROM equipamentos eq 
        JOIN clientes c ON eq.cliente_id = c.id 
        ORDER BY eq.id DESC";
$equipamentos = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Equipamentos Cadastrados — TechOS</title>
    <link rel="stylesheet" href="views/css/style.css">
</head>
<body>
    <header>
        <h2>TechOS | Lavínia Ramos</h2>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="novo_equipamento.php">+ Novo Equipamento</a>
        </nav>
    </header>
    <main>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h2>Lista de Equipamentos</h2>
            <a href="novo_equipamento.php" class="btn">+ Cadastrar Equipamento</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Cliente</th>
                    <th>Tipo / Modelo</th>
                    <th>Marca</th>
                    <th>Nº Série</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipamentos as $e): ?>
                <tr>
                    <td><strong>#<?= $e['id'] ?></strong></td>
                    <td><?= htmlspecialchars($e['cliente_nome']) ?></td>
                    <td><?= htmlspecialchars($e['tipo']) ?> - <?= htmlspecialchars($e['modelo']) ?></td>
                    <td><?= htmlspecialchars($e['marca']) ?></td>
                    <td><?= htmlspecialchars($e['numero_serie']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
