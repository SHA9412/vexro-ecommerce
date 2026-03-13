<?php
// Sabse upar ye line daalna zaroori hai taaki extra spaces delete ho jayein
ob_start();
session_start();
require_once('db.php');

// JSON header set karein
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Unknown error'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    
    // ✅ FIX: index.php se 'product_id' aata hai aur product.php se 'id' ho sakta hai
    $product_id = $_POST['product_id'] ?? $_POST['id'] ?? null;
    
    // Size check (Index page par size nahi hota, isliye 'No Size' default rakha hai)
    $size = $_POST['size'] ?? 'No Size';

    if ($product_id) {
        // Cart initialization
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Unique key for product + size combo
        $cart_key = $product_id . "_" . $size;

        if (isset($_SESSION['cart'][$cart_key])) {
            $_SESSION['cart'][$cart_key]['qty'] += 1;
        } else {
            $_SESSION['cart'][$cart_key] = [
                'id' => $product_id,
                'size' => $size,
                'qty' => 1
            ];
        }

        // Total count calculate karein
        $total_count = 0;
        foreach ($_SESSION['cart'] as $item) {
            if(is_array($item)){
                $total_count += (int)$item['qty'];
            }
        }

        // ✅ Index page ke JavaScript ke liye 'total_count' aur 'status' bhejna zaroori hai
        $response = [
            'status' => 'success',
            'total_count' => $total_count,
            'new_count' => $total_count,
            'message' => 'Product added to bucket'
        ];
    } else {
        $response['message'] = 'Missing Product ID';
    }
}

// Buffer clear karke sirf JSON output karein
if (ob_get_length()) ob_end_clean();
echo json_encode($response);
exit();
?>
