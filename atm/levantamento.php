<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../classes/Conta.php';
require_once __DIR__ . '/../classes/Transacao.php';

if (!isset($_SESSION['cartao_id'])) {
    header('Location: index.php');
    exit;
}

$contaId   = $_SESSION['conta_id'];
$contaTipo = $_SESSION['conta_tipo'];
$mensagem  = '';
$erro      = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valor = str_replace(',', '.', $_POST['valor'] ?? '0');
    $valor = (float) $valor;

    if ($valor <= 0) {
        $erro = 'Valor inválido.';
    } elseif ($contaTipo === 'poupanca' && $valor > 200) {
        $erro = 'Conta Poupança: limite de €200,00 por levantamento.';
    } else {
        $transacao = new Transacao();
        $resultado = $transacao->processarLevantamento($contaId, $valor);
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
    <title>DevBank - Levantamento</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="atm-body">
    <div class="atm-machine">
        <div class="atm-screen">
            <div class="atm-header">
                <h1>DevBank</h1>
                <p>Levantamento</p>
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
                        <label for="valor">Valor a levantar (€)</label>
                        <input type="text" id="valor" name="valor"
                               inputmode="decimal" step="0.01"
                               placeholder="0.00" required>
                    </div>
                    <?php if ($contaTipo === 'poupanca'): ?>
                        <p class="atm-aviso">Limite: €200,00 por operação (Conta Poupança)</p>
                    <?php endif; ?>
                    <button type="submit" class="atm-btn">Levantar</button>
                </form>

                <a href="menu.php" class="atm-link">Voltar ao Menu</a>
            </div>
            <div class="atm-footer">
                <p>Levantamento de numerário</p>
            </div>
        </div>
    </div>
</body>
</html>
