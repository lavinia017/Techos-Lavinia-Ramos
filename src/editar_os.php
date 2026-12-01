<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}
require_once 'config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM ordens_servico WHERE id = ?");
$stmt->execute([$id]);
$os = $stmt->fetch();

if (!$os) {
    header('Location: dashboard.php');
    exit;
}

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $laudo = $_POST['laudo_tecnico'];
    $valor = $_POST['valor_servico'] ?? 0.00;
    
    $data_fechamento = ($status === 'Concluída') ? date('Y-m-d H:i:s') : $os['data_fechamento'];

    $update = $pdo->prepare("UPDATE ordens_servico SET status = ?, laudo_tecnico = ?, valor_servico = ?, data_fechamento = ? WHERE id = ?");
    if ($update->execute([$status, $laudo, $valor, $data_fechamento, $id])) {
        header('Location: dashboard.php');
        exit;
    } else {
        $mensagem = "Erro ao atualizar a Ordem de Serviço.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar OS #<?= $os['id'] ?> — TechOS</title>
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
            <h2 style="margin-bottom: 1.5rem; color: var(--primary);">Atualizar Ordem de Serviço #<?= $os['id'] ?></h2>
            <?php if ($mensagem): ?>
                <p style="color: red; margin-bottom: 1rem;"><?= $mensagem ?></p>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Equipamento</label>
                    <input type="text" value="<?= htmlspecialchars($os['equipamento']) ?>" disabled style="background: #e2e8f0;">
                </div>
                <div class="form-group">
                    <label>Descrição do Problema</label>
                    <textarea rows="3" disabled style="background: #e2e8f0;"><?= htmlspecialchars($os['descricao_problema']) ?></textarea>
                </div>
                <div class="form-group">
                    <label>Status da OS</label>
                    <select name="status" required>
                        <option value="Aberta" <?= $os['status'] === 'Aberta' ? 'selected' : '' ?>>Aberta</option>
                        <option value="Em Análise" <?= $os['status'] === 'Em Análise' ? 'selected' : '' ?>>Em Análise</option>
                        <option value="Aguardando Peça" <?= $os['status'] === 'Aguardando Peça' ? 'selected' : '' ?>>Aguardando Peça</option>
                        <option value="Concluída" <?= $os['status'] === 'Concluída' ? 'selected' : '' ?>>Concluída</option>
                        <option value="Cancelada" <?= $os['status'] === 'Cancelada' ? 'selected' : '' ?>>Cancelada</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Laudo Técnico / Solução</label>
                    <textarea name="laudo_tecnico" rows="4" placeholder="Descreva o procedimento realizado..."><?= htmlspecialchars($os['laudo_tecnico'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Valor do Serviço (R$)</label>
                    <input type="number" step="0.01" name="valor_servico" value="<?= $os['valor_servico'] ?>">
                </div>
                <button type="submit" class="btn">Atualizar OS</button>
            </form>
        </div>
    </main>
</body>
</html>
