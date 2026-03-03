<?php

namespace app\Controllers;

use app\Models\Room;
use app\Models\RoomType;

class RoomController
{
    public function index(): void
    {
        // Get filter parameters
        $checkIn = $_GET['check_in'] ?? '';
        $checkOut = $_GET['check_out'] ?? '';
        $guests = (int)($_GET['guests'] ?? 2);

        $rooms = [];

        if ($checkIn && $checkOut) {
            // Validate dates (simple)
            if (strtotime($checkIn) && strtotime($checkOut) && $checkOut > $checkIn) {
                $rooms = Room::findAvailable($checkIn, $checkOut, $guests);
            } else {
                $error = 'Invalid dates selected.';
            }
        } else {
            // No filters – show all active rooms
            $rooms = Room::all();
        }

        // Pass data to view
        require __DIR__ . '/../../views/rooms/index.php';
    }

    public function show(int $id): void
    {
        $room = Room::find($id);
        if (!$room) {
            http_response_code(404);
            echo "Room not found";
            return;
        }
        require __DIR__ . '/../../views/rooms/detail.php';
    }
}
