<?php
session_start();

class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "minimarket_stock";
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);
        
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }
}

// Create tables if not exists
function createTables($conn) {
    $queries = [
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            role ENUM('admin','cashier') NOT NULL,
            is_active BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            type ENUM('minimarket','restaurant') NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            category_id INT,
            sku VARCHAR(50) UNIQUE,
            current_stock DECIMAL(10,2) DEFAULT 0,
            min_stock DECIMAL(10,2) DEFAULT 0,
            unit VARCHAR(20) NOT NULL,
            price DECIMAL(10,2) DEFAULT 0,
            type ENUM('minimarket','restaurant') NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id)
        )",
        
        "CREATE TABLE IF NOT EXISTS stock_adjustments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_id INT,
            old_stock DECIMAL(10,2),
            new_stock DECIMAL(10,2),
            adjustment DECIMAL(10,2),
            reason VARCHAR(255),
            adjusted_by INT,
            type ENUM('finished','restock','correction') NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (product_id) REFERENCES products(id),
            FOREIGN KEY (adjusted_by) REFERENCES users(id)
        )",
        
        "CREATE TABLE IF NOT EXISTS low_stock_alerts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_id INT,
            current_stock DECIMAL(10,2),
            min_stock DECIMAL(10,2),
            alerted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            is_resolved BOOLEAN DEFAULT FALSE,
            FOREIGN KEY (product_id) REFERENCES products(id)
        )"
    ];

    foreach ($queries as $query) {
        if (!$conn->query($query)) {
            error_log("Table creation failed: " . $conn->error);
        }
    }

    // Insert default admin user
    $checkAdmin = $conn->query("SELECT id FROM users WHERE username = 'admin'");
    if ($checkAdmin->num_rows == 0) {
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $conn->query("INSERT INTO users (username, password, full_name, role) VALUES ('admin', '$hashedPassword', 'System Administrator', 'admin')");
    }

    // Insert default categories
    $defaultCategories = [
        ['Food Items', 'minimarket'],
        ['Beverages', 'minimarket'],
        ['Household', 'minimarket'],
        ['Fresh Produce', 'restaurant'],
        ['Meat & Poultry', 'restaurant'],
        ['Dairy', 'restaurant'],
        ['Spices', 'restaurant']
    ];

    foreach ($defaultCategories as $category) {
        $conn->query("INSERT IGNORE INTO categories (name, type) VALUES ('{$category[0]}', '{$category[1]}')");
    }
}

$db = new Database();
createTables($db->conn);
?>