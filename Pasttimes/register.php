<?php
session_start();
include("DBconn.php");

$message = '';
$message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if (strlen($password) < 8) {
        $message = 'Password must be at least 8 characters';
        $message_type = 'error';
    } elseif ($password !== $confirm) {
        $message = 'Passwords do not match';
        $message_type = 'error';
    } else {
        $name_e = $conn->real_escape_string($name);
        $email_e = $conn->real_escape_string($email);
        $username_e = $conn->real_escape_string($username);

        $check = "SELECT id FROM users WHERE username='$username_e' OR email='$email_e'";
        $result = $conn->query($check);

        if ($result && $result->num_rows > 0) {
            $message = 'User with that username or email already exists';
            $message_type = 'error';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (name, email, username, password, is_verified, is_admin)
                    VALUES ('$name_e', '$email_e', '$username_e', '$hashedPassword', 0, 0)";

            if ($conn->query($sql) === TRUE) {
                $message = 'Registered successfully! Please wait for admin verification.';
                $message_type = 'success';
            } else {
                $message = 'Error: ' . $conn->error;
                $message_type = 'error';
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
    <title>Register | Pasttime</title>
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

<div class="form-card">
    <h2>Create an account</h2>

    <?php if ($message): ?>
        <div class="message <?php echo $message_type === 'success' ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your full name" required value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Choose a username" required value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Create a password (min 8 characters)" required>
        </div>
        
        <div class="form-group">
            <label for="confirm">Confirm Password</label>
            <input type="password" id="confirm" name="confirm" placeholder="Confirm your password" required>
        </div>
        
        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>