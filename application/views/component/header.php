<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avora Rentals</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/templatemo-noir-fashion.css') ?>">
</head>
<body>
    <nav id="navbar">
        <div class="nav-container">
            <a href="#home" class="logo-link">
                <svg class="logo-svg" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="logoGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#fff;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#00bfff;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    <polygon points="50,10 20,50 50,90 80,50" fill="none" stroke="url(#logoGrad)" stroke-width="3"/>
                    <circle cx="50" cy="50" r="5" fill="url(#logoGrad)"/>
                </svg>
                <span class="logo-text">Avora Rentals</span>
            </a>
            <ul class="nav-links">
                    <li><a href="<?= base_url('/') ?>" class="nav-link">Home</a></li>
                    <li><a href="<?= base_url('/') ?>#about" class="nav-link">About</a></li>
                    <li><a href="<?= base_url('/') ?>#cars" class="nav-link">Cars</a></li>
                    <li><a href="<?= base_url('/') ?>#featured" class="nav-link">Featured</a></li>
                    <li><a href="<?= base_url('/') ?>#contact" class="nav-link">Contact</a></li>
                    <li><a href="<?= base_url('/') ?>#booking" class="nav-cta">Book Now</a></li>
                    <li><a href="https://wa.me/971564225868" class="nav-cta" target="_blank">WhatsApp</a></li>
                </ul>
            <div class="menu-toggle" id="menuToggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <div class="mobile-nav" id="mobileNav">
        <ul class="mobile-nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#cars">Cars</a></li>
            <li><a href="#featured">Featured</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </div>

<!-- <script src="<?= base_url('assets/js/templatemo-noir-scripts.js'); ?>"></script> -->
</body>
</html>
