<?php

namespace app\Controllers;

use Stripe\Stripe;
use Stripe\PaymentIntent;
use app\Models\Booking;
use app\Models\Payment;

class PaymentController
{

    // Called via AJAX from payment page to create a PaymentIntent
    public function createIntent(): void
    {
        header('Content-Type: application/json');

        if (!isset($_SESSION['booking_id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'No active booking']);
            exit;
        }

        $bookingId = $_SESSION['booking_id'];
        $booking = Booking::getById($bookingId);
        if (!$booking) {
            http_response_code(404);
            echo json_encode(['error' => 'Booking not found']);
            exit;
        }

        Stripe::setApiKey(STRIPE_SECRET);

        try {
            $intent = PaymentIntent::create([
                'amount'   => (int)($booking['total_amount'] * 100), // in cents
                'currency' => 'usd',
                'metadata' => ['booking_id' => $bookingId]
            ]);

            echo json_encode(['clientSecret' => $intent->client_secret]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    // Stripe webhook endpoint (called by Stripe after payment)
    public function handleWebhook(): void
    {
        $payload = file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
        $endpoint_secret = STRIPE_WEBHOOK_SECRET;

        try {
            $event = \Stripe\Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
        } catch (\UnexpectedValueException $e) {
            http_response_code(400);
            exit;
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            http_response_code(400);
            exit;
        }

        switch ($event->type) {
            case 'payment_intent.succeeded':
                $intent = $event->data->object;
                $bookingId = $intent->metadata->booking_id;

                // Update booking status to CONFIRMED
                $db = \app\Core\Database::getInstance();
                $db->prepare('UPDATE booking SET booking_status = "CONFIRMED" WHERE booking_id = ?')
                    ->execute([$bookingId]);

                // Insert payment record
                Payment::create([
                    'booking_id'        => $bookingId,
                    'amount'            => $intent->amount / 100,
                    'currency'          => $intent->currency,
                    'method'            => 'CC',
                    'status'            => 'PAID',
                    'transaction_ref'   => $intent->id,
                    'stripe_intent_id'  => $intent->id,
                    'paid_at'           => date('Y-m-d H:i:s')
                ]);

                // TODO: Send confirmation email
                break;

            default:
                // Unexpected event
                http_response_code(400);
                exit;
        }

        http_response_code(200);
    }
}
