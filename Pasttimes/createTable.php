<?php
// createTable.php - Recreate and reload tblUser from userData.txt

include("db.php");

echo "<h2>User Table Recreation</h2>";

// Check if tblUser exists and delete it
if ($conn->query("SHOW TABLES LIKE 'tblUser'")) {
    if ($conn->query("DROP TABLE IF EXISTS tblUser")) {
        echo "<p style='color: green;'>✓ Existing tblUser table dropped.</p>";
    } else {
        echo "<p style='color: red;'>✗ Error dropping table: " . $conn->error . "</p>";
        exit();
    }
}

// Create tblUser table
$createTableSQL = "
    CREATE TABLE IF NOT EXISTS tblUser (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) UNIQUE NOT NULL,
        username VARCHAR(255) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        is_verified TINYINT DEFAULT 0,
        is_admin TINYINT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
";

if ($conn->query($createTableSQL)) {
    echo "<p style='color: green;'>✓ tblUser table created successfully.</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating table: " . $conn->error . "</p>";
    exit();
}

// Load data from userData.txt
$filePath = "userData.txt";

if (!file_exists($filePath)) {
    echo "<p style='color: red;'>✗ userData.txt file not found.</p>";
    exit();
}

$handle = fopen($filePath, "r");
$loadedCount = 0;
$errorCount = 0;

if ($handle) {
    while (($line = fgets($handle)) !== false) {
        $line = trim($line);
        if (empty($line)) continue;

        // Parse CSV line: name|email|password|username|is_verified|is_admin
        $data = explode("|", $line);
        
        if (count($data) < 6) {
            echo "<p style='color: orange;'>⚠ Skipping malformed line: $line</p>";
            $errorCount++;
            continue;
        }

        $name = $conn->real_escape_string($data[0]);
        $email = $conn->real_escape_string($data[1]);
        $password = $conn->real_escape_string($data[2]);
        $username = $conn->real_escape_string($data[3]);
        $is_verified = intval($data[4]);
        $is_admin = intval($data[5]);

        $insertSQL = "INSERT INTO tblUser (name, email, password, username, is_verified, is_admin)
                      VALUES ('$name', '$email', '$password', '$username', $is_verified, $is_admin)";

        if ($conn->query($insertSQL)) {
            $loadedCount++;
        } else {
            echo "<p style='color: red;'>✗ Error inserting user '$name': " . $conn->error . "</p>";
            $errorCount++;
        }
    }
    fclose($handle);
} else {
    echo "<p style='color: red;'>✗ Could not open userData.txt file.</p>";
    exit();
}

echo "<p style='color: green;'>✓ Data loading complete: <strong>$loadedCount users loaded</strong></p>";
if ($errorCount > 0) {
    echo "<p style='color: orange;'>⚠ Errors encountered: $errorCount</p>";
}

// Display loaded data
echo "<hr><h3>Loaded Users:</h3>";
$result = $conn->query("SELECT id, name, email, username, is_verified, is_admin FROM tblUser");

if ($result && $result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Username</th><th>Verified</th><th>Admin</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td>" . ($row['is_verified'] ? 'Yes' : 'No') . "</td>";
        echo "<td>" . ($row['is_admin'] ? 'Yes' : 'No') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No users found in table.</p>";
}

$conn->close();
?>
