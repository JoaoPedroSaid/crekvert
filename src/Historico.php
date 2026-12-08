<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

final class Historico
{
    public static function salvar(int $usuario, array $conversao): void
    {
        $stmt = db()->prepare('INSERT INTO historico_conversoes (usuario_id, categoria_slug, unidade_origem, unidade_destino, valor, resultado) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$usuario, $conversao['categoria'], $conversao['de'], $conversao['para'], $conversao['valor'], $conversao['resultado']]);
    }

    public static function listar(int $usuario, int $pagina): array
    {
        $stmt = db()->prepare('SELECT h.*, c.nome AS categoria_nome FROM historico_conversoes h JOIN categorias c ON c.slug = h.categoria_slug WHERE h.usuario_id = ? ORDER BY h.id DESC LIMIT 21 OFFSET ?');
        $stmt->bindValue(1, $usuario, PDO::PARAM_INT);
        $stmt->bindValue(2, ($pagina - 1) * 20, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function excluir(int $usuario, int $id): bool
    {
        $stmt = db()->prepare('DELETE FROM historico_conversoes WHERE usuario_id = ? AND id = ?');
        $stmt->execute([$usuario, $id]);
        return $stmt->rowCount() === 1;
    }
}
