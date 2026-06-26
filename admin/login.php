<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../classes/Admin.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $admin = Admin::login($email, $password);
    if ($admin) {
        $_SESSION['admin_id']   = $admin->getId();
        $_SESSION['admin_nome'] = $admin->getNome();
        header('Location: dashboard.php');
        exit;
    } else {
        $erro = 'Email ou palavra-passe inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevBank - Admin Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-login">
    <div class="login-container">
        <div class="login-card">
            <h1>DevBank</h1>
            <h2>Painel de Administração</h2>
            <?php if ($erro): ?>
                <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Palavra-passe</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Entrar</button>
            </form>
            <a href="../atm/index.php" class="link-atm">Simulador Multibanco</a>
        </div>
    </div>
</body>
</html>
