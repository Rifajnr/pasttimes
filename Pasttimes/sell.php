<?php
session_start();
include("DBconn.php");

// MUST BE LOGGED IN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$createClothesTable = "CREATE TABLE IF NOT EXISTS clothes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100) DEFAULT 'Uncategorized',
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    seller_id INT,
    status VARCHAR(50) DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($createClothesTable);

$message = "";
$message_type = "";
$title = "";
$description = "";
$category = "";
$price = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? 'Uncategorized');
    $price = trim($_POST['price'] ?? '');
    $seller_id = $_SESSION['user_id'];

    if ($title === '' || $description === '' || $category === '' || $price === '' || empty($_FILES['image']['name'])) {
        $message = "Please complete every field and choose an image.";
        $message_type = "error";
    } elseif (!is_numeric($price) || $price <= 0) {
        $message = "Please enter a valid price.";
        $message_type = "error";
    } else {
        $title_e = $conn->real_escape_string($title);
        $description_e = $conn->real_escape_string($description);
        $category_e = $conn->real_escape_string($category);
        $price_e = $conn->real_escape_string($price);
        $image = basename($_FILES['image']['name']);
        $target = "image/" . $image;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $sql = "INSERT INTO clothes (title, description, category, price, image, seller_id, status)
                    VALUES ('$title_e', '$description_e', '$category_e', '$price_e', '$image', '$seller_id', 'available')";

            if ($conn->query($sql)) {
                $message = "Your item is now listed and visible in the shop.";
                $message_type = "success";
                $title = $description = $category = $price = "";
            } else {
                $message = "Server error: " . htmlspecialchars($conn->error);
                $message_type = "error";
            }
        } else {
            $message = "Image upload failed. Please try again.";
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Sell | Pasttime</title>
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
                <a href="login.php" class="login">Login</a>
                <a href="register.php" class="register">Register</a>
            <?php else: ?>
                <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php" class="logout">Logout</a>
            <?php endif; ?>
        </div>
    </nav>
</header>

<section class="page-banner">
    <div class="banner-content">
        <h1>Sell on Pasttime</h1>
        <p>Use our easy seller form to upload your item and reach shoppers across the site.</p>
    </div>
</section>

<div class="sell-page-content">
    <div class="seller-intro">
        <div class="seller-feature">
            <h3>Fast listing</h3>
            <p>Create a polished product listing in minutes with a title, description, price, and image.</p>
        </div>
        <div class="seller-feature">
            <h3>Smart visibility</h3>
            <p>Your item appears in the shop quickly after upload, making it easy for buyers to find what you’re selling.</p>
        </div>
        <div class="seller-feature">
            <h3>Clear presentation</h3>
            <p>Use a sharp image and honest title so shoppers can trust your listing and feel confident to buy.</p>
        </div>
    </div>

    <div class="form-card sell-form">
        <h2>Upload Your Item</h2>

        <?php if ($message): ?>
            <div class="message <?php echo $message_type === 'success' ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" novalidate>
            <input type="text" name="title" placeholder="Item Title" required value="<?php echo htmlspecialchars($title); ?>">
            <textarea name="description" placeholder="Description" required><?php echo htmlspecialchars($description); ?></textarea>
            <select name="category" required>
                <option value="">Choose category</option>
                <option value="Men" <?php echo $category === 'Men' ? 'selected' : ''; ?>>Men</option>
                <option value="Women" <?php echo $category === 'Women' ? 'selected' : ''; ?>>Women</option>
                <option value="Unisex" <?php echo $category === 'Unisex' ? 'selected' : ''; ?>>Unisex</option>
            </select>
            <input type="number" step="0.01" name="price" placeholder="Price" required value="<?php echo htmlspecialchars($price); ?>">
            <input type="file" name="image" required>
            <button type="submit">Upload Item</button>
        </form>

        <p class="back-link"><a href="index.php">Back to Home</a></p>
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