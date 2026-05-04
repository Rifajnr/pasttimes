<?php
// loadClothingStore.php - Create all tables in ClothingStore database from myClothingStore.sql

include("DBconn.php");

echo "<html><head><title>ClothingStore Database Setup</title>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    h2 { color: #333; }
    .success { color: green; background-color: #e8f5e9; padding: 10px; margin: 10px 0; border-radius: 4px; }
    .error { color: red; background-color: #ffebee; padding: 10px; margin: 10px 0; border-radius: 4px; }
    .info { color: #1976d2; background-color: #e3f2fd; padding: 10px; margin: 10px 0; border-radius: 4px; }
    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
    th { background-color: #f5f5f5; }
    hr { margin: 30px 0; }
</style></head><body>";

echo "<h2>🔧 ClothingStore Database Setup</h2>";
echo "<p>This script will recreate all tables in the ClothingStore database from the DDL statements.</p>";

// Read myClothingStore.sql file
$sqlFile = "myClothingStore.sql";

if (!file_exists($sqlFile)) {
    echo "<div class='error'>✗ Error: $sqlFile file not found. Cannot proceed.</div>";
    echo "</body></html>";
    exit();
}

$sqlContent = file_get_contents($sqlFile);

if (!$sqlContent) {
    echo "<div class='error'>✗ Error: Could not read $sqlFile file.</div>";
    echo "</body></html>";
    exit();
}

// Split SQL statements by semicolon (handle comments)
$statements = array_filter(array_map('trim', preg_split('/;/', $sqlContent)), function($stmt) {
    $trimmed = trim($stmt);
    return !empty($trimmed) && strpos($trimmed, '--') !== 0;
});

echo "<div class='info'>📋 Found " . count($statements) . " SQL statements to execute.</div>";

$successCount = 0;
$errorCount = 0;
$tablesCreated = [];

foreach ($statements as $index => $statement) {
    // Skip comments
    $lines = explode("\n", $statement);
    $cleanStatement = "";
    foreach ($lines as $line) {
        if (strpos(trim($line), '--') !== 0) {
            $cleanStatement .= $line . "\n";
        }
    }
    $cleanStatement = trim($cleanStatement);
    
    if (empty($cleanStatement)) continue;

    if ($conn->query($cleanStatement)) {
        $successCount++;
        
        // Extract table name if CREATE TABLE statement
        if (stripos($cleanStatement, 'CREATE TABLE') !== false) {
            preg_match('/CREATE TABLE.*?`?(\w+)`?/i', $cleanStatement, $matches);
            if (isset($matches[1])) {
                $tablesCreated[] = $matches[1];
                echo "<div class='success'>✓ Table created/verified: <strong>" . htmlspecialchars($matches[1]) . "</strong></div>";
            }
        } elseif (stripos($cleanStatement, 'DROP TABLE') !== false) {
            echo "<div class='success'>✓ Tables dropped successfully.</div>";
        } elseif (stripos($cleanStatement, 'INSERT INTO') !== false) {
            echo "<div class='success'>✓ Data inserted successfully.</div>";
        }
    } else {
        $errorCount++;
        echo "<div class='error'>✗ Error executing statement " . ($index + 1) . ": " . htmlspecialchars($conn->error) . "</div>";
        echo "<div class='error'>Statement: <code>" . htmlspecialchars(substr($cleanStatement, 0, 100)) . "...</code></div>";
    }
}

echo "<hr>";
echo "<h3>📊 Setup Summary</h3>";
echo "<div class='info'>";
echo "<strong>Successful Operations:</strong> " . $successCount . "<br>";
echo "<strong>Failed Operations:</strong> " . $errorCount . "<br>";
echo "<strong>Tables Created:</strong> " . count(array_unique($tablesCreated)) . "<br>";
echo "</div>";

// Display all tables in database
echo "<h3>📋 All Tables in ClothingStore Database</h3>";
$result = $conn->query("SHOW TABLES");

if ($result && $result->num_rows > 0) {
    echo "<table>";
    echo "<tr><th>Table Name</th><th>Row Count</th></tr>";
    
    while ($row = $result->fetch_row()) {
        $tableName = $row[0];
        $countResult = $conn->query("SELECT COUNT(*) as count FROM $tableName");
        $countRow = $countResult->fetch_assoc();
        $rowCount = $countRow['count'];
        
        echo "<tr>";
        echo "<td><strong>" . htmlspecialchars($tableName) . "</strong></td>";
        echo "<td>" . $rowCount . " rows</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<div class='error'>✗ No tables found in database.</div>";
}

// Display users sample
echo "<hr>";
echo "<h3>👥 Sample Users Loaded</h3>";
$userResult = $conn->query("SELECT id, name, email, username, is_verified, is_admin FROM tblUser LIMIT 5");

if ($userResult && $userResult->num_rows > 0) {
    echo "<table>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Username</th><th>Verified</th><th>Admin</th></tr>";
    
    while ($row = $userResult->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td>" . ($row['is_verified'] ? '✓ Yes' : '✗ No') . "</td>";
        echo "<td>" . ($row['is_admin'] ? '✓ Yes' : '✗ No') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Display clothing sample
echo "<hr>";
echo "<h3>👕 Sample Clothing Items Loaded</h3>";
$clothingResult = $conn->query("SELECT clothing_id, name, category, price, quantity FROM tblClothes LIMIT 5");

if ($clothingResult && $clothingResult->num_rows > 0) {
    echo "<table>";
    echo "<tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Quantity</th></tr>";
    
    while ($row = $clothingResult->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['clothing_id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['category']) . "</td>";
        echo "<td>$" . number_format($row['price'], 2) . "</td>";
        echo "<td>" . $row['quantity'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<hr>";
if ($errorCount === 0) {
    echo "<div class='success'><strong>✓ Setup completed successfully!</strong> The ClothingStore database is ready to use.</div>";
} else {
    echo "<div class='error'><strong>⚠ Setup completed with errors.</strong> Please review the errors above.</div>";
}

echo "<p><a href='index.php'>← Back to Home</a></p>";
echo "</body></html>";

$conn->close();
?>
