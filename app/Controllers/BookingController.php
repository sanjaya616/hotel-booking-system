<?php

namespace app\Controllers;

use app\Models\Room;
use app\Models\Booking;
use app\Models\Guest;

class BookingController
{

    // Step 1 – Show guest details form
    public function step1(): void
    {
        // Retrieve room and dates from GET parameters
        $roomId = $_GET['room_id'] ?? null;
        $checkIn = $_GET['check_in'] ?? '';
        $checkOut = $_GET['check_out'] ?? '';
        $guests = (int)($_GET['guests'] ?? 2);

        if (!$roomId || !$checkIn || !$checkOut) {
            header('Location: ' . BASE_URL . '/rooms');
            exit;
        }

        // Validate dates
        if (strtotime($checkIn) === false || strtotime($checkOut) === false || $checkOut <= $checkIn) {
            $error = 'Invalid dates selected.';
        }

        // Check availability
        if (!isset($error) && !Booking::isRoomAvailable($roomId, $checkIn, $checkOut)) {
            $error = 'Sorry, this room is no longer available for the selected dates.';
        }

        // Get room details
        $room = Room::find($roomId);
        if (!$room) {
            header('Location: ' . BASE_URL . '/rooms');
            exit;
        }

        // Calculate price (simplified – you can use a helper later)
        $nights = (strtotime($checkOut) - strtotime($checkIn)) / (60 * 60 * 24);
        $subtotal = $room['base_price_usd'] * $nights;
        $tax = $subtotal * TAX_RATE;
        $total = $subtotal + $tax;

        // Store booking data in session for later steps
        $_SESSION['booking'] = [
            'room_id'      => $roomId,
            'room'         => $room,
            'check_in'     => $checkIn,
            'check_out'    => $checkOut,
            'guests'       => $guests,
            'nights'       => $nights,
            'subtotal'     => $subtotal,
            'tax'          => $tax,
            'total'        => $total
        ];

        require __DIR__ . '/../../views/booking/step1.php';
    }

    // Process guest details and proceed to payment
    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/rooms');
            exit;
        }

        $bookingData = $_SESSION['booking'] ?? null;
        if (!$bookingData) {
            header('Location: ' . BASE_URL . '/rooms');
            exit;
        }

        // Validate guest fields
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName  = trim($_POST['last_name'] ?? '');
        $email     = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $phone     = trim($_POST['phone'] ?? '');
        $country   = trim($_POST['country'] ?? '');
        $requests  = trim($_POST['special_requests'] ?? '');

        $errors = [];
        if (empty($firstName)) $errors[] = 'First name is required.';
        if (empty($lastName)) $errors[] = 'Last name is required.';
        if (!$email) $errors[] = 'Valid email is required.';

        if (!empty($errors)) {
            $_SESSION['booking_errors'] = $errors;
            header('Location: ' . BASE_URL . '/booking/step1');
            exit;
        }

        // Create guest record (no password)
        $guestId = Guest::create([
            'first_name' => htmlspecialchars($firstName),
            'last_name'  => htmlspecialchars($lastName),
            'email'      => $email,
            'phone'      => htmlspecialchars($phone),
            'country'    => htmlspecialchars($country),
        ]);

        // Create booking record (status PENDING)
        $bookingId = Booking::create([
            'guest_id'        => $guestId,
            'room_id'         => $bookingData['room_id'],
            'check_in_date'   => $bookingData['check_in'],
            'check_out_date'  => $bookingData['check_out'],
            'num_guests'      => $bookingData['guests'],
            'booking_status'  => 'PENDING',
            'total_amount'    => $bookingData['total'],
            'tax_amount'      => $bookingData['tax'],
            'special_requests' => htmlspecialchars($requests),
            'source'          => 'DIRECT'
        ]);

        // Store booking ID in session for payment step
        $_SESSION['booking_id'] = $bookingId;
        $_SESSION['guest_id'] = $guestId;

        // Redirect to payment page
        header('Location: ' . BASE_URL . '/booking/payment');
        exit;
    }

    // Step 2 – Payment page (Stripe)
    public function payment(): void
    {
        if (!isset($_SESSION['booking_id'])) {
            header('Location: ' . BASE_URL . '/rooms');
            exit;
        }

        $bookingId = $_SESSION['booking_id'];
        $booking = Booking::getById($bookingId);
        if (!$booking) {
            header('Location: ' . BASE_URL . '/rooms');
            exit;
        }

        require __DIR__ . '/../../views/booking/payment.php';
    }

    // Step 3 – Confirmation page
    public function confirmation(): void
    {
        $bookingId = $_GET['id'] ?? null;
        if (!$bookingId) {
            header('Location: ' . BASE_URL . '/rooms');
            exit;
        }

        $booking = Booking::getById($bookingId);
        if (!$booking) {
            header('Location: ' . BASE_URL . '/rooms');
            exit;
        }

        // Clear session booking data
        unset($_SESSION['booking'], $_SESSION['booking_id'], $_SESSION['guest_id']);

        require __DIR__ . '/../../views/booking/confirmation.php';
    }
}
