<?php
session_start();
require_once 'config/db.php';

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && ($senha === $user['senha'] || password_verify($senha, $user['senha']))) {
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nome'] = $user['nome'];
        header('Location: dashboard.php');
        exit;
    } else {
        $erro = 'E-mail ou senha inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — TechOS</title>
    <link rel="stylesheet" href="views/css/style.css">
</head>
<body>
    <div class="card login-box">
        <h2 style="margin-bottom: 1rem; color: var(--primary);">TechOS — Acesso</h2>
        <?php if ($erro): ?>
            <p style="color: #dc2626; margin-bottom: 1rem;"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email" value="admin@techos.com" required>
            </div>
            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" value="123456" required>
            </div>
            <button type="submit" class="btn" style="width: 100%;">Entrar no Sistema</button>
        </form>
    </div>
</body>
</html>
