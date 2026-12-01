<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}
require_once 'config/db.php';

$clientes = $pdo->query("SELECT id, nome_razao_social FROM clientes ORDER BY nome_razao_social")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente_id = $_POST['cliente_id'];
    $equipamento = $_POST['equipamento'];
    $descricao = $_POST['descricao_problema'];
    $usuario_id = $_SESSION['usuario_id'];

    $stmt = $pdo->prepare("INSERT INTO ordens_servico (cliente_id, usuario_id, equipamento, descricao_problema, defeito_relatado, status) VALUES (?, ?, ?, ?, ?, 'Aberta')");
    $stmt->execute([$cliente_id, $usuario_id, $equipamento, $descricao, $descricao]);

    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova OS — TechOS</title>
    <link rel="stylesheet" href="views/css/style.css">
</head>
<body>
    <header>
        <h2>TechOS | Lavínia Ramos</h2>
        <nav>
            <a href="dashboard.php">Voltar ao Dashboard</a>
        </nav>
    </header>
    <main>
        <div class="card" style="max-width: 650px; margin: 0 auto;">
            <h2 style="margin-bottom: 1.5rem;">Abrir Nova Ordem de Serviço</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Cliente</label>
                    <select name="cliente_id" required>
                        <option value="">Selecione um cliente...</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome_razao_social']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Equipamento (Marca / Modelo)</label>
                    <input type="text" name="equipamento" placeholder="Ex: Notebook Dell Inspiron 15" required>
                </div>
                <div class="form-group">
                    <label>Descrição do Problema</label>
                    <textarea name="descricao_problema" rows="4" placeholder="Descreva o defeito relatado pelo cliente..." required></textarea>
                </div>
                <button type="submit" class="btn">Registrar Ordem de Serviço</button>
            </form>
        </div>
    </main>
</body>
</html>
