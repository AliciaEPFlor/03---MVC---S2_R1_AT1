<?php
declare(strict_types=1);

namespace App\Models;

use Config\Database;
use InvalidArgumentException;
use PDO;

class Chamado
{
    private PDO $pdo;

    private const STATUS_PERMITIDOS = ['Aberto', 'Em Andamento', 'Concluido'];

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }

    /**
     * READ (Todos): Retorna todos os chamados com o nome do técnico responsável (LEFT JOIN)
     */
    public function listarTodos(): array
    {
        $sql = "SELECT c.id, c.titulo, c.descricao, c.prioridade, c.status, c.criado_em,
                       t.nome AS tecnico_nome
                FROM chamados c
                LEFT JOIN tecnicos t ON c.tecnico_id = t.id
                ORDER BY c.id DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * READ (Filtrado): Retorna os chamados filtrados por status
     */
    public function listarPorStatus(string $status): array
    {
        if (!in_array($status, self::STATUS_PERMITIDOS, true)) {
            throw new InvalidArgumentException(
                "Status inválido: '{$status}'. Valores permitidos: " . implode(', ', self::STATUS_PERMITIDOS)
            );
        }

        $sql = "SELECT id, titulo, descricao, prioridade, status, criado_em 
                FROM chamados 
                WHERE status = :status 
                ORDER BY id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * READ (Por ID): Busca um chamado específico de forma segura
     */
    public function buscarPorId(int $id): ?array
    {
        $sql = "SELECT id, titulo, descricao, prioridade, status, criado_em 
                FROM chamados 
                WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    /**
     * CREATE: Insere um novo chamado no banco de dados
     */
    public function criar(string $titulo, string $descricao, string $prioridade = 'Media'): bool
    {
        $sql = "INSERT INTO chamados (titulo, descricao, prioridade) 
                VALUES (:titulo, :descricao, :prioridade)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindValue(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindValue(':prioridade', $prioridade, PDO::PARAM_STR);

        return $stmt->execute();
    }

    /**
     * UPDATE: Atualiza os dados e o status de um chamado existente
     */
    public function atualizar(int $id, string $titulo, string $descricao, string $prioridade, string $status): bool
    {
        $sql = "UPDATE chamados 
                SET titulo = :titulo, 
                    descricao = :descricao, 
                    prioridade = :prioridade, 
                    status = :status 
                WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindValue(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindValue(':prioridade', $prioridade, PDO::PARAM_STR);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);

        return $stmt->execute();
    }

    /**
     * DELETE: Remove um registro pelo ID
     */
    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM chamados WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
