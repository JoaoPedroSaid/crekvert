<?php
declare(strict_types=1);

require_once __DIR__ . '/env.php';

/** Conexão reutilizável com MySQL/MariaDB. Só conecta quando chamada. */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = env('DB_HOST', '127.0.0.1');
    $porta = env('DB_PORT', '3306');
    $nome = env('DB_NAME', 'crekvert');
    $usuario = env('DB_USER');
    $senha = env('DB_PASS', '');

    if ($usuario === null || $usuario === '') {
        throw new RuntimeException('Configure o acesso ao banco de dados.');
    }

    try {
        $pdo = new PDO(
            "mysql:host={$host};port={$porta};dbname={$nome};charset=utf8mb4",
            $usuario,
            $senha,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
        return $pdo;
    } catch (PDOException $ex) {
        // Não repassa detalhes de conexão ou credenciais ao navegador.
        error_log('CrekVert: falha ao conectar ao banco; código ' . $ex->getCode());
        throw new RuntimeException('Não foi possível conectar ao banco de dados.');
    }
}
