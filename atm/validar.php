<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../classes/Cartao.php';
require_once __DIR__ . '/../classes/Conta.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$numeroCartao = trim($_POST['numero_cartao'] ?? '');
$pin          = $_POST['pin'] ?? '';

if (!preg_match('/^\d{16}$/', $numeroCartao) || !preg_match('/^\d{4}$/', $pin)) {
    $_SESSION['atm_erro'] = 'Formato de cartão ou PIN inválido.';
    header('Location: index.php');
    exit;
}

$cartao = Cartao::buscarPorNumero($numeroCartao);

if (!$cartao) {
    $_SESSION['atm_erro'] = 'Cartão não encontrado.';
    header('Location: index.php');
    exit;
}

if ($cartao->getEstado() === 'bloqueado') {
    $_SESSION['atm_erro'] = 'Cartão bloqueado. Contacte o banco.';
    header('Location: index.php');
    exit;
}

if (strtotime($cartao->getValidade()) < time()) {
    $_SESSION['atm_erro'] = 'Cartão expirado.';
    header('Location: index.php');
    exit;
}

if (!$cartao->validarPin($pin)) {
    $_SESSION['atm_erro'] = 'PIN incorreto.';
    header('Location: index.php');
    exit;
}

$conta = Conta::buscarPorId($cartao->getContaId());

if (!$conta) {
    $_SESSION['atm_erro'] = 'Conta não encontrada.';
    header('Location: index.php');
    exit;
}

$_SESSION['cartao_id']       = $cartao->getId();
$_SESSION['conta_id']        = $conta->getId();
$_SESSION['conta_numero']    = $conta->getNumeroConta();
$_SESSION['conta_tipo']      = $conta->getTipoConta();
$_SESSION['cartao_numero']   = $cartao->getNumeroCartao();

header('Location: menu.php');
exit;
