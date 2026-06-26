<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/HistoricoTrait.php';
require_once __DIR__ . '/Conta.php';
require_once __DIR__ . '/ContaCorrente.php';
require_once __DIR__ . '/ContaPoupanca.php';

class Transacao
{
    use HistoricoTrait;

    public function processarTransferencia(int $contaOrigemId, int $contaDestinoId, float $valor): array
    {
        $db = Database::getConnection();

        try {
            $db->beginTransaction();

            $contaOrigem  = Conta::buscarPorId($contaOrigemId);
            $contaDestino = Conta::buscarPorId($contaDestinoId);

            if (!$contaOrigem || !$contaDestino) {
                throw new Exception("Conta de origem ou destino não encontrada.");
            }

            $contaOrigemObj = $this->instanciarConta($contaOrigem);
            if (!$contaOrigemObj->debitar($valor)) {
                throw new Exception("Saldo insuficiente para transferência.");
            }

            $contaDestinoObj = $this->instanciarConta($contaDestino);
            $contaDestinoObj->creditar($valor);

            $this->registarTransacao($contaOrigemId, $contaDestinoId, 'transferencia', $valor);

            $db->commit();
            return ['success' => true, 'message' => 'Transferência realizada com sucesso.'];
        } catch (Exception $e) {
            $db->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function processarPagamento(int $contaOrigemId, string $entidade, string $referencia, float $valor): array
    {
        $db = Database::getConnection();

        try {
            $db->beginTransaction();

            $contaOrigem = Conta::buscarPorId($contaOrigemId);
            if (!$contaOrigem) {
                throw new Exception("Conta não encontrada.");
            }

            $contaOrigemObj = $this->instanciarConta($contaOrigem);
            if (!$contaOrigemObj->debitar($valor)) {
                throw new Exception("Saldo insuficiente para pagamento.");
            }

            $this->registarTransacao($contaOrigemId, null, 'pagamento', $valor);

            $db->commit();
            return ['success' => true, 'message' => "Pagamento de €" . number_format($valor, 2) . " à entidade $entidade (Ref: $referencia) efetuado com sucesso."];
        } catch (Exception $e) {
            $db->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function processarLevantamento(int $contaId, float $valor): array
    {
        $db = Database::getConnection();

        try {
            $db->beginTransaction();

            $conta = Conta::buscarPorId($contaId);
            if (!$conta) {
                throw new Exception("Conta não encontrada.");
            }

            $contaObj = $this->instanciarConta($conta);
            if (!$contaObj->debitar($valor)) {
                throw new Exception("Saldo insuficiente ou valor excede o limite da conta poupança.");
            }

            $this->registarTransacao($contaId, null, 'levantamento', $valor);

            $db->commit();
            return ['success' => true, 'message' => 'Levantamento de €' . number_format($valor, 2) . ' realizado com sucesso.'];
        } catch (Exception $e) {
            $db->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function instanciarConta(Conta $conta): Conta
    {
        if ($conta->getTipoConta() === 'poupanca') {
            return new ContaPoupanca([
                'id'            => $conta->getId(),
                'utilizador_id' => $conta->getUtilizadorId(),
                'numero_conta'  => $conta->getNumeroConta(),
                'tipo_conta'    => $conta->getTipoConta(),
                'saldo'         => $conta->getSaldo(),
            ]);
        }
        return new ContaCorrente([
            'id'            => $conta->getId(),
            'utilizador_id' => $conta->getUtilizadorId(),
            'numero_conta'  => $conta->getNumeroConta(),
            'tipo_conta'    => $conta->getTipoConta(),
            'saldo'         => $conta->getSaldo(),
        ]);
    }

    public static function ultimosMovimentos(int $contaId, int $limite = 5): array
    {
        $db   = Database::getConnection();
        $stmt = $db->prepare(
            "SELECT t.*, 
                    c1.numero_conta AS conta_origem_numero,
                    c2.numero_conta AS conta_destino_numero
             FROM transacoes t
             LEFT JOIN contas c1 ON c1.id = t.conta_origem_id
             LEFT JOIN contas c2 ON c2.id = t.conta_destino_id
             WHERE t.conta_origem_id = :id OR t.conta_destino_id = :id2
             ORDER BY t.data_movimento DESC
             LIMIT :limite"
        );
        $stmt->bindValue(':id', $contaId, PDO::PARAM_INT);
        $stmt->bindValue(':id2', $contaId, PDO::PARAM_INT);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
