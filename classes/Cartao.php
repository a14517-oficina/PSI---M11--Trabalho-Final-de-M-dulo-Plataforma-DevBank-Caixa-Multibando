<?php
require_once __DIR__ . '/Database.php';

class Cartao
{
    private int $id;
    private int $contaId;
    private string $numeroCartao;
    private string $pinEncriptado;
    private string $estado;
    private string $validade;

    public function __construct(array $dados = [])
    {
        if (!empty($dados)) {
            $this->id            = (int) ($dados['id'] ?? 0);
            $this->contaId       = (int) ($dados['conta_id'] ?? 0);
            $this->numeroCartao  = $dados['numero_cartao'] ?? '';
            $this->pinEncriptado = $dados['pin_encriptado'] ?? '';
            $this->estado        = $dados['estado'] ?? 'ativo';
            $this->validade      = $dados['validade'] ?? '';
        }
    }

    public function getId(): int { return $this->id; }
    public function getContaId(): int { return $this->contaId; }
    public function getNumeroCartao(): string { return $this->numeroCartao; }
    public function getEstado(): string { return $this->estado; }
    public function getValidade(): string { return $this->validade; }

    public function validarPin(string $pin): bool
    {
        return password_verify($pin, $this->pinEncriptado);
    }

    public static function buscarPorNumero(string $numeroCartao): ?self
    {
        $db   = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM cartoes WHERE numero_cartao = :numero");
        $stmt->execute([':numero' => $numeroCartao]);
        $dados = $stmt->fetch();
        return $dados ? new self($dados) : null;
    }

    public static function gerarNumeroCartao(): string
    {
        $numero = '5044';
        for ($i = 0; $i < 12; $i++) {
            $numero .= random_int(0, 9);
        }
        return $numero;
    }
}
