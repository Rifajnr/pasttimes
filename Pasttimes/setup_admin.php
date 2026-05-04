<?php
include("DBconn.php");

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if (empty($username) || empty($password) || empty($name) || empty($email)) {
        $message = "All fields are required";
        $message_type = "error";
    } else {
        // Check if user already exists
        $username_e = $conn->real_escape_string($username);
        $check = "SELECT id FROM users WHERE username='$username_e'";
        $result = $conn->query($check);

        if ($result && $result->num_rows > 0) {
            $message = "Username already exists";
            $message_type = "error";
        } else {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $name_e = $conn->real_escape_string($name);
            $email_e = $conn->real_escape_string($email);

            // Create admin user
            $sql = "INSERT INTO users (name, email, username, password, is_verified, is_admin)
                    VALUES ('$name_e', '$email_e', '$username_e', '$hashedPassword', 1, 1)";

            if ($conn->query($sql)) {
                $message = "✅ Admin account created successfully! Username: " . htmlspecialchars($username) . " | Password: " . htmlspecialchars($password);
                $message_type = "success";
            } else {
                $message = "Error: " . $conn->error;
                $message_type = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Create Admin Account | Pasttime</title>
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

<div class="form-card" style="max-width:500px;">
    <h2>🔐 Create Admin Account</h2>

    <?php if (isset($message)): ?>
        <div class="message <?php echo $message_type === 'success' ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="username" placeholder="Admin Username" required>
        <input type="password" name="password" placeholder="Admin Password" required>
        <button type="submit">Create Admin Account</button>
    </form>

    <p style="text-align:center; margin-top:20px; color:#666; font-size:12px;">
        
    </p>
</div>

<footer class="footer">
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Pasttime. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
