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
    $numeroDestino = trim($_POST['numero_conta'] ?? '');
    $valor         = str_replace(',', '.', $_POST['valor'] ?? '0');
    $valor         = (float) $valor;

    if (empty($numeroDestino) || $valor <= 0) {
        $erro = 'Preencha todos os campos corretamente.';
    } elseif ($numeroDestino === $_SESSION['conta_numero']) {
        $erro = 'Não pode transferir para a mesma conta.';
    } else {
        $contaDestino = Conta::buscarPorNumero($numeroDestino);
        if (!$contaDestino) {
            $erro = 'Conta de destino não encontrada.';
        } else {
            $transacao = new Transacao();
            $resultado = $transacao->processarTransferencia($contaId, $contaDestino->getId(), $valor);
            if ($resultado['success']) {
                $mensagem = $resultado['message'];
            } else {
                $erro = $resultado['message'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevBank - Transferência</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="atm-body">
    <div class="atm-machine">
        <div class="atm-screen">
            <div class="atm-header">
                <h1>DevBank</h1>
                <p>Transferência</p>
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
                        <label for="numero_conta">N.º Conta de Destino</label>
                        <input type="text" id="numero_conta" name="numero_conta" required>
                    </div>
                    <div class="atm-input-group">
                        <label for="valor">Valor (€)</label>
                        <input type="text" id="valor" name="valor"
                               inputmode="decimal" step="0.01"
                               placeholder="0.00" required>
                    </div>
                    <button type="submit" class="atm-btn">Transferir</button>
                </form>

                <a href="menu.php" class="atm-link">Voltar ao Menu</a>
            </div>
            <div class="atm-footer">
                <p>Transferência entre contas</p>
            </div>
        </div>
    </div>
</body>
</html>
