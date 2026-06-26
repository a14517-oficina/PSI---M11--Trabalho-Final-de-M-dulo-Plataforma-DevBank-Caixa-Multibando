<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../classes/Admin.php';
require_once __DIR__ . '/../classes/Conta.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$clientes = Admin::listarClientes();
$mensagem = '';
$erro     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $utilizadorId = (int) ($_POST['utilizador_id'] ?? 0);
    $tipoConta    = $_POST['tipo_conta'] ?? '';

    if ($utilizadorId > 0 && in_array($tipoConta, ['corrente', 'poupanca'])) {
        try {
            $db          = Database::getConnection();
            $numeroConta = Conta::gerarNumeroConta();

            $stmt = $db->prepare(
                "INSERT INTO contas (utilizador_id, numero_conta, tipo_conta, saldo)
                 VALUES (:uid, :numero, :tipo, 0.00)"
            );
            $stmt->execute([
                ':uid'    => $utilizadorId,
                ':numero' => $numeroConta,
                ':tipo'   => $tipoConta,
            ]);
            $mensagem = "Conta $tipoConta ($numeroConta) criada com sucesso!";
        } catch (PDOException $e) {
            $erro = 'Erro ao criar conta: ' . $e->getMessage();
        }
    } else {
        $erro = 'Selecione um cliente e o tipo de conta.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevBank - Nova Conta</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-dashboard">
    <header class="topbar">
        <h1>DevBank <span>Nova Conta</span></h1>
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
                    <label for="utilizador_id">Cliente</label>
                    <select id="utilizador_id" name="utilizador_id" required>
                        <option value="">Selecione um cliente</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id'] ?>">
                                <?= htmlspecialchars($c['nome']) ?> (<?= htmlspecialchars($c['email']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tipo_conta">Tipo de Conta</label>
                    <select id="tipo_conta" name="tipo_conta" required>
                        <option value="">Selecione</option>
                        <option value="corrente">Conta Corrente</option>
                        <option value="poupanca">Conta Poupança</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Criar Conta</button>
            </form>
        </div>
    </main>
</body>
</html>
