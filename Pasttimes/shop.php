<?php
session_start();
include("DBconn.php");

// GET ALL CLOTHES
$sql = "SELECT * FROM clothes WHERE status='available'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shop | Pasttime</title>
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
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php else: ?>
                <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php">Logout</a>
            <?php endif; ?>
        </div>
    </nav>
</header>

<!-- HERO -->
<div class="shop-hero">
    <h1>Shop All Clothing</h1>
    <p>Browse men's and women's fashion in one place</p>
</div>

<div class="shop-container">

    <!-- WOMEN -->
    <h2 class="shop-title"><a href="women.php">Women's Collection</a></h2>
    <div class="shop-grid">

        <?php
        if ($result && $result->num_rows > 0):
            $result->data_seek(0);
            while($row = $result->fetch_assoc()):
                if ($row['category'] == 'Women'):

                    $isPlaceholder = empty($row['image']);
                    $image = $isPlaceholder ? "image/placeholder.jpg" : "image/" . $row['image'];
        ?>

            <div class="shop-item women-style">

                <div class="img-box">
                    <img src="<?php echo $image; ?>" alt="Clothing item">
                    <?php if ($isPlaceholder): ?>
                        <span class="no-image">No Image</span>
                    <?php endif; ?>
                </div>

                <div class="shop-info">
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <strong>R <?php echo htmlspecialchars($row['price']); ?></strong>
                    <button>Add to Cart</button>
                </div>

            </div>

        <?php
                endif;
            endwhile;
        endif;
        ?>

    </div>

    <!-- MEN -->
    <h2 class="shop-title"><a href="man.php">Men's Collection</a></h2>
    <div class="shop-grid">

        <?php
        if ($result && $result->num_rows > 0):
            $result->data_seek(0);
            while($row = $result->fetch_assoc()):
                if ($row['category'] == 'Men'):

                    $isPlaceholder = empty($row['image']);
                    $image = $isPlaceholder ? "image/placeholder.jpg" : "image/" . $row['image'];
        ?>

            <div class="shop-item men-style">

                <div class="img-box">
                    <img src="<?php echo $image; ?>" alt="Clothing item">
                    <?php if ($isPlaceholder): ?>
                        <span class="no-image">No Image</span>
                    <?php endif; ?>
                </div>

                <div class="shop-info">
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <strong>R <?php echo htmlspecialchars($row['price']); ?></strong>
                    <button>Add to Cart</button>
                </div>

            </div>

        <?php
                endif;
            endwhile;
        endif;
        ?>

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