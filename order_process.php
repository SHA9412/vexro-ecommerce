<?php
session_start();
require_once('db.php');
require_once('mailer.php'); 

if ($_SERVER['REQUEST_METHOD'] != 'POST' || empty($_SESSION['cart'])) {
    header("Location: index.php"); 
    exit();
}

$logged_in_customer_id = isset($_SESSION['customer_id']) ? $_SESSION['customer_id'] : 0;

try {
    $name = $_POST['name'];
    $email = $_POST['email'] ?? 'Guest';
    $phone = $_POST['phone'];
    $pincode = $_POST['pincode'];
    $address = $_POST['address'];
    
    // --- 🛠️ Total Bill Calculate ---
    $total_bill = 0;
    foreach($_SESSION['cart'] as $key => $data) {
        $p_id = is_array($data) ? ($data['id'] ?? $key) : $key;
        $p_qty = is_array($data) ? ($data['qty'] ?? 1) : $data;

        $stmt = $conn->prepare("SELECT selling_price FROM products WHERE id = ?");
        $stmt->execute([$p_id]);
        $price = $stmt->fetchColumn();
        if($price) {
            $total_bill += ($price * $p_qty);
        }
    }

    // --- PHASE 8: COUPON LOGIC ---
    $coupon_code = NULL;
    $discount_amount = 0;
    if(isset($_SESSION['coupon'])) {
        $coupon_code = $_SESSION['coupon']['code'];
        $discount_amount = $_SESSION['coupon']['discount'];
        $total_bill = max(0, $total_bill - $discount_amount);
    }

    // 💰 --- WALLET DEDUCTION LOGIC (FIXED) ---
    $wallet_used_amount = 0;
    // Checkout se bheja gaya hidden input value catch karna
    $requested_wallet = isset($_POST['wallet_deduction']) ? (float)$_POST['wallet_deduction'] : 0;

    if ($logged_in_customer_id > 0 && ($requested_wallet > 0 || (isset($_SESSION['use_wallet']) && $_SESSION['use_wallet'] == true))) {
        // Database se taza balance uthayein
        $stmt_w = $conn->prepare("SELECT wallet_balance FROM customers WHERE id = ?");
        $stmt_w->execute([$logged_in_customer_id]);
        $current_db_balance = (float)$stmt_w->fetchColumn();
        
        // Agar session active hai lekin POST empty hai, toh purana logic fallback
        if($requested_wallet <= 0) {
            $wallet_used_amount = ($current_db_balance >= $total_bill) ? $total_bill : $current_db_balance;
        } else {
            $wallet_used_amount = min($current_db_balance, $requested_wallet);
        }

        // Final Payable amount update karein
        $total_bill = max(0, $total_bill - $wallet_used_amount);
    }

    // 2. Main Order Table mein insert karna
    $sql = "INSERT INTO orders (customer_id, customer_name, customer_email, customer_phone, customer_pincode, customer_address, total_amount, coupon_code, discount_amount, wallet_used, order_status, order_date) 
            VALUES (:cid, :name, :email, :phone, :pin, :addr, :total, :coupon, :discount, :wallet, 'Pending', NOW())";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':cid'      => $logged_in_customer_id,
        ':name'     => $name,
        ':email'    => $email,
        ':phone'    => $phone,
        ':pin'      => $pincode,
        ':addr'     => $address,
        ':total'    => $total_bill,
        ':coupon'   => $coupon_code,
        ':discount' => $discount_amount,
        ':wallet'   => $wallet_used_amount 
    ]);

    $last_id = $conn->lastInsertId();
    
    // 💰 --- DATABASE UPDATE (PERMANENT DEDUCTION) ---
    if ($wallet_used_amount > 0) {
        // Customer ka balance minus karna
        $deduct_stmt = $conn->prepare("UPDATE customers SET wallet_balance = wallet_balance - ? WHERE id = ?");
        $deduct_stmt->execute([$wallet_used_amount, $logged_in_customer_id]);

        // Transaction Ledger mein entry karna
        $reason = "Paid for Order #ORD-" . $last_id;
        $history_stmt = $conn->prepare("INSERT INTO wallet_transactions (customer_id, amount, type, reason) VALUES (?, ?, 'Debit', ?)");
        $history_stmt->execute([$logged_in_customer_id, $wallet_used_amount, $reason]);
    }

    $unique_order_id = "VEX-" . date("Y") . "-" . $last_id;

    // --- Order items save karna ---
    foreach($_SESSION['cart'] as $key => $data) {
        $p_id = is_array($data) ? ($data['id'] ?? $key) : $key;
        $p_qty = is_array($data) ? ($data['qty'] ?? 1) : $data;
        $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
        $item_stmt->execute([$last_id, $p_id, $p_qty]);
    }

    // TRIGGER Mail
    try {
        if (!empty($email) && $email !== 'Guest') {
            $email_data = ['name' => $name, 'id' => $last_id, 'amount' => $total_bill, 'phone' => $phone];
            send_automated_email('Order_Placed', $email, $email_data);
        }
    } catch (Exception $e) { }

    // 5. Cleanup
    unset($_SESSION['cart']);
    unset($_SESSION['coupon']); 
    unset($_SESSION['use_wallet']); 
    
    header("Location: order-success.php?oid=" . $unique_order_id . "&name=" . urlencode($name));
    exit();

} catch (Exception $e) {
    die("Error Processing Order: " . $e->getMessage());
}
?>