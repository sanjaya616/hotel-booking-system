<?php
// No session or auth needed for public pages
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Granbell Hotel Colombo</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,700;1,400;1,500&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>

<body>
    <!-- Custom cursor -->
    <div class="cursor"></div>
    <div class="cursor-ring"></div>

    <!-- Navigation -->
    <nav class="nav">
        <a href="<?= BASE_URL ?>" class="nav-logo">
            <img src="<?= BASE_URL ?>/assets/images/logo.jpg" alt="Granbell Hotel Colombo" class="nav-logo-img" style="height:38px; width:auto;">
            <span class="nav-logo-text">
                <span class="brand">GRANBELL</span>
                <span class="sub">COLOMBO</span>
            </span>
        </a>
        <ul class="nav-links">
            <li><a href="<?= BASE_URL ?>">Home</a></li>
            <li><a href="<?= BASE_URL ?>/rooms">Rooms</a></li>
            <li><a href="<?= BASE_URL ?>/dining">Dining</a></li>
            <li><a href="<?= BASE_URL ?>/about">About</a></li>
            <li><a href="<?= BASE_URL ?>/contact">Contact</a></li>
        </ul>
        <button class="nav-book">Book Now</button>
    </nav>