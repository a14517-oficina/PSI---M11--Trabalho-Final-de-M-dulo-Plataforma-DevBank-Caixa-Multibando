<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../classes/Admin.php';
require_once __DIR__ . '/../classes/Conta.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$clientes = Admin::listarClientes();
$contas   = Conta::listarContas();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevBank - Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-dashboard">
    <header class="topbar">
        <h1>DevBank <span>Administração</span></h1>
        <div class="topbar-right">
            <span><?= htmlspecialchars($_SESSION['admin_nome']) ?></span>
            <a href="logout.php" class="btn btn-sm">Sair</a>
        </div>
    </header>

    <nav class="admin-nav">
        <a href="criar_cliente.php" class="btn btn-primary">Novo Cliente</a>
        <a href="criar_conta.php" class="btn btn-primary">Nova Conta</a>
        <a href="criar_cartao.php" class="btn btn-primary">Novo Cartão</a>
    </nav>

    <main class="container">
        <section class="card">
            <h2>Clientes</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>NIF</th>
                            <th>Email</th>
                            <th>Criado em</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($clientes)): ?>
                            <tr><td colspan="5" class="text-center">Nenhum cliente registado.</td></tr>
                        <?php else: ?>
                            <?php foreach ($clientes as $c): ?>
                                <tr>
                                    <td><?= $c['id'] ?></td>
                                    <td><?= htmlspecialchars($c['nome']) ?></td>
                                    <td><?= htmlspecialchars($c['nif'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($c['email']) ?></td>
                                    <td><?= $c['criado_em'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <h2>Contas</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Nº Conta</th>
                            <th>Tipo</th>
                            <th>Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($contas)): ?>
                            <tr><td colspan="5" class="text-center">Nenhuma conta aberta.</td></tr>
                        <?php else: ?>
                            <?php foreach ($contas as $c): ?>
                                <tr>
                                    <td><?= $c['id'] ?></td>
                                    <td><?= htmlspecialchars($c['cliente_nome']) ?></td>
                                    <td><?= htmlspecialchars($c['numero_conta']) ?></td>
                                    <td><?= ucfirst($c['tipo_conta']) ?></td>
                                    <td>€<?= number_format($c['saldo'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
