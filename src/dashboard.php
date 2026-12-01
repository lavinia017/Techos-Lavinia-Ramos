<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}
require_once 'config/db.php';

// Contadores para o Dashboard
$totalOS = $pdo->query("SELECT COUNT(*) FROM ordens_servico")->fetchColumn();
$abertas = $pdo->query("SELECT COUNT(*) FROM ordens_servico WHERE status = 'Aberta'")->fetchColumn();
$concluidas = $pdo->query("SELECT COUNT(*) FROM ordens_servico WHERE status = 'Concluída'")->fetchColumn();

// Listagem de OS com nome do cliente
$sql = "SELECT os.*, c.nome_razao_social AS cliente_nome 
        FROM ordens_servico os 
        JOIN clientes c ON os.cliente_id = c.id 
        ORDER BY os.id DESC";
$ordens = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — TechOS</title>
    <link rel="stylesheet" href="views/css/style.css">
</head>
<body>
    <header>
        <h2>TechOS | Lavínia Ramos</h2>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="listar_clientes.php">Clientes</a>
            <a href="listar_equipamentos.php">Equipamentos</a>
            <a href="nova_os.php">+ Nova OS</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>
    <main>
        <div class="dashboard-grid">
            <div class="card">
                <h3>Total de Ordens</h3>
                <div class="numero"><?= $totalOS ?></div>
            </div>
            <div class="card">
                <h3>Em Aberto</h3>
                <div class="numero"><?= $abertas ?></div>
            </div>
            <div class="card">
                <h3>Concluídas</h3>
                <div class="numero"><?= $concluidas ?></div>
            </div>
        </div>

        <div class="card" style="margin-bottom: 2rem; display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
            <strong style="margin-right: 10px; color: var(--text-muted);">Acesso Rápido:</strong>
            <a href="novo_cliente.php" class="btn">+ Cadastrar Cliente</a>
            <a href="listar_clientes.php" class="btn" style="background-color: #334155;">Listar Clientes</a>
            <a href="novo_equipamento.php" class="btn">+ Cadastrar Equipamento</a>
            <a href="listar_equipamentos.php" class="btn" style="background-color: #334155;">Listar Equipamentos</a>
            <a href="nova_os.php" class="btn">+ Abrir Nova OS</a>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2>Ordens de Serviço Recentes</h2>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Cliente</th>
                    <th>Equipamento</th>
                    <th>Problema Relatado</th>
                    <th>Status</th>
                    <th>Abertura</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ordens as $os): ?>
                <tr>
                    <td><strong>#<?= $os['id'] ?></strong></td>
                    <td><?= htmlspecialchars($os['cliente_nome']) ?></td>
                    <td><?= htmlspecialchars($os['equipamento']) ?></td>
                    <td><?= htmlspecialchars($os['descricao_problema']) ?></td>
                    <td><span class="badge badge-aberta"><?= htmlspecialchars($os['status']) ?></span></td>
                    <td><?= date('d/m/Y H:i', strtotime($os['data_abertura'])) ?></td>
                    <td>
                        <a href="editar_os.php?id=<?= $os['id'] ?>" class="btn" style="padding: 6px 12px; font-size: 0.85rem;">Editar / Laudo</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
