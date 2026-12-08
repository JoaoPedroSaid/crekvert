<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../config/database.php';
try {
    $pdo = db();
    echo "OK: conexão PDO com MySQL/MariaDB.\n";
    $pdo->query('SELECT id, username, email, senha_hash FROM usuarios LIMIT 0');
    $pdo->query('SELECT slug, nome FROM categorias LIMIT 0');
    $pdo->query('SELECT id, usuario_id, categoria_slug, unidade_origem, unidade_destino, valor, resultado FROM historico_conversoes LIMIT 0');
    if ((int)$pdo->query("SELECT COUNT(*) FROM categorias")->fetchColumn() < 12) {
        throw new RuntimeException('Catálogo incompleto.');
    }
    echo "OK: tabelas e categorias.\n";
    $pdo->beginTransaction();
    $sufixo = bin2hex(random_bytes(6));
    $stmt = $pdo->prepare('INSERT INTO usuarios (username, email, senha_hash) VALUES (?, ?, ?)');
    $stmt->execute(['teste_' . $sufixo, $sufixo . '@example.invalid', password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT)]);
    $usuario = (int)$pdo->lastInsertId();
    $stmt = $pdo->prepare('INSERT INTO historico_conversoes (usuario_id, categoria_slug, unidade_origem, unidade_destino, valor, resultado) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$usuario, 'temperatura', 'c', 'f', 100, 212]);
    $registro = (int)$pdo->lastInsertId();
    $stmt = $pdo->prepare('SELECT h.resultado FROM historico_conversoes h JOIN usuarios u ON u.id=h.usuario_id JOIN categorias c ON c.slug=h.categoria_slug WHERE h.id=? AND u.id=?');
    $stmt->execute([$registro, $usuario]);
    if ((float)$stmt->fetchColumn() !== 212.0) throw new RuntimeException('Falha na consulta.');
    $stmt = $pdo->prepare('UPDATE usuarios SET username=? WHERE id=?');
    $stmt->execute(['editado_' . $sufixo, $usuario]);
    if ($stmt->rowCount() !== 1) throw new RuntimeException('Falha na atualização.');
    $stmt = $pdo->prepare('DELETE FROM usuarios WHERE id=?');
    $stmt->execute([$usuario]);
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM historico_conversoes WHERE usuario_id=?');
    $stmt->execute([$usuario]);
    if ((int)$stmt->fetchColumn() !== 0) throw new RuntimeException('Falha no ON DELETE CASCADE.');
    $pdo->rollBack();
    echo "OK: INSERT, SELECT, UPDATE, DELETE, JOIN e exclusão em cascata.\n";
    echo "Teste encerrado. Os registros temporários foram revertidos.\n";
} catch (Throwable $ex) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    fwrite(STDERR, "Falha no teste. Confira se o MySQL está iniciado, o .env está correto e o schema.sql atualizado foi importado.\n");
    exit(1);
}
