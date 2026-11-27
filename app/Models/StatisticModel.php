<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class StatisticModel
{
    public function byDomain(string $domain): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM statistic_items WHERE domain = ? ORDER BY sub_group ASC, id ASC'
        );
        $stmt->execute([$domain]);
        return $stmt->fetchAll();
    }

    public function all(): array
    {
        return Database::getConnection()
            ->query('SELECT * FROM statistic_items ORDER BY domain ASC, sub_group ASC, id ASC')
            ->fetchAll();
    }

    public function getGroupedByDomain(): array
    {
        $rows = $this->all();
        $grouped = [];
        foreach ($rows as $row) {
            $grouped[$row['domain']][$row['sub_group']][] = $row;
        }
        return $grouped;
    }

    public function create(array $data): void
    {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO statistic_items (domain, sub_group, label, value_number, unit, year) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['domain'],
            $data['sub_group'],
            $data['label'],
            (float) $data['value_number'],
            $data['unit'],
            (int) ($data['year'] ?? 2026),
        ]);
    }

    public function updateValue(int $id, float $valueNumber, string $label, string $unit): void
    {
        $stmt = Database::getConnection()->prepare(
            'UPDATE statistic_items SET value_number = ?, label = ?, unit = ? WHERE id = ?'
        );
        $stmt->execute([$valueNumber, $label, $unit, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = Database::getConnection()->prepare('DELETE FROM statistic_items WHERE id = ?');
        $stmt->execute([$id]);
    }
}