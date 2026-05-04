<?php
session_start();
include('DBconn.php');

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $login_type = $_POST['login_type']; // user or admin

    $username_e = $conn->real_escape_string($username);
    $sql = "SELECT * FROM users WHERE username='$username_e'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (!password_verify($password, $user['password'])) {
            $message = 'Wrong password';
            $message_type = 'error';

        } elseif ($user['is_verified'] == 0 && $user['is_admin'] != 1) {
            $message = 'Your account has not been verified by an admin yet.';
            $message_type = 'error';

        } elseif ($login_type === 'admin' && $user['is_admin'] != 1) {
            $message = 'This is not an admin account.';
            $message_type = 'error';

        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = $user['is_admin'];

            if ($login_type === 'admin' && $user['is_admin'] == 1) {
                header('Location: admin.php');
            } else {
                header('Location: index.php');
            }
            exit();
        }

    } else {
        $message = 'User not found';
        $message_type = 'error';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login | Pasttime</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group select,
        .form-group input {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        .form-card {
            width: 420px;
            margin: 120px auto;
            padding: 30px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            text-align: center;
        }

        .form-card button {
            width: 100%;
            padding: 12px;
            background: #111;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        .form-card button:hover {
            background: #333;
        }

        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .message.error {
            background: #fdecea;
            color: #c62828;
        }

        .message.success {
            background: #e6f4ea;
            color: #2e7d32;
        }
    </style>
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

<div class="form-card">

    <h2>Login</h2>

    <?php if ($message): ?>
        <div class="message <?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <label>Login Type</label>
            <select name="login_type" required>
                <option value="user">User Login</option>
                <option value="admin">Admin Login</option>
            </select>
        </div>

        <button type="submit">Login</button>

    </form>

    <p style="margin-top:15px;">
        Don't have an account? <a href="register.php">Register</a>
    </p>

</div>

</body>
</html>