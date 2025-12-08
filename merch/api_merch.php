<?php
// api_merch.php - EMPTY DATABASE VERSION
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json; charset=utf-8');

// Database configuration
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// GET PRODUCTS LIST
if ($method === 'GET' && $action === 'list') {
    try {
        // Connect to database
        $conn = new mysqli($host, $username, $password, $database);
        
        if ($conn->connect_error) {
            // Return empty array if database doesn't exist
            echo json_encode([]);
            exit;
        }
        
        // Check if table exists
        $tableCheck = $conn->query("SHOW TABLES LIKE 'merchandise'");
        
        if (!$tableCheck || $tableCheck->num_rows === 0) {
            // Table doesn't exist, return empty array
            echo json_encode([]);
            $conn->close();
            exit;
        }
        
        // Get products from database
        $result = $conn->query("SELECT * FROM merchandise ORDER BY id DESC");
        
        if (!$result) {
            // Return empty array on query error
            echo json_encode([]);
            $conn->close();
            exit;
        }
        
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $product = [
                'id' => (int)$row['id'],
                'name' => $row['name'] ?? '',
                'category' => $row['category'] ?? 'other',
                'price' => (float)$row['price'],
                'description' => $row['description'] ?? '',
                'image' => $row['image'] ?? '',
                'stock' => (int)($row['stock'] ?? 0),
                'created_at' => $row['created_at'] ?? '',
                'updated_at' => $row['updated_at'] ?? ''
            ];
            
            // Get sizes for kaos products
            if ($product['category'] === 'kaos') {
                $sizeResult = $conn->query("SELECT size, stock FROM merchandise_sizes WHERE merch_id = {$product['id']} ORDER BY size");
                $product['sizes'] = [];
                if ($sizeResult) {
                    while ($sizeRow = $sizeResult->fetch_assoc()) {
                        $product['sizes'][] = [
                            'size' => $sizeRow['size'],
                            'stock' => (int)$sizeRow['stock']
                        ];
                    }
                }
            }
            
            $products[] = $product;
        }
        
        echo json_encode($products);
        $conn->close();
        
    } catch (Exception $e) {
        // Return empty array on any error
        echo json_encode([]);
    }
    exit;
}

// GET SINGLE PRODUCT
if ($method === 'GET' && $action === 'get' && isset($_GET['id'])) {
    try {
        $conn = new mysqli($host, $username, $password, $database);
        
        if ($conn->connect_error) {
            echo json_encode(['success' => false, 'message' => 'Database not found']);
            exit;
        }
        
        $id = (int)$_GET['id'];
        $stmt = $conn->prepare("SELECT * FROM merchandise WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $row = $result->fetch_assoc()) {
            $product = [
                'id' => (int)$row['id'],
                'name' => $row['name'],
                'category' => $row['category'],
                'price' => (float)$row['price'],
                'description' => $row['description'],
                'image' => $row['image'],
                'stock' => (int)$row['stock']
            ];
            
            if ($product['category'] === 'kaos') {
                $sizeStmt = $conn->prepare("SELECT size, stock FROM merchandise_sizes WHERE merch_id = ?");
                $sizeStmt->bind_param("i", $id);
                $sizeStmt->execute();
                $sizeResult = $sizeStmt->get_result();
                
                $product['sizes'] = [];
                if ($sizeResult) {
                    while ($sizeRow = $sizeResult->fetch_assoc()) {
                        $product['sizes'][] = [
                            'size' => $sizeRow['size'],
                            'stock' => (int)$sizeRow['stock']
                        ];
                    }
                }
                $sizeStmt->close();
            }
            
            echo json_encode(['success' => true, 'data' => $product]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
        }
        
        $stmt->close();
        $conn->close();
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// CREATE/UPDATE PRODUCT (POST)
if ($method === 'POST') {
    try {
        $conn = new mysqli($host, $username, $password, $database);
        
        if ($conn->connect_error) {
            echo json_encode(['success' => false, 'message' => 'Database connection failed']);
            exit;
        }
        
        // Get form data
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $name = trim($conn->real_escape_string($_POST['name'] ?? ''));
        $category = $conn->real_escape_string($_POST['category'] ?? 'other');
        $price = (float)($_POST['price'] ?? 0);
        $description = $conn->real_escape_string($_POST['description'] ?? '');
        
        // Handle image upload
        $image = '';
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (!in_array($file_extension, $allowed_extensions)) {
                throw new Exception('Format file tidak didukung');
            }
            
            $new_filename = 'merch_' . time() . '_' . uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_path)) {
                $image = $upload_path;
            } else {
                throw new Exception('Gagal upload gambar');
            }
        } elseif ($id > 0) {
            // Keep existing image for update
            $result = $conn->query("SELECT image FROM merchandise WHERE id = $id");
            if ($result && $row = $result->fetch_assoc()) {
                $image = $row['image'];
            }
        } else {
            throw new Exception('Gambar produk diperlukan');
        }
        
        // Basic validation
        if (empty($name)) {
            throw new Exception('Product name is required');
        }
        if ($price <= 0) {
            throw new Exception('Price must be greater than 0');
        }
        
        if ($id > 0) {
            // UPDATE PRODUCT
            $stmt = $conn->prepare("UPDATE merchandise SET name = ?, category = ?, price = ?, description = ?, image = ? WHERE id = ?");
            $stmt->bind_param("ssdssi", $name, $category, $price, $description, $image, $id);
            
            if ($stmt->execute()) {
                // Handle sizes for kaos
                if ($category === 'kaos' && isset($_POST['sizes'])) {
                    $sizes = json_decode($_POST['sizes'], true);
                    
                    $conn->query("DELETE FROM merchandise_sizes WHERE merch_id = $id");
                    
                    $totalStock = 0;
                    foreach ($sizes as $size) {
                        $sizeName = $conn->real_escape_string($size['size']);
                        $sizeStock = (int)($size['stock'] ?? 0);
                        $totalStock += $sizeStock;
                        
                        $conn->query("INSERT INTO merchandise_sizes (merch_id, size, stock) VALUES ($id, '$sizeName', $sizeStock)");
                    }
                    
                    $conn->query("UPDATE merchandise SET stock = $totalStock WHERE id = $id");
                } else {
                    $stock = (int)($_POST['stock'] ?? 0);
                    $conn->query("UPDATE merchandise SET stock = $stock WHERE id = $id");
                }
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Product updated successfully',
                    'id' => $id
                ]);
            } else {
                throw new Exception('Update failed: ' . $stmt->error);
            }
            
            $stmt->close();
            
        } else {
            // INSERT NEW PRODUCT
            $stmt = $conn->prepare("INSERT INTO merchandise (name, category, price, description, image) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdss", $name, $category, $price, $description, $image);
            
            if ($stmt->execute()) {
                $newId = $stmt->insert_id;
                
                // Handle sizes for kaos
                if ($category === 'kaos' && isset($_POST['sizes'])) {
                    $sizes = json_decode($_POST['sizes'], true);
                    
                    $totalStock = 0;
                    foreach ($sizes as $size) {
                        $sizeName = $conn->real_escape_string($size['size']);
                        $sizeStock = (int)($size['stock'] ?? 0);
                        $totalStock += $sizeStock;
                        
                        $conn->query("INSERT INTO merchandise_sizes (merch_id, size, stock) VALUES ($newId, '$sizeName', $sizeStock)");
                    }
                    
                    $conn->query("UPDATE merchandise SET stock = $totalStock WHERE id = $newId");
                } else {
                    $stock = (int)($_POST['stock'] ?? 0);
                    $conn->query("UPDATE merchandise SET stock = $stock WHERE id = $newId");
                }
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Product created successfully',
                    'id' => $newId
                ]);
            } else {
                throw new Exception('Insert failed: ' . $stmt->error);
            }
            
            $stmt->close();
        }
        
        $conn->close();
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
    exit;
}

// DELETE PRODUCT
if ($method === 'DELETE' && $action === 'delete' && isset($_GET['id'])) {
    try {
        // Simple session check (uncomment when ready)
        // session_start();
        // if (!isset($_SESSION['username'])) {
        //     echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        //     exit;
        // }
        
        $conn = new mysqli($host, $username, $password, $database);
        
        if ($conn->connect_error) {
            echo json_encode(['success' => false, 'message' => 'Database connection failed']);
            exit;
        }
        
        $id = (int)$_GET['id'];
        
        // Delete sizes first
        $conn->query("DELETE FROM merchandise_sizes WHERE merch_id = $id");
        
        // Delete product
        $stmt = $conn->prepare("DELETE FROM merchandise WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
        } else {
            throw new Exception('Delete failed: ' . $stmt->error);
        }
        
        $stmt->close();
        $conn->close();
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// DEFAULT RESPONSE
echo json_encode([
    'success' => true,
    'message' => 'Merchandise API is running',
    'endpoints' => [
        'GET /api_merch.php?action=list' => 'Get all products',
        'POST /api_merch.php' => 'Create/Update product',
        'DELETE /api_merch.php?action=delete&id=1' => 'Delete product'
    ]
]);
?>