<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método não permitido.');
}
if (!csrf_valido(post('csrf'))) {
    http_response_code(403);
    exit('Requisição inválida. Volte à página anterior e tente novamente.');
}
sair();
redirecionar('index.php');
