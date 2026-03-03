<?php

namespace app\Models;

use app\Core\Database;

class Room
{
    public static function all(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT r.*, rt.type_name, rt.base_price_usd, rt.amenities, rt.max_guests, rt.image_url
            FROM room r
            JOIN room_type rt ON r.room_type_id = rt.room_type_id
            WHERE r.is_active = 1 AND r.status = "AVAILABLE"
            ORDER BY rt.base_price_usd
        ');
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('
            SELECT r.*, rt.type_name, rt.description, rt.base_price_usd, rt.amenities, rt.max_guests, rt.image_url
            FROM room r
            JOIN room_type rt ON r.room_type_id = rt.room_type_id
            WHERE r.room_id = ? AND r.is_active = 1
        ');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Find available rooms for given date range and number of guests.
     */
    public static function findAvailable(string $checkIn, string $checkOut, int $guests): array
    {
        $db = Database::getInstance();
        $sql = "
            SELECT r.*, rt.type_name, rt.base_price_usd, rt.amenities, rt.max_guests, rt.image_url
            FROM room r
            JOIN room_type rt ON r.room_type_id = rt.room_type_id
            WHERE r.is_active = 1
              AND r.status = 'AVAILABLE'
              AND rt.max_guests >= :guests
              AND r.room_id NOT IN (
                  SELECT room_id FROM booking
                  WHERE booking_status IN ('PENDING', 'CONFIRMED')
                    AND NOT (check_out_date <= :check_in OR check_in_date >= :check_out)
              )
            ORDER BY rt.base_price_usd
        ";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':check_in' => $checkIn,
            ':check_out' => $checkOut,
            ':guests' => $guests
        ]);
        return $stmt->fetchAll();
    }
}
