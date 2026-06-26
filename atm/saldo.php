<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../classes/Conta.php';
require_once __DIR__ . '/../classes/Transacao.php';

if (!isset($_SESSION['cartao_id'])) {
    header('Location: index.php');
    exit;
}

$contaId   = $_SESSION['conta_id'];
$conta     = Conta::buscarPorId($contaId);
$saldo     = $conta ? $conta->consultarSaldo() : 0;
$extrato   = Transacao::ultimosMovimentos($contaId, 5);

function descricaoTransacao(array $t, int $contaId): string {
    $tipo = $t['tipo_transacao'];
    return match ($tipo) {
        'deposito'      => 'Depósito',
        'levantamento'  => 'Levantamento',
        'transferencia' => $t['conta_origem_id'] == $contaId
            ? 'Transferência enviada'
            : 'Transferência recebida',
        'pagamento'     => 'Pagamento de serviço',
        default         => $tipo,
    };
}

function sinalTransacao(array $t, int $contaId): string {
    $id = (int) $t['conta_origem_id'];
    $destinoId = (int) $t['conta_destino_id'];

    if ($destinoId === $contaId && $id !== $contaId) return '+';
    return '-';
}

function tipoTransacaoClass(array $t, int $contaId): string {
    $sinal = sinalTransacao($t, $contaId);
    return $sinal === '+' ? 'entrada' : 'saida';
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevBank - Saldo e Movimentos</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="atm-body">
    <div class="atm-machine">
        <div class="atm-screen">
            <div class="atm-header">
                <h1>DevBank</h1>
                <p>Saldo e Movimentos</p>
            </div>
            <div class="atm-content">
                <div class="atm-saldo-destaque">
                    <p class="saldo-label">Saldo Atual</p>
                    <p class="saldo-valor">€<?= number_format($saldo, 2) ?></p>
                </div>

                <div class="atm-extrato">
                    <h3>Últimos Movimentos</h3>
                    <?php if (empty($extrato)): ?>
                        <p class="text-center">Nenhum movimento encontrado.</p>
                    <?php else: ?>
                        <table class="atm-tabela">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Descrição</th>
                                    <th>Valor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($extrato as $t): ?>
                                    <tr class="<?= tipoTransacaoClass($t, $contaId) ?>">
                                        <td><?= date('d/m/Y H:i', strtotime($t['data_movimento'])) ?></td>
                                        <td><?= descricaoTransacao($t, $contaId) ?></td>
                                        <td><?= sinalTransacao($t, $contaId) ?>€<?= number_format($t['valor'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>

                <a href="menu.php" class="atm-btn">Voltar</a>
            </div>
            <div class="atm-footer">
                <p>Consulte o seu saldo e extrato</p>
            </div>
        </div>
    </div>
</body>
</html>
