<?php require __DIR__ . '/../layout/header.php'; ?>

<?php
$booking = $_SESSION['booking'] ?? null;
if (!$booking): ?>
    <div style="text-align: center; padding: 5rem;">No booking data found. <a href="<?= BASE_URL ?>/rooms">Browse rooms</a></div>
    <?php require __DIR__ . '/../layout/footer.php';
    return; ?>
<?php endif; ?>

<section class="booking-step" style="padding: 7rem 5rem;">
    <div class="container" style="max-width: 800px;">
        <div class="sec-label">
            <div class="sec-label-line"></div>
            <span>RESERVATION</span>
        </div>
        <h2 class="sec-title">Your <em>details</em></h2>

        <!-- Booking summary -->
        <div style="background: var(--sand); padding: 2rem; border-radius: 8px; margin-bottom: 2rem;">
            <h3 style="font-family: 'Playfair Display', serif; margin-bottom: 1rem;">Booking Summary</h3>
            <p><strong>Room:</strong> <?= htmlspecialchars($booking['room']['type_name']) ?></p>
            <p><strong>Check‑in:</strong> <?= $booking['check_in'] ?> &nbsp; | &nbsp; <strong>Check‑out:</strong> <?= $booking['check_out'] ?></p>
            <p><strong>Guests:</strong> <?= $booking['guests'] ?> | <strong>Nights:</strong> <?= $booking['nights'] ?></p>
            <p><strong>Subtotal:</strong> $<?= number_format($booking['subtotal'], 2) ?></p>
            <p><strong>Tax (12%):</strong> $<?= number_format($booking['tax'], 2) ?></p>
            <p style="font-size: 1.2rem;"><strong>Total:</strong> $<?= number_format($booking['total'], 2) ?></p>
        </div>

        <?php if (isset($_SESSION['booking_errors'])): ?>
            <div style="background: #fee; color: #c00; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
                <?php foreach ($_SESSION['booking_errors'] as $err): ?>
                    <div><?= htmlspecialchars($err) ?></div>
                <?php endforeach; ?>
            </div>
            <?php unset($_SESSION['booking_errors']); ?>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/booking/create">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div>
                    <label for="first_name" style="display: block; margin-bottom: 0.5rem;">First Name *</label>
                    <input type="text" name="first_name" id="first_name" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                <div>
                    <label for="last_name" style="display: block; margin-bottom: 0.5rem;">Last Name *</label>
                    <input type="text" name="last_name" id="last_name" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
                </div>
            </div>
            <div style="margin-top: 1.5rem;">
                <label for="email" style="display: block; margin-bottom: 0.5rem;">Email *</label>
                <input type="email" name="email" id="email" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <div style="margin-top: 1.5rem;">
                <label for="phone" style="display: block; margin-bottom: 0.5rem;">Phone (optional)</label>
                <input type="text" name="phone" id="phone" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <div style="margin-top: 1.5rem;">
                <label for="country" style="display: block; margin-bottom: 0.5rem;">Country (optional)</label>
                <input type="text" name="country" id="country" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <div style="margin-top: 1.5rem;">
                <label for="special_requests" style="display: block; margin-bottom: 0.5rem;">Special requests (optional)</label>
                <textarea name="special_requests" id="special_requests" rows="3" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;"></textarea>
            </div>
            <div style="margin-top: 2rem;">
                <button type="submit" class="btn-hero-primary">Proceed to Payment</button>
                <a href="<?= BASE_URL ?>/rooms" class="btn-hero-ghost" style="margin-left: 1rem;">Cancel</a>
            </div>
        </form>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>