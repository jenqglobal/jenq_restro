<?php
/**
 * Seed Script - Run this once on your production server
 * Run: php seed.php
 */

$host = '127.0.0.1';
$db   = 'jenq_restro';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connected to database!\n";
    
    // Add missing columns
    echo "Adding columns...\n";
    try { $pdo->exec("ALTER TABLE payments ADD COLUMN outlet_id INT DEFAULT 1"); } catch(Exception $e) {}
    try { $pdo->exec("ALTER TABLE customers ADD COLUMN outlet_id BIGINT DEFAULT 1"); } catch(Exception $e) {}
    try { $pdo->exec("ALTER TABLE customers ADD COLUMN wallet_balance DECIMAL(10,2) DEFAULT 0"); } catch(Exception $e) {}
    try { $pdo->exec("ALTER TABLE tables ADD COLUMN reserved_by VARCHAR(255)"); } catch(Exception $e) {}
    try { $pdo->exec("ALTER TABLE tables ADD COLUMN reserved_phone VARCHAR(50)"); } catch(Exception $e) {}
    try { $pdo->exec("ALTER TABLE tables ADD COLUMN reservation_time VARCHAR(50)"); } catch(Exception $e) {}
    
    // Categories
    $cats = ['Burgers', 'Pizza', 'Drinks', 'Desserts'];
    foreach($cats as $i => $name) {
        $stmt = $pdo->prepare("INSERT INTO menu_categories (outlet_id, name, is_active, created_at) VALUES (1, ?, 1, NOW())");
        $stmt->execute([$name]);
    }
    echo "Added categories\n";
    
    // Menu items
    $items = [
        ['Classic Burger', 8.99, 1], ['Cheese Burger', 9.99, 1], ['Bacon Burger', 11.99, 1],
        ['Margherita Pizza', 12.99, 2], ['Pepperoni Pizza', 14.99, 2],
        ['Cola', 2.50, 3], ['Lemonade', 2.99, 3]
    ];
    foreach($items as $item) {
        $stmt = $pdo->prepare("INSERT INTO menu_items (outlet_id, category_id, name, price, is_available, created_at) VALUES (1, ?, ?, ?, 1, NOW())");
        $stmt->execute([$item[2], $item[0], $item[1]]);
    }
    echo "Added menu items\n";
    
    // Tables
    for($i=1; $i<=10; $i++) {
        $stmt = $pdo->prepare("INSERT INTO tables (outlet_id, table_number, capacity, status, created_at) VALUES (1, ?, 4, 'available', NOW())");
        $stmt->execute([$i]);
    }
    echo "Added tables\n";
    
    // Admin user
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, outlet_id, role, is_active, created_at) VALUES (?, ?, ?, 1, 'owner', 1, NOW())");
    $stmt->execute(['Admin', 'admin@jenq.com', password_hash('password', PASSWORD_DEFAULT)]);
    echo "Added admin user\n";
    
    echo "\n=== SEED COMPLETE ===\n";
    echo "Login: admin@jenq.com\n";
    echo "Password: password\n";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}