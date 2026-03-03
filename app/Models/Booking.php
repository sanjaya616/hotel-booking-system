<?php

namespace app\Models;

use app\Core\Database;

class Booking
{
    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('
            INSERT INTO booking (guest_id, room_id, check_in_date, check_out_date, num_guests,
                                 booking_status, total_amount, tax_amount, special_requests, source)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([
            $data['guest_id'],
            $data['room_id'],
            $data['check_in_date'],
            $data['check_out_date'],
            $data['num_guests'],
            $data['booking_status'] ?? 'PENDING',
            $data['total_amount'],
            $data['tax_amount'] ?? 0,
            $data['special_requests'] ?? null,
            $data['source'] ?? 'DIRECT'
        ]);
        return (int)$db->lastInsertId();
    }

    public static function getById(int $id): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('SELECT * FROM booking WHERE booking_id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function isRoomAvailable(int $roomId, string $checkIn, string $checkOut): bool
    {
        $db = Database::getInstance();
        $sql = "
            SELECT COUNT(*) FROM booking
            WHERE room_id = ?
              AND booking_status IN ('PENDING', 'CONFIRMED')
              AND NOT (check_out_date <= ? OR check_in_date >= ?)
        ";
        $stmt = $db->prepare($sql);
        $stmt->execute([$roomId, $checkIn, $checkOut]);
        return $stmt->fetchColumn() == 0;
    }
}
