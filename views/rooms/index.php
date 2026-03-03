<?php require __DIR__ . '/../layout/header.php'; ?>

<!-- SEARCH BAR (same as homepage) -->
<?php $formAction = '/rooms'; ?>
<?php include __DIR__ . '/../partials/search-form.php'; ?>

<!-- ROOMS LISTING -->
<section class="rooms-section" style="padding-top: 2rem;">
    <div class="container">
        <div class="rooms-header">
            <div>
                <div class="sec-label">
                    <div class="sec-label-line"></div>
                    <span>THE RESIDENCE</span>
                </div>
                <h2 class="sec-title">Available <em>Rooms</em></h2>
            </div>
        </div>

        <?php if (isset($error)): ?>
            <div style="background: #fee; color: #c00; padding: 1rem; border-radius: 4px; margin-bottom: 2rem;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (empty($rooms)): ?>
            <p style="text-align: center; font-size: 1.2rem; color: var(--muted);">No rooms match your criteria.</p>
        <?php else: ?>
            <div class="rooms-mosaic" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));">
                <?php foreach ($rooms as $room): ?>
                    <div class="room-tile">
                        <div class="room-tile-img" style="background-image: url('<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($room['image_url'] ?? 'room-placeholder.jpg') ?>');"></div>
                        <div class="room-tile-overlay"></div>
                        <div class="room-tile-content">
                            <div class="room-tile-tag"><?= htmlspecialchars($room['type_name']) ?></div>
                            <div class="room-tile-name"><?= htmlspecialchars($room['room_number']) ?></div>
                            <div class="room-tile-price">$ <?= number_format($room['base_price_usd'], 2) ?> / night</div>
                        </div>
                        <a href="<?= BASE_URL ?>/rooms/<?= $room['room_id'] ?>" class="room-tile-btn">View Room</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>