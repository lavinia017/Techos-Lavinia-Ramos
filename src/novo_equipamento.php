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
    $tipo = $_POST['tipo'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $numero_serie = $_POST['numero_serie'];
    $problema = $_POST['problema_relatado'];

    $stmt = $pdo->prepare("INSERT INTO equipamentos (cliente_id, tipo, marca, modelo, numero_serie, problema_relatado, descricao_problema) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$cliente_id, $tipo, $marca, $modelo, $numero_serie, $problema, $problema])) {
        header('Location: listar_equipamentos.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Equipamento — TechOS</title>
    <link rel="stylesheet" href="views/css/style.css">
</head>
<body>
    <header>
        <h2>TechOS | Lavínia Ramos</h2>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="listar_equipamentos.php">Listar Equipamentos</a>
        </nav>
    </header>
    <main>
        <div class="card" style="max-width: 650px; margin: 0 auto;">
            <h2 style="margin-bottom: 1.5rem; color: var(--primary);">Cadastrar Novo Equipamento</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Cliente Proprietário</label>
                    <select name="cliente_id" required>
                        <option value="">Selecione o cliente...</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome_razao_social']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tipo de Equipamento</label>
                    <input type="text" name="tipo" placeholder="Ex: Notebook, Servidor, Impressora" required>
                </div>
                <div class="form-group">
                    <label>Marca</label>
                    <input type="text" name="marca" placeholder="Ex: Dell, HP, Lenovo">
                </div>
                <div class="form-group">
                    <label>Modelo</label>
                    <input type="text" name="modelo" placeholder="Ex: Inspiron 15" required>
                </div>
                <div class="form-group">
                    <label>Número de Série</label>
                    <input type="text" name="numero_serie" placeholder="Ex: SN-123456">
                </div>
                <div class="form-group">
                    <label>Problema Relatado</label>
                    <textarea name="problema_relatado" rows="3" placeholder="Descreva brevemente o defeito..."></textarea>
                </div>
                <button type="submit" class="btn">Salvar Equipamento</button>
            </form>
        </div>
    </main>
</body>
</html>
