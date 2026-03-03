<?php require __DIR__ . '/../layout/header.php'; ?>

<section class="room-detail" style="padding: 7rem 5rem;">
    <div class="container" style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem;">
        <!-- Left column: gallery & description -->
        <div>
            <div class="room-gallery" style="margin-bottom: 2rem;">
                <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($room['image_url'] ?? 'room-placeholder.jpg') ?>" alt="<?= htmlspecialchars($room['type_name']) ?>" style="width: 100%; height: 400px; object-fit: cover; border-radius: 8px;">
            </div>
            <h1 style="font-family: 'Playfair Display', serif; font-size: 2.5rem; margin-bottom: 0.5rem;"><?= htmlspecialchars($room['type_name']) ?></h1>
            <p class="room-number" style="color: var(--muted); margin-bottom: 1.5rem;">Room <?= htmlspecialchars($room['room_number']) ?>, Floor <?= $room['floor_number'] ?></p>
            <p style="margin-bottom: 2rem; line-height: 1.8;"><?= nl2br(htmlspecialchars($room['description'] ?? '')) ?></p>

            <h3 style="font-family: 'Playfair Display', serif; margin-bottom: 1rem;">Amenities</h3>
            <?php
            $amenities = json_decode($room['amenities'] ?? '[]', true);
            if (!empty($amenities)):
            ?>
                <ul style="list-style: none; padding: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                    <?php foreach ($amenities as $item): ?>
                        <li style="display: flex; align-items: center; gap: 0.5rem;"><span style="color: var(--terracotta);">✓</span> <?= htmlspecialchars($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <!-- Right column: booking card -->
        <div class="booking-card" style="background: var(--cream); padding: 2rem; border-radius: 8px; position: sticky; top: 100px;">
            <h3 style="font-family: 'Playfair Display', serif; margin-bottom: 1.5rem;">Book This Room</h3>
            <form action="/booking" method="POST">
                <input type="hidden" name="room_id" value="<?= $room['room_id'] ?>">
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem;">Check‑in</label>
                    <input type="text" name="check_in" placeholder="Add date" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem;">Check‑out</label>
                    <input type="text" name="check_out" placeholder="Add date" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem;">Guests</label>
                    <select name="guests" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px;">
                        <?php for ($i = 1; $i <= $room['max_guests']; $i++): ?>
                            <option value="<?= $i ?>"><?= $i ?> Adult<?= $i > 1 ? 's' : '' ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <button type="submit" class="btn-hero-primary" style="width: 100%;">Check Availability</button>
            </form>
            <p style="text-align: center; margin-top: 1rem; font-size: 0.9rem;">Price per night: <strong>$<?= number_format($room['base_price_usd'], 2) ?></strong></p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>