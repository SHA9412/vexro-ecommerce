<?php
session_start();
if (file_exists('db.php')) { require_once('db.php'); } 
elseif (file_exists('../db.php')) { require_once('../db.php'); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $session_id = session_id();
    $name = $_POST['name'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = $_POST['address'] ?? '';

    // Cart Items Fetch
    $item_names = [];
    if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $id => $details) {
            $stmt_p = $conn->prepare("SELECT product_name FROM products WHERE id = ?");
            $stmt_p->execute([$id]);
            $p_data = $stmt_p->fetch();
            if ($p_data) { 
                $size = is_array($details) ? ($details['size'] ?? '') : '';
                $item_names[] = $p_data['product_name'] . ($size ? " (Size: $size)" : ""); 
            }
        }
    }
    $cart_string = implode(", ", $item_names);

    try {
        // 🚀 SMART LOGIC: Ab hum Phone aur Email dono ko match karenge
        $check = $conn->prepare("SELECT id FROM abandoned_leads WHERE session_id = ? AND phone = ? AND email = ?");
        $check->execute([$session_id, $phone, $email]);
        $lead = $check->fetch();

        if ($lead) {
            // Agar Phone aur Email ekdum SAME hai, toh bas uski address/cart update karo (Taaki 100 spam rows na banein)
            $stmt = $conn->prepare("UPDATE abandoned_leads SET full_name=?, address=?, items_in_cart=? WHERE id=?");
            $stmt->execute([$name, $address, $cart_string, $lead['id']]);
        } else {
            // Agar Phone ya Email thoda sa bhi naya hai (change hua hai), toh FRESH LEAD banao!
            // Isse purani lead delete nahi hogi, wo bhi table mein bachi rahegi.
            $stmt = $conn->prepare("INSERT INTO abandoned_leads (session_id, full_name, email, phone, address, items_in_cart) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$session_id, $name, $email, $phone, $address, $cart_string]);
        }
        echo "Success: Nayi lead ban gayi ya update ho gayi!";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>