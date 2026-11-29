<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Database;

final class ActivityModel
{
    public function published(?string $category = null, int $limit = 30): array
    {
        $sql = 'SELECT * FROM activities WHERE is_published = 1';
        $params = [];
        if ($category !== null && $category !== '' && $category !== 'semua') {
            $sql .= ' AND category = ?';
            $params[] = $category;
        }
        $sql .= ' ORDER BY event_date DESC, id DESC LIMIT ' . (int) $limit;
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    public function all(): array
    {
        return Database::getConnection()->query('SELECT * FROM activities ORDER BY id DESC')->fetchAll();
    }
    public function create(array $data): void
    {
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $data['title']) ?? 'kegiatan', '-')) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
        Database::getConnection()->prepare(
            'INSERT INTO activities (title, slug, category, organization_name, schedule_info, event_date, content, image_url, is_published) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $data['title'], $slug, $data['category'], $data['organization_name'] ?: 'Pemerintah Desa',
            $data['schedule_info'] ?: '-', $data['event_date'] ?: date('Y-m-d'), $data['content'],
            $data['image_url'] ?: '/assets/img/placeholder.svg', !empty($data['is_published']) ? 1 : 0,
        ]);
    }
    public function update(int $id, array $data): void
    {
        Database::getConnection()->prepare(
            'UPDATE activities SET title = ?, category = ?, organization_name = ?, schedule_info = ?, event_date = ?, content = ?, image_url = ?, is_published = ? WHERE id = ?'
        )->execute([
            $data['title'], $data['category'], $data['organization_name'] ?: 'Pemerintah Desa',
            $data['schedule_info'] ?: '-', $data['event_date'] ?: date('Y-m-d'), $data['content'],
            $data['image_url'] ?: '/assets/img/placeholder.svg', !empty($data['is_published']) ? 1 : 0, $id,
        ]);
    }
    public function delete(int $id): void
    {
        Database::getConnection()->prepare('DELETE FROM activities WHERE id = ?')->execute([$id]);
    }
}