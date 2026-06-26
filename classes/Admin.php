<?php
require_once __DIR__ . '/Utilizador.php';
require_once __DIR__ . '/Database.php';

class Admin extends Utilizador
{
    public function __construct(array $dados = [])
    {
        parent::__construct($dados);
        $this->tipoUtilizador = 'admin';
    }

    public function getTipo(): string
    {
        return 'admin';
    }

    public function criarCliente(string $nome, string $nif, string $email, string $palavraPasse): int
    {
        $db  = Database::getConnection();
        $hash = password_hash($palavraPasse, PASSWORD_DEFAULT);

        $stmt = $db->prepare(
            "INSERT INTO utilizadores (nome, nif, email, palavra_passe, tipo_utilizador)
             VALUES (:nome, :nif, :email, :palavra_passe, 'cliente')"
        );
        $stmt->execute([
            ':nome'          => $nome,
            ':nif'           => $nif ?: null,
            ':email'         => $email,
            ':palavra_passe' => $hash,
        ]);

        return (int) $db->lastInsertId();
    }

    public static function login(string $email, string $palavraPasse): ?self
    {
        $db   = Database::getConnection();
        $stmt = $db->prepare(
            "SELECT * FROM utilizadores WHERE email = :email AND tipo_utilizador = 'admin'"
        );
        $stmt->execute([':email' => $email]);
        $dados = $stmt->fetch();

        if ($dados && password_verify($palavraPasse, $dados['palavra_passe'])) {
            return new self($dados);
        }
        return null;
    }

    public static function listarClientes(): array
    {
        $db   = Database::getConnection();
        $stmt = $db->query(
            "SELECT * FROM utilizadores WHERE tipo_utilizador = 'cliente' ORDER BY nome"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
