<div class="nav" id="navbar">
    <a href="#" class="nav-logo" onclick="showPage('home'); return false;">
        <div class="nav-logomark">G</div>
        <div class="nav-logo-text">
            <span class="brand">GRANBELL</span>
            <span class="sub">COLOMBO</span>
        </div>
    </a>
    <ul class="nav-links">
        <li><a href="#" onclick="showPage('home'); return false;" class="active">Home</a></li>
        <li><a href="#" onclick="showPage('rooms'); return false;">Rooms</a></li>
        <li><a href="#" onclick="showPage('booking'); return false;">Booking</a></li>
        <li><a href="#" onclick="showPage('contact'); return false;">Contact</a></li>
        <?php if (!empty($_SESSION['admin_id'])): ?>
            <li><a href="#" onclick="showPage('admin'); return false;">Admin</a></li>
        <?php endif; ?>
    </ul>
    <button class="nav-book" onclick="showPage('booking');">Book Now</button>
</div>