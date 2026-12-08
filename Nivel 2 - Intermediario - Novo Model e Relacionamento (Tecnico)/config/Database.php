<?php
declare(strict_types=1);

namespace Config;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $conexao = null;

    private const HOST = '192.168.10.11';
    private const DB_NAME = 'tecnico';
    private const USER = 'postgres';
    private const PASS = 'Senai2822@'; // Ajuste conforme a senha do seu ambiente local

    private function __construct() {}

    public static function getConexao(): PDO
    {
        if (self::$conexao === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=utf8mb4',
                self::HOST,
                self::DB_NAME
            );

            $opcoes = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$conexao = new PDO($dsn, self::USER, self::PASS, $opcoes);
            } catch (PDOException $e) {
                die("Erro crítico de conexão com o banco de dados: " . $e->getMessage());
            }
        }

        return self::$conexao;
    }
}
