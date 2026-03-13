<?php
include('db.php');

// --- DATABASE AUTO-REPAIR SECTION ---
try {
    // 1. Check if 'orders' table exists, if not create it
    $sql_create = "CREATE TABLE IF NOT EXISTS `orders` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `product_id` int(11) NOT NULL,
      `customer_name` varchar(255) NOT NULL,
      `mobile` varchar(20) NOT NULL,
      `address` text NOT NULL,
      `pincode` varchar(10) NOT NULL,
      `payment_method` varchar(50) NOT NULL,
      `size` varchar(20) NOT NULL,
      `total_amount` varchar(50) NOT NULL,
      `status` varchar(50) DEFAULT 'Pending',
      `date` datetime DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $conn->exec($sql_create);

    // 2. Extra Safety: Add 'product_id' if missing in existing table
    $check_column = $conn->query("SHOW COLUMNS FROM `orders` LIKE 'product_id'");
    if($check_column->rowCount() == 0) {
        $conn->exec("ALTER TABLE `orders` ADD `product_id` INT(11) NOT NULL AFTER `id` ");
    }
} catch (Exception $e) {
    // Silently continue or log error
}

// --- ORDER SAVING LOGIC ---
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pid     = $_POST['product_id'] ?? 0;
    $name    = $_POST['customer_name'] ?? '';
    $mobile  = $_POST['customer_mobile'] ?? '';
    $address = $_POST['customer_address'] ?? '';
    $pincode = $_POST['customer_pincode'] ?? '';
    $payment = $_POST['payment_method'] ?? '';
    $size    = $_POST['product_size'] ?? 'Free Size';
    $final_total = $_POST['final_amount'] ?? '0';

    try {
        $sql = "INSERT INTO orders (product_id, customer_name, mobile, address, pincode, payment_method, size, total_amount, status, date) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())";
        
        $stmt = $conn->prepare($sql);
        $res = $stmt->execute([$pid, $name, $mobile, $address, $pincode, $payment, $size, $final_total]);

        if($res) {
            echo "success";
        } else {
            echo "error_db_execution";
        }
    } catch (PDOException $e) {
        // Asli error dikhana taaki hum fix kar saken
        echo "Error: " . $e->getMessage();
    }
}
?>