<?php
// get_gallery.php - Debug Version
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start output buffering to catch any errors
ob_start();

try {
    // Force JSON header
    header('Content-Type: application/json; charset=utf-8');
    
    // Check if db.php exists
    if (!file_exists('db.php')) {
        throw new Exception('db.php file not found in gallery folder');
    }
    
    // Include database
    require_once 'db.php';
    
    // Check connection variable exists
    if (!isset($conn)) {
        throw new Exception('Database connection variable $conn not defined');
    }
    
    // Check connection status
    if ($conn->connect_error) {
        throw new Exception('Database connection error: ' . $conn->connect_error);
    }
    
    // Test connection with a simple query
    $test = $conn->query("SELECT 1");
    if (!$test) {
        throw new Exception('Database query test failed: ' . $conn->error);
    }
    
    // Check if table exists
    $tableCheck = $conn->query("SHOW TABLES LIKE 'gallery'");
    if (!$tableCheck || $tableCheck->num_rows === 0) {
        // Table doesn't exist, return empty array
        ob_end_clean();
        echo json_encode([]);
        exit;
    }
    
    // Query gallery data
    $sql = "SELECT id, image_name, image_path FROM gallery ORDER BY id DESC";
    $result = $conn->query($sql);
    
    if ($result === false) {
        throw new Exception('Gallery query failed: ' . $conn->error);
    }
    
    // Build response array
    $response = [];
    while ($row = $result->fetch_assoc()) {
        $response[] = [
            'id' => (int)$row['id'],
            'image_name' => $row['image_name'],
            'image_path' => $row['image_path']
        ];
    }
    
    // Close connection
    $conn->close();
    
    // Clear any output and send JSON
    ob_end_clean();
    echo json_encode($response);
    
} catch (Exception $e) {
    // Clear buffer
    ob_end_clean();
    
    // Return error as JSON for debugging
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}

exit;
?>