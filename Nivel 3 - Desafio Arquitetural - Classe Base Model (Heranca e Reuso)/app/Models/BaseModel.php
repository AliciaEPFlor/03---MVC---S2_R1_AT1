<?php
declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

abstract class BaseModel
{
    protected PDO $pdo;
    protected string $tabela;

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }

    /**
     * READ (Por ID): Busca um registro genérico na tabela da classe filha
     */
    public function buscarPorId(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->tabela} WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $registro = $stmt->fetch();
        return $registro ?: null;
    }

    /**
     * DELETE: Remove um registro pelo ID na tabela da classe filha
     */
    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM {$this->tabela} WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
