<?php
session_start();
include("DBconn.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// MEN CLOTHES
$sql = "SELECT * FROM clothes WHERE status='available' AND category='Men'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Men’s Clothing - Pasttime</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <nav>
        <div class="nav-left">
            <img src="image/pasttime%20logo.jpg" alt="Logo" class="logo">
        </div>
        <div class="nav-center">
            <a href="index.php">Home</a>
            <a href="shop.php">Shop</a>
            <a href="man.php">Men</a>
            <a href="women.php">Women</a>
            <a href="sell.php">Sell</a>
        </div>
        <div class="nav-right">
            <input type="text" placeholder="Search clothes..." class="search">
            <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </nav>
</header>

<div class="container">

    <h2>Explore Men's Collection</h2>
    <p style="text-align:center; color:#666; margin-bottom:30px;">
        Shop quality pre-loved men's fashion at great prices.
    </p>

    <div class="products">

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>

                <div class="card">

                    <img src="image/<?php echo $row['image']; ?>">

                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>

                    <p><?php echo htmlspecialchars($row['description']); ?></p>

                    <strong>R <?php echo htmlspecialchars($row['price']); ?></strong>

                    <button>Add to Cart</button>

                </div>

            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center;">No men's clothing items available.</p>
        <?php endif; ?>

    </div>

</div>
<!--  HERO SLIDER -->
<div class="slider">
    <div class="slides">
        <img src="image/man 1.jpeg">
        <img src="image/man top 2.jpeg">
        <img src="image/tshirt nutral.jpeg">
    </div>
</div>

<!-- CATEGORY SECTIONS -->
<div class="category-section">
    <h4>Men</h4>
    <div class="slider">
        <div class="slides">
            <img src="image/man 1.jpeg">
            <img src="image/man shoes 2.jpeg">
            <img src="image/man top 2.jpeg">
        </div>
    </div>
</div>

<div class="category-section">
    <h4>T-Shirts</h4>
    <div class="slider">
        <div class="slides">
            <img src="image/tshirt nutral.jpeg">
            <img src="image/man top 2.jpeg">
            <img src="image/man 1.jpeg">
        </div>
    </div>
</div>

<div class="category-section">
    <h4>Shoes</h4>
    <div class="slider">
        <div class="slides">
            <img src="image/man shoe 3.jpeg">
            <img src="image/man shoes 2.jpeg">
        </div>
    </div>
</div>


    </div>
</div>

<!-- PRODUCTS -->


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