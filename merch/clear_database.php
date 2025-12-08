<?php
// clear_database.php - CLEAR ALL MERCHANDISE DATA
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Clear Merchandise Database</h2>";

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "dua_serupa";

// Connect to database
$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

echo "✅ Connected to database: $database<br>";

// Count current data
$result = $conn->query("SELECT COUNT(*) as count FROM merchandise");
$row = $result->fetch_assoc();
$productCount = $row['count'];

echo "Current products: $productCount<br>";

if ($productCount == 0) {
    echo "<h3 style='color:green;'>✅ Database is already empty!</h3>";
    echo "<p><a href='admin_merch.php'>Go to Admin Panel</a></p>";
    $conn->close();
    exit;
}

// Ask for confirmation
if (!isset($_GET['confirm'])) {
    echo "<h3 style='color:red;'>⚠️ WARNING!</h3>";
    echo "<p>This will delete ALL merchandise data ($productCount products).</p>";
    echo "<p>This action cannot be undone!</p>";
    echo "<p><a href='?confirm=1' style='background:#dc3545;color:white;padding:10px 20px;border-radius:5px;text-decoration:none;display:inline-block;margin-right:10px;'>❌ DELETE ALL DATA</a>";
    echo "<a href='admin_merch.php' style='background:#6c757d;color:white;padding:10px 20px;border-radius:5px;text-decoration:none;display:inline-block;'>← Cancel</a></p>";
    $conn->close();
    exit;
}

// Clear data
echo "<h3>Clearing data...</h3>";

// Delete from merchandise_sizes first
$conn->query("DELETE FROM merchandise_sizes");
echo "✅ Cleared merchandise_sizes table<br>";

// Delete from merchandise
$conn->query("DELETE FROM merchandise");
echo "✅ Cleared merchandise table<br>";

// Reset auto-increment
$conn->query("ALTER TABLE merchandise AUTO_INCREMENT = 1");
$conn->query("ALTER TABLE merchandise_sizes AUTO_INCREMENT = 1");
echo "✅ Reset auto-increment counters<br>";

// Verify
$result = $conn->query("SELECT COUNT(*) as count FROM merchandise");
$row = $result->fetch_assoc();
$newCount = $row['count'];

echo "<hr>";
echo "<h3 style='color:green;'>✅ Database cleared successfully!</h3>";
echo "<p>Products before: $productCount</p>";
echo "<p>Products after: $newCount</p>";

$conn->close();

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ol>
        <li><a href='api_merch.php?action=list' target='_blank'>Verify API returns empty array []</a></li>
        <li><a href='admin_merch.php'>Open Admin Panel</a></li>
        <li>Add your own products</li>
      </ol>";
?>