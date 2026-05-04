<?php
session_start();
include("DBconn.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// WOMEN CLOTHES
$sql = "SELECT * FROM clothes WHERE status='available' AND category='Women'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Women’s Clothing - Pastimes</title>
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
<h2>Explore Women's Collection</h2>
<p style="text-align:center; color:#666; margin-bottom:30px;">
    Discover affordable, stylish pre-loved fashion curated just for you.
</p>

    <div class="products">

        <?php while($row = $result->fetch_assoc()): ?>

            <div class="card">

                <img src="image/<?php echo $row['image']; ?>">

                <h3><?php echo $row['title']; ?></h3>

                <p><?php echo $row['description']; ?></p>

                <strong>R <?php echo $row['price']; ?></strong>

                <button>Buy Now</button>

            </div>

        <?php endwhile; ?>

    </div>

</div>
    

<!-- 🔥 SLIDESHOW -->
<div class="slider">
    <div class="slides">
        <img src="image/dress 1.jpeg">
        <img src="image/dress 2.jpeg">
        <img src="image/rdress.jpeg">
    </div>
</div>

<!-- CATEGORY SECTIONS -->
<div class="category-section">
    <h4>Women</h4>
    <div class="slider">
        <div class="slides">
            <img src="image/woman top 4.jpeg" alt="Women category image 1">
            <img src="image/women shorts.jpeg" alt="Women category image 2">
            <img src="image/women mini.jpeg" alt="Women category image 3">
        </div>
    </div>
</div>

<div class="category-section">
    <h4>Dresses</h4>
    <div class="slider">
        <div class="slides">
            <img src="image/dress 1.jpeg" alt="Dresses category image 1">
            <img src="image/dress 2.jpeg" alt="Dresses category image 2">
            <img src="image/rdress.jpeg" alt="Dresses category image 3">
        </div>
    </div>
</div>

    </div>
</div>

<div class="category-section">
    <h4>Shoes</h4>
    <div class="slider">
        <div class="slides">
            <img src="image/woman shoe.jpeg" alt="Shoes 1">
            <img src="image/heels.jpg" alt="Shoes 2">
            <img src="image/woman shoe 3.jpeg" alt="Shoes 3">
        </div>
    </div>
</div>

<div class="category-section">
    <h4>Pants</h4>
    <div class="slider">
        <div class="slides">
            <img src="image/women mini.jpeg" alt="Pants 1">
            <img src="image/women shorts.jpeg" alt="Pants 2">
            <img src="image/p" alt="Pants 3">
        </div>
    </div>
</div>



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