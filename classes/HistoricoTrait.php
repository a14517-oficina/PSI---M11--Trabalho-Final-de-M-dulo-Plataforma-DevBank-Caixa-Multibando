<?php
require_once __DIR__ . '/Database.php';

trait HistoricoTrait
{
    public function registarTransacao(
        ?int $contaOrigemId,
        ?int $contaDestinoId,
        string $tipoTransacao,
        float $valor
    ): void {
        $db   = Database::getConnection();
        $stmt = $db->prepare(
            "INSERT INTO transacoes (conta_origem_id, conta_destino_id, tipo_transacao, valor)
             VALUES (:origem, :destino, :tipo, :valor)"
        );
        $stmt->execute([
            ':origem'  => $contaOrigemId,
            ':destino' => $contaDestinoId,
            ':tipo'    => $tipoTransacao,
            ':valor'   => $valor,
        ]);
    }
}
