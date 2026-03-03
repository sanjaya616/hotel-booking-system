<?php if (empty($_SESSION['admin_id'])): ?>
    <div class="admin-login" style="padding:120px 5rem;">
        <h2>Admin Login</h2>
        <form method="post" action="/api/admin/login.php">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>
<?php else: ?>
    <div class="admin-panel">
        <div class="admin-header">
            <h1>Admin Dashboard</h1>
            <button class="admin-logout" onclick="location.href='/api/admin/logout.php'">Logout</button>
        </div>
        <div class="admin-stats">
            <div class="stat-card">
                <h3>Total Bookings</h3>
                <div class="stat-number" id="stat-bookings">0</div>
            </div>
            <div class="stat-card">
                <h3>Revenue (MTD)</h3>
                <div class="stat-number" id="stat-revenue">$0</div>
            </div>
            <div class="stat-card">
                <h3>Occupancy</h3>
                <div class="stat-number" id="stat-occupancy">0%</div>
            </div>
        </div>
        <div class="admin-tables">
            <div class="admin-table">
                <h2>Recent Bookings</h2>
                <table id="bookings-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Guest</th>
                            <th>Room</th>
                            <th>Check-in</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- populated by JS -->
                    </tbody>
                </table>
            </div>
            <div class="admin-table">
                <h2>Room Status</h2>
                <table id="rooms-table">
                    <thead>
                        <tr>
                            <th>Room</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Next Booking</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- populated by JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>