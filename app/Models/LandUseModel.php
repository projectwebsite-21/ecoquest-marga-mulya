<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Database;

final class LandUseModel
{
    public function all(): array
    {
        return Database::getConnection()->query('SELECT * FROM land_uses ORDER BY area_hectares DESC')->fetchAll();
    }
    public function create(string $categoryName, float $areaHectares, int $year = 2026): void
    {
        Database::getConnection()->prepare('INSERT INTO land_uses (category_name, area_hectares, year) VALUES (?, ?, ?)')->execute([$categoryName, $areaHectares, $year]);
    }
    public function update(int $id, string $categoryName, float $areaHectares): void
    {
        Database::getConnection()->prepare('UPDATE land_uses SET category_name = ?, area_hectares = ? WHERE id = ?')->execute([$categoryName, $areaHectares, $id]);
    }
    public function delete(int $id): void
    {
        Database::getConnection()->prepare('DELETE FROM land_uses WHERE id = ?')->execute([$id]);
    }
}