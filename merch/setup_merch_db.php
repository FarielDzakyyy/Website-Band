<?php
// setup_merch_db.php - CREATE EMPTY DATABASE
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Setup Merchandise Database (Empty)</h2>";

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "dua_serupa";

echo "Config:<br>";
echo "- Host: $host<br>";
echo "- Username: $username<br>";
echo "- Database: $database<br><br>";

// Connect to MySQL server
$conn = new mysqli($host, $username, $password);

if ($conn->connect_error) {
    die("❌ MySQL Connection failed: " . $conn->connect_error);
}

echo "✅ Connected to MySQL server<br>";

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "✅ Database '$database' created or already exists<br>";
} else {
    die("❌ Error creating database: " . $conn->error);
}

// Select database
$conn->select_db($database);

echo "✅ Selected database: $database<br><br>";

// ============================================
// CREATE TABLES
// ============================================

echo "<h3>Creating tables...</h3>";

// Table 1: merchandise
$sql1 = "CREATE TABLE IF NOT EXISTS merchandise (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(50) DEFAULT 'other',
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    description TEXT,
    image VARCHAR(500),
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql1) === TRUE) {
    echo "✅ Table 'merchandise' created/checked<br>";
} else {
    echo "❌ Error creating merchandise table: " . $conn->error . "<br>";
}

// Table 2: merchandise_sizes (for kaos products)
$sql2 = "CREATE TABLE IF NOT EXISTS merchandise_sizes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    merch_id INT NOT NULL,
    size VARCHAR(10) NOT NULL,
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_merch_id (merch_id),
    UNIQUE KEY unique_merch_size (merch_id, size)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

// Try without foreign key first
if ($conn->query($sql2) === TRUE) {
    echo "✅ Table 'merchandise_sizes' created/checked<br>";
} else {
    echo "⚠️ Trying alternative table structure...<br>";
    
    // Simpler version without foreign key
    $sql2_alt = "CREATE TABLE IF NOT EXISTS merchandise_sizes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        merch_id INT NOT NULL,
        size VARCHAR(10) NOT NULL,
        stock INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($conn->query($sql2_alt) === TRUE) {
        echo "✅ Table 'merchandise_sizes' created (simple version)<br>";
    } else {
        echo "❌ Error: " . $conn->error . "<br>";
    }
}

// ============================================
// VERIFY TABLES
// ============================================

echo "<h3>Verifying tables...</h3>";

$tables = ['merchandise', 'merchandise_sizes'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result && $result->num_rows > 0) {
        echo "✅ Table '$table' exists<br>";
        
        // Show structure
        $structure = $conn->query("DESCRIBE $table");
        echo "<small><table border='1' cellpadding='3' style='margin-left:20px;font-size:12px;'>
                <tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
        while ($row = $structure->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['Field']}</td>
                    <td>{$row['Type']}</td>
                    <td>{$row['Null']}</td>
                    <td>{$row['Key']}</td>
                  </tr>";
        }
        echo "</table></small>";
    } else {
        echo "❌ Table '$table' NOT FOUND<br>";
    }
}

// Check if tables are empty
echo "<h3>Checking data...</h3>";

$result = $conn->query("SELECT COUNT(*) as count FROM merchandise");
$row = $result->fetch_assoc();
echo "Products in merchandise table: " . $row['count'] . " (should be 0)<br>";

if ($row['count'] > 0) {
    echo "⚠️ Table is not empty. <a href='javascript:void(0)' onclick='clearData()'>Clear all data?</a><br>";
    echo "<script>
        function clearData() {
            if (confirm('Clear all merchandise data?')) {
                window.location.href = '?clear=1';
            }
        }
    </script>";
    
    if (isset($_GET['clear']) && $_GET['clear'] == 1) {
        $conn->query("DELETE FROM merchandise_sizes");
        $conn->query("DELETE FROM merchandise");
        echo "<script>alert('Data cleared!'); window.location.href = 'setup_merch_db.php';</script>";
    }
}

$conn->close();

echo "<hr>";
echo "<h3 style='color:green;'>✅ Database setup completed!</h3>";
echo "<p>Database tables have been created successfully (empty).</p>";

echo "<h3>Next Steps:</h3>";
echo "<ol>
        <li><a href='api_merch.php?action=list' target='_blank'>Test API Connection</a></li>
        <li><a href='admin_merch.php' target='_blank'>Open Admin Panel</a></li>
        <li>Add your first product using the admin panel</li>
      </ol>";

echo "<h3>API Endpoints:</h3>";
echo "<ul>
        <li><code>api_merch.php?action=list</code> - Get all products</li>
        <li><code>api_merch.php</code> (POST) - Create/Update product</li>
        <li><code>api_merch.php?action=delete&id=1</code> (DELETE) - Delete product</li>
      </ul>";
?>