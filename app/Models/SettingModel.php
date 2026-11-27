<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class SettingModel
{
    public function getAllAsMap(): array
    {
        $rows = Database::getConnection()->query('SELECT key_name, value_text FROM village_settings')->fetchAll();
        $map = [];
        foreach ($rows as $row) {
            $map[$row['key_name']] = $row['value_text'];
        }
        return $map;
    }

    public function all(): array
    {
        return Database::getConnection()
            ->query('SELECT * FROM village_settings ORDER BY group_name ASC, id ASC')
            ->fetchAll();
    }

    public function updateValue(string $keyName, string $valueText): void
    {
        $stmt = Database::getConnection()->prepare('UPDATE village_settings SET value_text = ? WHERE key_name = ?');
        $stmt->execute([$valueText, $keyName]);
    }
}