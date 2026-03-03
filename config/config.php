<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'granbell_db');
define('DB_USER', 'root');
define('DB_PASS', '');          // ← your MySQL password

// Site base URL (used for assets and links)
define('BASE_URL', 'http://localhost/granbell-system/public');

// Stripe keys (test mode – replace with your own when ready)
define('STRIPE_PUBLIC', 'pk_test_...');
define('STRIPE_SECRET', 'sk_test_...');
define('STRIPE_WEBHOOK_SECRET', 'whsec_...');

// Mail settings (Gmail)
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_USER', 'your@gmail.com');
define('MAIL_PASS', 'your_app_password');
define('MAIL_FROM', 'Granbell Hotel <noreply@granbellhotel.lk>');

// Cloudinary (optional – for image uploads)
define('CLOUDINARY_CLOUD', 'your_cloud_name');
define('CLOUDINARY_KEY', 'your_api_key');
define('CLOUDINARY_SECRET', 'your_api_secret');

// Tax rate (Sri Lanka VAT)
define('TAX_RATE', 0.12);
