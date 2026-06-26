<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../classes/Admin.php';
require_once __DIR__ . '/../classes/Conta.php';
require_once __DIR__ . '/../classes/Cartao.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$contas = Conta::listarContas();
$mensagem = '';
$erro     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contaId = (int) ($_POST['conta_id'] ?? 0);
    $pin     = $_POST['pin'] ?? '';

    if ($contaId > 0 && preg_match('/^\d{4}$/', $pin)) {
        try {
            $db            = Database::getConnection();
            $numeroCartao  = Cartao::gerarNumeroCartao();
            $pinEncriptado = password_hash($pin, PASSWORD_DEFAULT);
            $validade      = date('Y-m-d', strtotime('+5 years'));

            $stmt = $db->prepare(
                "INSERT INTO cartoes (conta_id, numero_cartao, pin_encriptado, estado, validade)
                 VALUES (:conta_id, :numero, :pin, 'ativo', :validade)"
            );
            $stmt->execute([
                ':conta_id' => $contaId,
                ':numero'   => $numeroCartao,
                ':pin'      => $pinEncriptado,
                ':validade' => $validade,
            ]);
            $mensagem = "Cartão $numeroCartao criado com sucesso! PIN: $pin (guarde este PIN)";
        } catch (PDOException $e) {
            $erro = 'Erro ao criar cartão: ' . $e->getMessage();
        }
    } else {
        $erro = 'Selecione uma conta e defina um PIN de 4 dígitos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevBank - Novo Cartão</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-dashboard">
    <header class="topbar">
        <h1>DevBank <span>Novo Cartão</span></h1>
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
                    <label for="conta_id">Conta</label>
                    <select id="conta_id" name="conta_id" required>
                        <option value="">Selecione uma conta</option>
                        <?php foreach ($contas as $c): ?>
                            <option value="<?= $c['id'] ?>">
                                <?= htmlspecialchars($c['cliente_nome']) ?> -
                                <?= htmlspecialchars($c['numero_conta']) ?>
                                (<?= ucfirst($c['tipo_conta']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="pin">PIN (4 dígitos)</label>
                    <input type="text" id="pin" name="pin" maxlength="4" pattern="\d{4}" inputmode="numeric" required>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Criar Cartão</button>
            </form>
        </div>
    </main>
</body>
</html>
