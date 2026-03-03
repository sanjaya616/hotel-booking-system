<?php

namespace app\Models;

use app\Core\Database;

class Payment
{
    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('
            INSERT INTO payment (booking_id, amount, currency, method, status, transaction_ref, stripe_intent_id, paid_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([
            $data['booking_id'],
            $data['amount'],
            $data['currency'] ?? 'USD',
            $data['method'] ?? 'CC',
            $data['status'] ?? 'PAID',
            $data['transaction_ref'] ?? null,
            $data['stripe_intent_id'] ?? null,
            $data['paid_at'] ?? date('Y-m-d H:i:s')
        ]);
        return (int)$db->lastInsertId();
    }
}
