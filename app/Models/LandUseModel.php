<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class LandUseModel
{
    public function all(): array
    {
        return Database::getConnection()
            ->query('SELECT * FROM land_uses ORDER BY area_hectares DESC')
            ->fetchAll();
    }

    public function create(string $categoryName, float $areaHectares, int $year = 2026): void
    {
        $stmt = Database::getConnection()->prepare('INSERT INTO land_uses (category_name, area_hectares, year) VALUES (?, ?, ?)');
        $stmt->execute([$categoryName, $areaHectares, $year]);
    }

    public function delete(int $id): void
    {
        $stmt = Database::getConnection()->prepare('DELETE FROM land_uses WHERE id = ?');
        $stmt->execute([$id]);
    }
}