<?php
session_start();
include("DBconn.php");

// ONLY ADMIN CAN ACCESS
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: login.php");
    exit();
}

// VERIFY USER
if (isset($_GET['verify'])) {
    $id = $_GET['verify'];
    $conn->query("UPDATE users SET is_verified = 1 WHERE id = $id");
}

// DELETE USER
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id = $id");
}

// GET ALL USERS
$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard | Pasttime</title>
<link rel="stylesheet" href="style.css">

<style>
/* ---------------- ADMIN DASHBOARD STYLE ---------------- */

body {
    background: linear-gradient(135deg, #eef2f3, #dfe9f3);
}

/* top container */
.admin-wrapper {
    max-width: 1100px;
    margin: 120px auto;
    padding: 20px;
}

/* header card */
.admin-header {
    background: white;
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.admin-header h2 {
    margin: 0;
    font-size: 26px;
}

/* table container */
.table-card {
    background: white;
    padding: 20px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    overflow-x: auto;
}

/* table */
.admin-table {
    width: 100%;
    border-collapse: collapse;
}

.admin-table th,
.admin-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.admin-table th {
    background: #111;
    color: white;
}

/* buttons */
.action-btn {
    padding: 6px 12px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    margin-right: 5px;
    display: inline-block;
}

.verify {
    background: #2e7d32;
    color: white;
}

.delete {
    background: #c62828;
    color: white;
}

.verify:hover,
.delete:hover {
    opacity: 0.8;
}

/* status */
.status-yes {
    color: #2e7d32;
    font-weight: bold;
}

.status-no {
    color: #c62828;
    font-weight: bold;
}

/* footer links */
.admin-footer {
    text-align: center;
    margin-top: 20px;
}

.admin-footer a {
    color: #111;
    font-weight: bold;
    text-decoration: none;
}

.admin-footer a:hover {
    text-decoration: underline;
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
            <input type="text" placeholder="Search users..." class="search">
            <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
</header>

<div class="admin-wrapper">

    <div class="admin-header">
        <h2>Admin Dashboard</h2>
        <p>Manage users, verify accounts, and maintain platform safety.</p>
    </div>

    <div class="table-card">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Verified</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>

                    <td>
                        <?php if ($row['is_verified']): ?>
                            <span class="status-yes">Yes</span>
                        <?php else: ?>
                            <span class="status-no">No</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php if (!$row['is_verified']): ?>
                            <a class="action-btn verify" href="?verify=<?php echo $row['id']; ?>">Verify</a>
                        <?php endif; ?>

                        <a class="action-btn delete" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete user?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>

        </table>

    </div>

    <div class="admin-footer">
        <a href="index.php">Return to site</a> • 
        <a href="logout.php">Logout</a>
    </div>

</div>

</body>
</html>