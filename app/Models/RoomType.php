<?php

namespace app\Models;

use app\Core\Database;

class RoomType
{
    public static function all(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('SELECT * FROM room_type ORDER BY base_price_usd');
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('SELECT * FROM room_type WHERE room_type_id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
}
