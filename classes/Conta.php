<?php
require_once __DIR__ . '/Database.php';

class Conta
{
    protected int $id;
    protected int $utilizadorId;
    protected string $numeroConta;
    protected string $tipoConta;
    protected float $saldo;

    public function __construct(array $dados = [])
    {
        if (!empty($dados)) {
            $this->id           = (int) ($dados['id'] ?? 0);
            $this->utilizadorId = (int) ($dados['utilizador_id'] ?? 0);
            $this->numeroConta  = $dados['numero_conta'] ?? '';
            $this->tipoConta    = $dados['tipo_conta'] ?? 'corrente';
            $this->saldo        = (float) ($dados['saldo'] ?? 0);
        }
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUtilizadorId(): int
    {
        return $this->utilizadorId;
    }

    public function getNumeroConta(): string
    {
        return $this->numeroConta;
    }

    public function getTipoConta(): string
    {
        return $this->tipoConta;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function consultarSaldo(): float
    {
        $db   = Database::getConnection();
        $stmt = $db->prepare("SELECT saldo FROM contas WHERE id = :id");
        $stmt->execute([':id' => $this->id]);
        $this->saldo = (float) $stmt->fetchColumn();
        return $this->saldo;
    }

    public function debitar(float $valor): bool
    {
        $this->consultarSaldo();
        if ($this->saldo < $valor) {
            return false;
        }
        $db   = Database::getConnection();
        $stmt = $db->prepare("UPDATE contas SET saldo = saldo - :valor WHERE id = :id");
        $stmt->execute([':valor' => $valor, ':id' => $this->id]);
        $this->saldo -= $valor;
        return true;
    }

    public function creditar(float $valor): void
    {
        $db   = Database::getConnection();
        $stmt = $db->prepare("UPDATE contas SET saldo = saldo + :valor WHERE id = :id");
        $stmt->execute([':valor' => $valor, ':id' => $this->id]);
        $this->saldo += $valor;
    }

    public static function buscarPorId(int $id): ?self
    {
        $db   = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM contas WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $dados = $stmt->fetch();
        return $dados ? new self($dados) : null;
    }

    public static function buscarPorNumero(string $numeroConta): ?self
    {
        $db   = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM contas WHERE numero_conta = :numero");
        $stmt->execute([':numero' => $numeroConta]);
        $dados = $stmt->fetch();
        return $dados ? new self($dados) : null;
    }

    public static function listarContas(): array
    {
        $db   = Database::getConnection();
        return $db->query("SELECT c.*, u.nome AS cliente_nome
                           FROM contas c
                           JOIN utilizadores u ON u.id = c.utilizador_id
                           ORDER BY u.nome")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function listarPorCliente(int $utilizadorId): array
    {
        $db   = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM contas WHERE utilizador_id = :id");
        $stmt->execute([':id' => $utilizadorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function gerarNumeroConta(): string
    {
        return 'PT50' . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT)
               . '000' . str_pad((string) random_int(0, 999999999), 9, '0', STR_PAD_LEFT);
    }
}
