<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class PotentialModel
{
    public function published(?string $type = null, ?string $search = null): array
    {
        $sql = 'SELECT * FROM potentials WHERE is_published = 1';
        $params = [];

        if ($type !== null && $type !== '' && $type !== 'semua') {
            $sql .= ' AND type = ?';
            $params[] = $type;
        }

        if ($search !== null && trim($search) !== '') {
            $sql .= ' AND (title LIKE ? OR description LIKE ? OR address_location LIKE ?)';
            $term = '%' . trim($search) . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        $sql .= ' ORDER BY is_featured DESC, id DESC';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function featured(int $limit = 6): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM potentials WHERE is_published = 1 ORDER BY is_featured DESC, id DESC LIMIT ?'
        );
        $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function all(): array
    {
        return Database::getConnection()->query('SELECT * FROM potentials ORDER BY id DESC')->fetchAll();
    }

    public function countByType(): array
    {
        $rows = Database::getConnection()
            ->query('SELECT type, COUNT(*) AS total FROM potentials WHERE is_published = 1 GROUP BY type')
            ->fetchAll();
        $counts = ['wisata' => 0, 'budaya' => 0, 'umkm' => 0];
        foreach ($rows as $r) {
            $counts[$r['type']] = (int) $r['total'];
        }
        return $counts;
    }

    public function create(array $data): void
    {
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $data['title']) ?? 'item', '-')) . '-' . substr(bin2hex(random_bytes(3)), 0, 5);
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO potentials (type, title, slug, description, price_info, contact_wa, address_location, latitude, longitude, image_url, is_featured, is_published) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['type'],
            $data['title'],
            $slug,
            $data['description'],
            $data['price_info'] ?: '-',
            $data['contact_wa'] ?: '',
            $data['address_location'] ?: 'Desa Marga Mulya',
            ($data['latitude'] ?? '') !== '' ? (float) $data['latitude'] : null,
            ($data['longitude'] ?? '') !== '' ? (float) $data['longitude'] : null,
            $data['image_url'] ?: '/assets/img/placeholder.svg',
            !empty($data['is_featured']) ? 1 : 0,
            !empty($data['is_published']) ? 1 : 0,
        ]);
    }

    public function update(int $id, array $data): void
    {
        $stmt = Database::getConnection()->prepare(
            'UPDATE potentials SET type = ?, title = ?, description = ?, price_info = ?, contact_wa = ?, address_location = ?, is_featured = ?, is_published = ? WHERE id = ?'
        );
        $stmt->execute([
            $data['type'],
            $data['title'],
            $data['description'],
            $data['price_info'] ?: '-',
            $data['contact_wa'] ?: '',
            $data['address_location'] ?: 'Desa Marga Mulya',
            !empty($data['is_featured']) ? 1 : 0,
            !empty($data['is_published']) ? 1 : 0,
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = Database::getConnection()->prepare('DELETE FROM potentials WHERE id = ?');
        $stmt->execute([$id]);
    }
}