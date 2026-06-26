<?php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['cartao_id'])) {
    header('Location: index.php');
    exit;
}

$contaNumero = $_SESSION['conta_numero'];
$contaTipo   = $_SESSION['conta_tipo'];
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevBank - Menu Principal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="atm-body">
    <div class="atm-machine">
        <div class="atm-screen">
            <div class="atm-header">
                <h1>DevBank</h1>
                <p>Menu Principal</p>
            </div>
            <div class="atm-content">
                <div class="atm-conta-info">
                    <p>Conta: <?= htmlspecialchars($contaNumero) ?></p>
                    <p>Tipo: <?= ucfirst($contaTipo) ?></p>
                </div>

                <div class="atm-menu">
                    <a href="saldo.php" class="atm-menu-btn">
                        <span class="menu-icon">&#9679;</span>
                        Consultar Saldo
                    </a>
                    <a href="levantamento.php" class="atm-menu-btn">
                        <span class="menu-icon">&#9660;</span>
                        Levantamento
                    </a>
                    <a href="pagamento.php" class="atm-menu-btn">
                        <span class="menu-icon">&#9654;</span>
                        Pagamentos
                    </a>
                    <a href="transferencia.php" class="atm-menu-btn">
                        <span class="menu-icon">&#8644;</span>
                        Transferências
                    </a>
                    <a href="logout.php" class="atm-menu-btn atm-menu-exit">
                        <span class="menu-icon">&#10005;</span>
                        Terminar Sessão
                    </a>
                </div>
            </div>
            <div class="atm-footer">
                <p>Selecione uma operação</p>
            </div>
        </div>
    </div>
</body>
</html>
