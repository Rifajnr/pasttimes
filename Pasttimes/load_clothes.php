<?php
include("DBconn.php");

// Create sample clothes data
$clothes_data = [
    ['title' => 'Vintage Denim Jacket', 'description' => 'Classic blue denim jacket', 'price' => 450, 'category' => 'Men', 'status' => 'available'],
    ['title' => 'White T-Shirt', 'description' => 'Premium quality white cotton', 'price' => 150, 'category' => 'Men', 'status' => 'available'],
    ['title' => 'Black Jeans', 'description' => 'Slim fit black jeans', 'price' => 350, 'category' => 'Men', 'status' => 'available'],
    ['title' => 'Summer Dress', 'description' => 'Floral summer dress', 'price' => 280, 'category' => 'Women', 'status' => 'available'],
    ['title' => 'Pink Hoodie', 'description' => 'Cozy pink hoodie', 'price' => 420, 'category' => 'Women', 'status' => 'available'],
    ['title' => 'Yellow Sundress', 'description' => 'Light yellow sundress', 'price' => 300, 'category' => 'Women', 'status' => 'available'],
    ['title' => 'Sports Sneakers', 'description' => 'Comfortable running shoes', 'price' => 550, 'category' => 'Men', 'status' => 'available'],
    ['title' => 'Leather Belt', 'description' => 'Brown leather belt', 'price' => 200, 'category' => 'Men', 'status' => 'available'],
];

$success_count = 0;
$error_count = 0;

foreach ($clothes_data as $item) {
    $title_e = $conn->real_escape_string($item['title']);
    $desc_e = $conn->real_escape_string($item['description']);
    $price_e = $conn->real_escape_string($item['price']);
    $category_e = $conn->real_escape_string($item['category']);
    $status_e = $conn->real_escape_string($item['status']);
    
    $sql = "INSERT INTO clothes (title, description, price, category, status) 
            VALUES ('$title_e', '$desc_e', '$price_e', '$category_e', '$status_e')";
    
    if ($conn->query($sql)) {
        $success_count++;
    } else {
        $error_count++;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Load Sample Clothes Data | Pasttime</title>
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
        </div>
    </nav>
</header>

<div class="form-card" style="max-width:600px;">
    <h2>✅ Sample Clothes Data Loaded</h2>
    
    <div class="message success" style="margin:20px 0;">
        <p><strong><?php echo $success_count; ?> items added successfully!</strong></p>
        <?php if ($error_count > 0): ?>
            <p style="color:#d9534f; margin-top:10px;"><?php echo $error_count; ?> items failed to add.</p>
        <?php endif; ?>
    </div>

    <div style="background:#f5f5f5; padding:15px; border-radius:5px; margin:20px 0;">
        <h3>What was added:</h3>
        <ul>
            <li>3 Men's clothing items</li>
            <li>3 Women's clothing items</li>
            <li>Sample prices from 150 to 550 Rands</li>
        </ul>
    </div>

    <div style="text-align:center; margin-top:20px;">
        <p>Now you can:</p>
        <a href="shop.php" style="display:inline-block; margin:10px; padding:10px 20px; background:#007bff; color:white; text-decoration:none; border-radius:5px;">👉 Go to Shop</a>
        <a href="man.php" style="display:inline-block; margin:10px; padding:10px 20px; background:#007bff; color:white; text-decoration:none; border-radius:5px;">👉 View Men's Items</a>
        <a href="women.php" style="display:inline-block; margin:10px; padding:10px 20px; background:#007bff; color:white; text-decoration:none; border-radius:5px;">👉 View Women's Items</a>
    </div>

    <p style="text-align:center; margin-top:30px; color:#999; font-size:12px;">
        ⚠️ After loading, delete this file (load_clothes.php) from your server.
    </p>
</div>

</body>
</html>
