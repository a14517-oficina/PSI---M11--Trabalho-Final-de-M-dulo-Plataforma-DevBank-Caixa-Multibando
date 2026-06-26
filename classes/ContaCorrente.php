<?php
require_once __DIR__ . '/Conta.php';

class ContaCorrente extends Conta
{
    public function __construct(array $dados = [])
    {
        parent::__construct($dados);
        $this->tipoConta = 'corrente';
    }
}
