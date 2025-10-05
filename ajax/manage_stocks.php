<?php
include_once '../includes/auth.php';
$auth = new Auth();

if (!$auth->isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$db = new Database();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_stocks':
        $type = $_GET['type'];
        $result = $db->conn->query("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.type = '$type' 
            ORDER BY p.name
        ");
        
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        echo json_encode(['success' => true, 'products' => $products]);
        break;
        
    case 'adjust_stock':
        $product_id = intval($_POST['product_id']);
        $quantity = floatval($_POST['quantity']);
        $reason = trim($_POST['reason']);
        $type = $_POST['type'];
        $user_id = $_SESSION['user_id'];
        
        // Get current stock
        $result = $db->conn->query("SELECT current_stock FROM products WHERE id = $product_id");
        $product = $result->fetch_assoc();
        $old_stock = $product['current_stock'];
        
        if ($type === 'finished') {
            $new_stock = $old_stock - $quantity;
            $adjustment = -$quantity;
        } else {
            $new_stock = $old_stock + $quantity;
            $adjustment = $quantity;
        }
        
        // Update product stock
        $stmt = $db->conn->prepare("UPDATE products SET current_stock = ? WHERE id = ?");
        $stmt->bind_param("di", $new_stock, $product_id);
        
        if ($stmt->execute()) {
            // Record adjustment
            $stmt = $db->conn->prepare("INSERT INTO stock_adjustments (product_id, old_stock, new_stock, adjustment, reason, adjusted_by, type) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("idddis", $product_id, $old_stock, $new_stock, $adjustment, $reason, $user_id, $type);
            $stmt->execute();
            
            // Check for low stock alert
            $result = $db->conn->query("SELECT min_stock FROM products WHERE id = $product_id");
            $product = $result->fetch_assoc();
            
            if ($new_stock <= $product['min_stock']) {
                $db->conn->query("INSERT INTO low_stock_alerts (product_id, current_stock, min_stock) VALUES ($product_id, $new_stock, {$product['min_stock']})");
            }
            
            echo json_encode(['success' => true, 'message' => 'Stock updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update stock']);
        }
        break;
}
?>