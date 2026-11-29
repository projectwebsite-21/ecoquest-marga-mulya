<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Database;

final class OfficialModel
{
    public function all(?string $level = null): array
    {
        $pdo = Database::getConnection();
        if ($level !== null) {
            $stmt = $pdo->prepare('SELECT * FROM officials WHERE level = ? ORDER BY display_order ASC, id ASC');
            $stmt->execute([$level]);
            return $stmt->fetchAll();
        }
        return $pdo->query('SELECT * FROM officials ORDER BY level ASC, display_order ASC, id ASC')->fetchAll();
    }
    public function create(array $data): void
    {
        Database::getConnection()->prepare(
            'INSERT INTO officials (name, position, level, gender, education, status, photo_url, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $data['name'], $data['position'], $data['level'], $data['gender'],
            $data['education'], $data['status'], $data['photo_url'] ?: '/assets/img/avatar-default.svg',
            (int) ($data['display_order'] ?? 1),
        ]);
    }
    public function update(int $id, array $data): void
    {
        Database::getConnection()->prepare(
            'UPDATE officials SET name = ?, position = ?, level = ?, gender = ?, education = ?, status = ? WHERE id = ?'
        )->execute([
            $data['name'], $data['position'], $data['level'], $data['gender'],
            $data['education'], $data['status'], $id,
        ]);
    }
    public function delete(int $id): void
    {
        Database::getConnection()->prepare('DELETE FROM officials WHERE id = ?')->execute([$id]);
    }
}