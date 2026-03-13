<?php
session_start();
require_once('db.php');

if (isset($_POST['coupon_code'])) {
    $code = strtoupper(trim($_POST['coupon_code']));
    $cart_total = $_POST['cart_total']; // Total amount from checkout page
    $current_date = date('Y-m-d');

    $stmt = $conn->prepare("SELECT * FROM coupons WHERE coupon_code = ? AND status = 'Active' AND expiry_date >= ?");
    $stmt->execute([$code, $current_date]);
    $coupon = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($coupon) {
        if ($cart_total >= $coupon['min_order_amount']) {
            $discount = 0;
            if ($coupon['discount_type'] == 'Percentage') {
                $discount = ($cart_total * $coupon['discount_value']) / 100;
            } else {
                $discount = $coupon['discount_value'];
            }

            $_SESSION['coupon'] = [
                'code' => $code,
                'discount' => $discount
            ];

            echo json_encode(['status' => 'success', 'discount' => $discount, 'new_total' => ($cart_total - $discount), 'msg' => 'Coupon Applied!']);
        } else {
            echo json_encode(['status' => 'error', 'msg' => 'Minimum order should be ₹' . $coupon['min_order_amount']]);
        }
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Invalid or Expired Coupon!']);
    }
}
?>
