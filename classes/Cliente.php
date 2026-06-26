<?php
require_once __DIR__ . '/Utilizador.php';

class Cliente extends Utilizador
{
    public function __construct(array $dados = [])
    {
        parent::__construct($dados);
        $this->tipoUtilizador = 'cliente';
    }

    public function getTipo(): string
    {
        return 'cliente';
    }
}
