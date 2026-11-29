<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Database;

final class UserModel
{
    public function findByEmail(string $email): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }
    public function findById(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
    public function all(): array
    {
        return Database::getConnection()->query('SELECT id, name, email, role, created_at FROM users ORDER BY id ASC')->fetchAll();
    }
    public function create(string $name, string $email, string $passwordHash, string $role = 'operator'): void
    {
        Database::getConnection()->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)')->execute([$name, $email, $passwordHash, $role]);
    }
    public function updateInfo(int $id, string $name, string $role): void
    {
        Database::getConnection()->prepare('UPDATE users SET name = ?, role = ? WHERE id = ?')->execute([$name, $role, $id]);
    }
    public function updatePassword(int $id, string $newHash): void
    {
        Database::getConnection()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([$newHash, $id]);
    }
    public function delete(int $id): void
    {
        Database::getConnection()->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
    }
}