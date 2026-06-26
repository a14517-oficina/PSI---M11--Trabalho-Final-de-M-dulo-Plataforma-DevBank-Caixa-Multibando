<?php
require_once __DIR__ . '/Conta.php';

final class ContaPoupanca extends Conta
{
    private const LIMITE_LEVANTAMENTO = 200.00;

    public function __construct(array $dados = [])
    {
        parent::__construct($dados);
        $this->tipoConta = 'poupanca';
    }

    public function debitar(float $valor): bool
    {
        if ($valor > self::LIMITE_LEVANTAMENTO) {
            return false;
        }
        return parent::debitar($valor);
    }
}
