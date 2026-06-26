<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../classes/Admin.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$mensagem = '';
$erro     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome'] ?? '');
    $nif      = trim($_POST['nif'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nome && $email && $password) {
        try {
            $admin   = new Admin();
            $admin->criarCliente($nome, $nif, $email, $password);
            $mensagem = "Cliente '$nome' criado com sucesso!";
        } catch (PDOException $e) {
            $erro = $e->getCode() === '23000'
                ? 'Já existe um cliente com esse email.'
                : 'Erro ao criar cliente: ' . $e->getMessage();
        }
    } else {
        $erro = 'Preencha todos os campos obrigatórios (nome, email, palavra-passe).';
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevBank - Novo Cliente</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-dashboard">
    <header class="topbar">
        <h1>DevBank <span>Novo Cliente</span></h1>
        <div class="topbar-right">
            <a href="dashboard.php" class="btn btn-sm">Voltar</a>
            <a href="logout.php" class="btn btn-sm">Sair</a>
        </div>
    </header>

    <main class="container">
        <div class="card form-card">
            <?php if ($mensagem): ?>
                <div class="alert alert-success"><?= htmlspecialchars($mensagem) ?></div>
            <?php endif; ?>
            <?php if ($erro): ?>
                <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="nome">Nome completo *</label>
                    <input type="text" id="nome" name="nome" required>
                </div>
                <div class="form-group">
                    <label for="nif">NIF</label>
                    <input type="text" id="nif" name="nif" maxlength="9">
                </div>
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Palavra-passe *</label>
                    <input type="password" id="password" name="password" required minlength="4">
                </div>
                <button type="submit" class="btn btn-primary btn-full">Criar Cliente</button>
            </form>
        </div>
    </main>
</body>
</html>
