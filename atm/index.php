<?php
require_once __DIR__ . '/../config.php';
$erro = $_SESSION['atm_erro'] ?? '';
unset($_SESSION['atm_erro']);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevBank - Caixa Multibanco</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="atm-body">
    <div class="atm-machine">
        <div class="atm-screen">
            <div class="atm-header">
                <h1>DevBank</h1>
                <p>Caixa Multibanco</p>
            </div>
            <div class="atm-content">
                <div class="atm-card-slot">
                    <div class="card-icon">&#9632;</div>
                    <h2>Insira o seu Cartão</h2>
                </div>
                <?php if ($erro): ?>
                    <div class="atm-error"><?= htmlspecialchars($erro) ?></div>
                <?php endif; ?>
                <form method="post" action="validar.php" class="atm-form">
                    <div class="atm-input-group">
                        <label for="numero_cartao">Número do Cartão (16 dígitos)</label>
                        <input type="text" id="numero_cartao" name="numero_cartao"
                               maxlength="16" pattern="\d{16}" inputmode="numeric"
                               placeholder="5044123456789012" required autofocus>
                    </div>
                    <div class="atm-input-group">
                        <label for="pin">PIN (4 dígitos)</label>
                        <input type="password" id="pin" name="pin"
                               maxlength="4" pattern="\d{4}" inputmode="numeric"
                               placeholder="1234" required>
                    </div>
                    <button type="submit" class="atm-btn">Validar</button>
                </form>
                <a href="../admin/login.php" class="atm-link">Administração</a>
            </div>
            <div class="atm-footer">
                <p>Insira o cartão e o PIN para aceder</p>
            </div>
        </div>
    </div>
</body>
</html>
