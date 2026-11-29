<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Database;

final class GalleryModel
{
    public function all(?string $category = null, int $limit = 50): array
    {
        $sql = 'SELECT * FROM galleries';
        $params = [];
        if ($category !== null && $category !== '' && $category !== 'semua') {
            $sql .= ' WHERE category = ?';
            $params[] = $category;
        }
        $sql .= ' ORDER BY taken_at DESC, id DESC LIMIT ' . (int) $limit;
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    public function create(array $data): void
    {
        Database::getConnection()->prepare(
            'INSERT INTO galleries (title, category, media_type, media_url, caption, taken_at) VALUES (?, ?, ?, ?, ?, ?)'
        )->execute([
            $data['title'], $data['category'], $data['media_type'] ?? 'image',
            $data['media_url'], $data['caption'] ?? '', $data['taken_at'] ?: date('Y-m-d'),
        ]);
    }
    public function update(int $id, array $data): void
    {
        Database::getConnection()->prepare(
            'UPDATE galleries SET title = ?, category = ?, media_url = ?, caption = ?, taken_at = ? WHERE id = ?'
        )->execute([
            $data['title'], $data['category'], $data['media_url'],
            $data['caption'] ?? '', $data['taken_at'] ?: date('Y-m-d'), $id,
        ]);
    }
    public function delete(int $id): void
    {
        Database::getConnection()->prepare('DELETE FROM galleries WHERE id = ?')->execute([$id]);
    }
}