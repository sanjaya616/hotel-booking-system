<?php

namespace app\Models;

use app\Core\Database;

class Guest
{
    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('
            INSERT INTO guest (first_name, last_name, email, phone, country, nationality, passport_no)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['phone'] ?? null,
            $data['country'] ?? null,
            $data['nationality'] ?? null,
            $data['passport_no'] ?? null
        ]);
        return (int)$db->lastInsertId();
    }

    public static function getById(int $id): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('SELECT * FROM guest WHERE guest_id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
}
