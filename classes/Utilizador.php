<?php
abstract class Utilizador
{
    protected int $id;
    protected string $nome;
    protected string $email;
    protected string $palavraPasse;
    protected string $tipoUtilizador;
    protected ?string $nif;

    public function __construct(array $dados = [])
    {
        if (!empty($dados)) {
            $this->id             = (int) ($dados['id'] ?? 0);
            $this->nome           = $dados['nome'] ?? '';
            $this->email          = $dados['email'] ?? '';
            $this->palavraPasse   = $dados['palavra_passe'] ?? '';
            $this->tipoUtilizador = $dados['tipo_utilizador'] ?? 'cliente';
            $this->nif            = $dados['nif'] ?? null;
        }
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getNif(): ?string
    {
        return $this->nif;
    }

    public function getTipoUtilizador(): string
    {
        return $this->tipoUtilizador;
    }

    abstract public function getTipo(): string;
}
