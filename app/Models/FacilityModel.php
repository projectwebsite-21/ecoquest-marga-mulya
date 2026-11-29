<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Database;

final class FacilityModel
{
    public function all(?string $category = null): array
    {
        $pdo = Database::getConnection();
        if ($category !== null && $category !== '') {
            $stmt = $pdo->prepare('SELECT * FROM facilities WHERE category = ? ORDER BY id ASC');
            $stmt->execute([$category]);
            return $stmt->fetchAll();
        }
        return $pdo->query('SELECT * FROM facilities ORDER BY category ASC, id ASC')->fetchAll();
    }
    public function create(array $data): void
    {
        Database::getConnection()->prepare(
            'INSERT INTO facilities (category, sub_type, name, quantity, condition_note, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $data['category'], $data['sub_type'], $data['name'], (int) $data['quantity'],
            $data['condition_note'] ?: 'Baik',
            ($data['latitude'] ?? '') !== '' ? (float) $data['latitude'] : null,
            ($data['longitude'] ?? '') !== '' ? (float) $data['longitude'] : null,
        ]);
    }
    public function update(int $id, array $data): void
    {
        Database::getConnection()->prepare(
            'UPDATE facilities SET category = ?, sub_type = ?, name = ?, quantity = ?, condition_note = ? WHERE id = ?'
        )->execute([
            $data['category'], $data['sub_type'], $data['name'], (int) $data['quantity'],
            $data['condition_note'] ?: 'Baik', $id,
        ]);
    }
    public function delete(int $id): void
    {
        Database::getConnection()->prepare('DELETE FROM facilities WHERE id = ?')->execute([$id]);
    }
}