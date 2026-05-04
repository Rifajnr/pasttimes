<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasttime | Home</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <nav>
        <!-- LEFT -->
        <div class="nav-left">
            <img src="image/pasttime%20logo.jpg" alt="Logo" class="logo">
        </div>

        <!-- CENTER -->
        <div class="nav-center">
            <a href="index.php">Home</a>
            <a href="shop.php">Shop</a>
            <a href="man.php">Men</a>
            <a href="women.php">Women</a>
            <a href="sell.php">Sell</a>
        </div>

        <!-- RIGHT -->
        <div class="nav-right">
            <input type="text" placeholder="Search clothes..." class="search">

            <div class="auth-group">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="login.php" class="auth-link">Login</a>
                    <a href="register.php" class="auth-button">Register</a>
                <?php else: ?>
                    <span class="username">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="logout.php" class="auth-button">Logout</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>

<!-- HERO SECTION -->
<section class="hero">
    <video class="hero-video" autoplay muted loop playsinline>
        <source src="image/video/pasttime.mp4" type="video/mp4">
    </video>

    <div class="hero-content">
        <h1>Discover Your Style with Pasttime</h1>
        <p>Buy and sell pre-loved fashion. Affordable, stylish, and sustainable.</p>

        <div class="buttons">
            <a href="shop.php" class="btn primary">Shop Now</a>
            <a href="sell.php" class="btn secondary">Sell Your Clothes</a>
        </div>
    </div>

    <!--  NEW WELCOME OVERLAY INSIDE VIDEO -->
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="welcome-overlay">
            <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>.</h1>
            <p>Browse new arrivals or sell your items.</p>
        </div>
    <?php endif; ?>

</section>

<!-- FEATURED PRODUCTS -->
<h2 class="section-title">Featured Items</h2>
<section class="products">
   

    <div class="product-grid">

        <div class="product">
           
            <h3>Vintage Shirt</h3>
            <p>R150</p>
            <button>Add to Cart</button>
        </div>

        <div class="product">
            
            <h3>Denim Jacket</h3>
            <p>R350</p>
            <button>Add to Cart</button>
        </div>

        <div class="product">
            
            <h3>Classic Sneakers</h3>
            <p>R500</p>
            <button>Add to Cart</button>
        </div>

        <div class="product">
            
            <h3>Summer Dress</h3>
            <p>R250</p>
            <button>Add to Cart</button>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-col about">
            <h3>Pasttime</h3>
            <p>Buy and sell pre-loved fashion. Affordable, stylish, and sustainable.</p>
        </div>

        <div class="footer-col contact">
            <h4>Contact</h4>
            <p>Email: support@pasttime.example</p>
            <p>Phone: +27 12 345 6789</p>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Pasttime. All rights reserved. <a href="#">Privacy</a> • <a href="#">Terms</a></p>

        <div class="payment-logos" aria-label="Accepted payments">
            <!-- Visa -->
            <svg class="pay-icon" viewBox="0 0 36 24" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="false">
                <rect width="36" height="24" rx="3" fill="none"/>
                <path d="M6 6h6l2 12H12l-2-6-1 6H6z" fill="#e6f3e8" opacity="0.95"/>
                <path d="M14 6h3l2 12h-3l-2-12z" fill="#cfe6d1"/>
            </svg>

            <!-- Mastercard (simplified) -->
            <svg class="pay-icon" viewBox="0 0 36 24" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="false">
                <circle cx="14" cy="12" r="6" fill="#e59a6b"/>
                <circle cx="22" cy="12" r="6" fill="#d95f50"/>
            </svg>

            <!-- PayPal (stylized) -->
            <svg class="pay-icon" viewBox="0 0 36 24" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="false">
                <rect x="3" y="6" width="30" height="12" rx="2" fill="#203f2a" />
                <path d="M9 10h6l-1 4H10z" fill="#e6f3e8"/>
            </svg>
        </div>
    </div>
</footer>

</body>
</html>