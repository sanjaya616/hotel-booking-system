<?php require __DIR__ . '/../layout/header.php'; ?>

<?php
if (!$booking): ?>
    <div style="text-align: center; padding: 5rem;">Booking not found. <a href="<?= BASE_URL ?>/rooms">Browse rooms</a></div>
    <?php require __DIR__ . '/../layout/footer.php';
    return; ?>
<?php endif; ?>

<section class="booking-confirmation" style="padding: 7rem 5rem; text-align: center;">
    <div class="container" style="max-width: 600px;">
        <div style="font-size: 5rem; color: var(--terracotta); margin-bottom: 1rem;">✓</div>
        <h2 class="sec-title" style="margin-bottom: 1rem;">Booking <em>confirmed!</em></h2>
        <p style="font-size: 1.2rem; margin-bottom: 2rem;">Thank you for choosing Granbell Hotel Colombo.</p>

        <div style="background: var(--sand); padding: 2rem; border-radius: 8px; text-align: left;">
            <p><strong>Booking reference:</strong> <?= 'GBH-' . date('Y') . '-' . str_pad($booking['booking_id'], 4, '0', STR_PAD_LEFT) ?></p>
            <p><strong>Name:</strong> <?= htmlspecialchars($booking['guest_name'] ?? 'Guest') ?></p>
            <p><strong>Check‑in:</strong> <?= $booking['check_in_date'] ?> &nbsp; | &nbsp; <strong>Check‑out:</strong> <?= $booking['check_out_date'] ?></p>
            <p><strong>Total paid:</strong> $<?= number_format($booking['total_amount'], 2) ?></p>
        </div>

        <p style="margin-top: 2rem;">A confirmation email has been sent to your inbox.</p>
        <a href="<?= BASE_URL ?>" class="btn-hero-primary" style="margin-top: 2rem;">Return to Home</a>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>