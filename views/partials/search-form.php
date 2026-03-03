<?php
// $formAction is optional – if not set, default to /booking
$formAction = $formAction ?? '/booking';
$checkIn = $_GET['check_in'] ?? '';
$checkOut = $_GET['check_out'] ?? '';
$guests = $_GET['guests'] ?? 2;
?>
<div class="search-float">
    <form class="search-bar" method="GET" action="<?= BASE_URL . $formAction ?>">
        <div class="search-field">
            <label for="check_in">CHECK IN</label>
            <input type="text" name="check_in" id="check_in" placeholder="Add date" value="<?= htmlspecialchars($checkIn) ?>">
        </div>
        <div class="search-field">
            <label for="check_out">CHECK OUT</label>
            <input type="text" name="check_out" id="check_out" placeholder="Add date" value="<?= htmlspecialchars($checkOut) ?>">
        </div>
        <div class="search-field">
            <label for="guests">GUESTS</label>
            <select name="guests" id="guests">
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <option value="<?= $i ?>" <?= $guests == $i ? 'selected' : '' ?>><?= $i ?> Adult<?= $i > 1 ? 's' : '' ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <button type="submit" class="search-btn">Check Availability</button>
    </form>
</div>