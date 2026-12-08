<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;
use InvalidArgumentException;

class ChamadoController
{
    public function index(): void
    {
        $chamadoModel = new Chamado();
        $lista = $chamadoModel->listarTodos();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function filtrar(string $status): void
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $statusDecodificado = urldecode($status);
            $chamadoModel = new Chamado();
            $lista = $chamadoModel->listarPorStatus($statusDecodificado);

            echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo json_encode(['erro' => $e->getMessage()], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }
    }
}
