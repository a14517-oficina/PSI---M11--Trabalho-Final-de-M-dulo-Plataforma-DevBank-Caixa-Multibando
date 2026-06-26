<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../classes/Conta.php';
require_once __DIR__ . '/../classes/Transacao.php';

if (!isset($_SESSION['cartao_id'])) {
    header('Location: index.php');
    exit;
}

$contaId  = $_SESSION['conta_id'];
$mensagem = '';
$erro     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entidade   = trim($_POST['entidade'] ?? '');
    $referencia = trim($_POST['referencia'] ?? '');
    $valor      = str_replace(',', '.', $_POST['valor'] ?? '0');
    $valor      = (float) $valor;

    if (empty($entidade) || empty($referencia) || $valor <= 0) {
        $erro = 'Preencha todos os campos corretamente.';
    } else {
        $transacao = new Transacao();
        $resultado = $transacao->processarPagamento($contaId, $entidade, $referencia, $valor);
        if ($resultado['success']) {
            $mensagem = $resultado['message'];
        } else {
            $erro = $resultado['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevBank - Pagamentos</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="atm-body">
    <div class="atm-machine">
        <div class="atm-screen">
            <div class="atm-header">
                <h1>DevBank</h1>
                <p>Pagamento de Serviços</p>
            </div>
            <div class="atm-content">
                <?php if ($mensagem): ?>
                    <div class="atm-success"><?= htmlspecialchars($mensagem) ?></div>
                <?php endif; ?>
                <?php if ($erro): ?>
                    <div class="atm-error"><?= htmlspecialchars($erro) ?></div>
                <?php endif; ?>

                <form method="post" class="atm-form">
                    <div class="atm-input-group">
                        <label for="entidade">Entidade</label>
                        <input type="text" id="entidade" name="entidade" required>
                    </div>
                    <div class="atm-input-group">
                        <label for="referencia">Referência</label>
                        <input type="text" id="referencia" name="referencia" required>
                    </div>
                    <div class="atm-input-group">
                        <label for="valor">Valor (€)</label>
                        <input type="text" id="valor" name="valor"
                               inputmode="decimal" step="0.01"
                               placeholder="0.00" required>
                    </div>
                    <button type="submit" class="atm-btn">Pagar</button>
                </form>

                <a href="menu.php" class="atm-link">Voltar ao Menu</a>
            </div>
            <div class="atm-footer">
                <p>Pagamento de serviços</p>
            </div>
        </div>
    </div>
</body>
</html>
