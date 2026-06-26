<?php
require_once __DIR__ . '/../config.php';

unset(
    $_SESSION['cartao_id'],
    $_SESSION['conta_id'],
    $_SESSION['conta_numero'],
    $_SESSION['conta_tipo'],
    $_SESSION['cartao_numero']
);

header('Location: index.php');
exit;
