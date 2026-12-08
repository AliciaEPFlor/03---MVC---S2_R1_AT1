<?php
declare(strict_types=1);

spl_autoload_register(function (string $classe): void {
    $prefixos = [
        'App\\'    => __DIR__ . '/../app/',
        'Config\\' => __DIR__ . '/../config/',
    ];

    foreach ($prefixos as $prefixo => $diretorioBase) {
        $tamanho = strlen($prefixo);
        if (strncmp($prefixo, $classe, $tamanho) !== 0) {
            continue;
        }
        $classeRelativa = substr($classe, $tamanho);
        $arquivo = $diretorioBase . str_replace('\\', '/', $classeRelativa) . '.php';
        if (file_exists($arquivo)) {
            require_once $arquivo;
        }
    }
});

use App\Controllers\ChamadoController;

$controller = new ChamadoController();

// Teste rápido via query string (?status=Aberto) ou segmento de URL (/filtrar/Aberto)
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$partes = array_values(array_filter(explode('/', $uri)));

if (($partes[0] ?? '') === 'filtrar' && isset($partes[1])) {
    $controller->filtrar($partes[1]);
} elseif (isset($_GET['status'])) {
    $controller->filtrar((string) $_GET['status']);
} else {
    $controller->index();
}
