<?php
// src/api/rooms.php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

try {
    $db = Database::getConnection();

    // Handle different actions
    $action = $_GET['action'] ?? '';

    if ($action === 'types') {
        // Return all room types
        $stmt = $db->query("SELECT room_type_id, type_name, description, base_price_usd, amenities, image_url, max_guests FROM room_type ORDER BY base_price_usd ASC");
        $types = $stmt->fetchAll();

        echo json_encode([
            'success' => true,
            'data' => $types
        ]);
        exit;
    }

    // If no valid action, return error
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid action']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
