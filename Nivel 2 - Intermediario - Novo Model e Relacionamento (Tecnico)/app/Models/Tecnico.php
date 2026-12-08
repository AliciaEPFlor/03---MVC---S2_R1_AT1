<?php
declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

class Tecnico
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }

    /**
     * READ (Ativos): Lista apenas os técnicos ativos em ordem alfabética
     */
    public function listarAtivos(): array
    {
        $sql = "SELECT id, nome, especialidade 
                FROM tecnicos 
                WHERE ativo = 1 
                ORDER BY nome ASC";

        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * CREATE: Cadastra um novo técnico
     */
    public function criar(string $nome, string $especialidade): bool
    {
        $sql = "INSERT INTO tecnicos (nome, especialidade) 
                VALUES (:nome, :especialidade)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindValue(':especialidade', $especialidade, PDO::PARAM_STR);

        return $stmt->execute();
    }
}
