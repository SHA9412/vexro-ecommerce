<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('db.php');

// ✅ MASTER SWITCH CHECK
$sys_status = $conn->query("SELECT setting_value FROM site_settings WHERE setting_key = 'wallet_system'")->fetchColumn() ?: 'ON';

// --- 🛠️ Direct Buy Now Support ---
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $buy_now_id = $_GET['id'];
    $selected_size = $_GET['size'] ?? 'Free Size'; 
    if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
    $_SESSION['cart'][$buy_now_id] = ['id' => $buy_now_id, 'qty' => 1, 'size' => $selected_size];
}

if (empty($_SESSION['cart'])) { header("Location: index.php"); exit(); }

// --- 🎟️ COUPON APPLY LOGIC ---
$coupon_msg = ""; $coupon_status = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['apply_coupon'])) {
    $c_code = trim($_POST['coupon_code']);
    try {
        $c_stmt = $conn->prepare("SELECT * FROM coupons WHERE coupon_code = ? AND status='Active'");
        $c_stmt->execute([$c_code]);
        $cp = $c_stmt->fetch(PDO::FETCH_ASSOC);
        if ($cp) {
            $discount_val = $cp['discount'] ?? ($cp['discount_amount'] ?? 0);
            $_SESSION['coupon'] = ['code' => $c_code, 'discount' => $discount_val];
            $coupon_msg = "🎉 Woohoo! Coupon Applied Successfully. You saved ₹" . $discount_val . "!";
            $coupon_status = "success";
        } else {
            $coupon_msg = "⚠️ Invalid or Expired Coupon Code!";
            $coupon_status = "error";
        }
    } catch(Exception $e) {}
}

if(isset($_GET['remove_cpn'])){ 
    unset($_SESSION['coupon']); 
    header("Location: checkout.php"); 
    exit(); 
}

// --- 🛠️ CUSTOMER & WALLET DATA FETCH ---
$logged_in_user = null;
$current_wallet_balance = 0;
if(isset($_SESSION['customer_id'])) {
    $c_id = $_SESSION['customer_id'];
    $u_stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
    $u_stmt->execute([$c_id]);
    $logged_in_user = $u_stmt->fetch(PDO::FETCH_ASSOC);
    $current_wallet_balance = $logged_in_user['wallet_balance'] ?? 0;
}

$total_bill = 0; $total_shipping = 0; $cart_items = [];

foreach($_SESSION['cart'] as $id => $data) {
    $p_id = is_array($data) ? ($data['id'] ?? $id) : $id;
    $p_qty = is_array($data) ? ($data['qty'] ?? 1) : $data;
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$p_id]);
    $p = $stmt->fetch(PDO::FETCH_ASSOC);
    if($p) {
        $p['qty'] = $p_qty;
        $p['selected_size'] = is_array($data) ? ($data['size'] ?? '') : '';
        $cart_items[] = $p;
        $total_bill += ($p['selling_price'] * $p_qty);
        $total_shipping += (($p['shipping_charge'] ?? 0) * $p_qty);
    }
}

$discount_amount = 0;
if(isset($_SESSION['coupon'])){ $discount_amount = $_SESSION['coupon']['discount']; }

$wallet_to_deduct = 0;
if($sys_status == 'ON' && isset($_SESSION['use_wallet']) && $_SESSION['use_wallet'] == true) {
    $bill_before_wallet = ($total_bill + $total_shipping) - $discount_amount;
    $wallet_to_deduct = ($current_wallet_balance >= $bill_before_wallet) ? $bill_before_wallet : $current_wallet_balance;
}

$final_payable = ($total_bill + $total_shipping) - $discount_amount - $wallet_to_deduct;
// Ensure total doesn't go negative
if ($final_payable < 0) $final_payable = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout | Vexro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #000; --success: #16a34a; --bg: #f4f6f9; --danger: #ef4444; --accent: #2563eb; --gold: #f59e0b; }
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; padding-bottom: 120px; color: #1e293b; }
        .container { padding: 15px; max-width: 650px; margin: auto; }
        .sticky-welcome { position: sticky; top: 0; z-index: 1001; background: #000; color: white; padding: 12px; text-align: center; font-size: 13px; font-weight: 700; border-bottom: 2px solid var(--gold); }
        .card { background: white; border-radius: 20px; padding: 22px; margin-bottom: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.04); border: 1px solid #edf2f7; }
        .card-title { font-size: 16px; font-weight: 900; margin-bottom: 18px; display: flex; align-items: center; gap: 10px; color: #000; text-transform: uppercase; letter-spacing: 0.5px; }
        
        /* Premium Order Summary */
        .summary-item { display: flex; align-items: center; gap: 15px; padding: 15px 0; border-bottom: 1px solid #f1f5f9; }
        .item-img { width: 60px; height: 60px; border-radius: 10px; object-fit: cover; border: 1px solid #e2e8f0; background: #f8fafc; }
        .item-details { flex: 1; }
        .item-title { font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 4px; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
        .item-meta { font-size: 12px; color: #64748b; font-weight: 500; }
        .item-price { font-weight: 900; font-size: 15px; color: #000; }

        /* Coupon Section */
        .coupon-box { display: flex; gap: 10px; margin-top: 20px; }
        .coupon-input { flex: 1; padding: 12px 15px; border: 1.5px dashed #cbd5e1; border-radius: 10px; font-weight: 700; text-transform: uppercase; outline: none; }
        .coupon-input:focus { border-color: var(--accent); }
        .btn-apply { background: #0f172a; color: white; border: none; padding: 0 20px; border-radius: 10px; font-weight: 800; cursor: pointer; }
        .alert { padding: 12px; border-radius: 8px; font-size: 12px; font-weight: 800; margin-top: 10px; display: flex; justify-content: space-between; align-items: center; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        
        /* Bill Layout */
        .bill-details { margin-top: 20px; background: #f8fafc; padding: 15px; border-radius: 12px; }
        .bill-row { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 10px; font-weight: 600; color: #475569; }
        .grand-total { border-top: 2px dashed #cbd5e1; margin-top: 10px; padding-top: 15px; display: flex; justify-content: space-between; align-items: center; }
        .total-amount { font-size: 24px; font-weight: 900; color: #000; }
        
        /* Form */
        label { font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-bottom: 6px; display: block; }
        .form-group { margin-bottom: 18px; position: relative; }
        .form-group i { position: absolute; left: 14px; top: 38px; color: #94a3b8; }
        input[type="text"], input[type="email"], input[type="tel"], input[type="number"], textarea { width: 100%; padding: 14px 14px 14px 42px; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 14px; outline: none; transition: 0.3s; font-weight: 500; }
        input:focus, textarea:focus { border-color: var(--success); box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.1); }
        
        .btn-pay { background: var(--success); color: white; width: 100%; border: none; padding: 18px; border-radius: 16px; font-size: 16px; font-weight: 900; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 10px; box-shadow: 0 4px 15px rgba(22, 163, 74, 0.3); transition: 0.3s; }
        .btn-pay:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(22, 163, 74, 0.4); }
    </style>
</head>
<body>

<div class="sticky-welcome"><i class="fa-solid fa-shield-halved"></i> 100% SECURE VEXRO CHECKOUT</div>

<div class="container">
    <a href="index.php" style="text-decoration:none; color:#000; font-size:13px; font-weight:800; display:inline-block; margin-bottom:20px;">
        <i class="fa-solid fa-arrow-left"></i> BACK TO SHOPPING
    </a>

    <div class="card">
        <div class="card-title"><i class="fa-solid fa-bag-shopping"></i> Order Summary (<?php echo count($cart_items); ?> Items)</div>
        
        <div style="margin-bottom: 20px;">
            <?php foreach($cart_items as $item): ?>
                <div class="summary-item">
                    <img src="uploads/<?php echo $item['main_image']; ?>" class="item-img" onerror="this.src='https://via.placeholder.com/60'">
                    <div class="item-details">
                        <div class="item-title"><?php echo htmlspecialchars($item['product_name']); ?></div>
                        <div class="item-meta">Size: <b><?php echo htmlspecialchars($item['selected_size']); ?></b> | Qty: <b><?php echo $item['qty']; ?></b></div>
                    </div>
                    <div class="item-price">₹<?php echo ($item['selling_price'] * $item['qty']); ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if(!isset($_SESSION['coupon'])): ?>
            <form method="POST" action="checkout.php" class="coupon-box">
                <input type="text" name="coupon_code" class="coupon-input" placeholder="Enter Coupon Code" required>
                <button type="submit" name="apply_coupon" class="btn-apply">APPLY</button>
            </form>
        <?php else: ?>
            <div class="alert alert-success">
                <span><i class="fa-solid fa-circle-check"></i> '<?php echo $_SESSION['coupon']['code']; ?>' Applied! You saved ₹<?php echo $_SESSION['coupon']['discount']; ?></span>
                <a href="checkout.php?remove_cpn=1" style="color:#166534; font-weight:900; text-decoration:none;"><i class="fa-solid fa-xmark"></i></a>
            </div>
        <?php endif; ?>

        <?php if($coupon_msg && !isset($_SESSION['coupon'])): ?>
            <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $coupon_msg; ?></div>
        <?php endif; ?>

        <div class="bill-details">
            <div class="bill-row"><span>Subtotal</span> <span>₹<?php echo $total_bill; ?></span></div>
            <div class="bill-row"><span>Shipping</span> <span><?php echo ($total_shipping == 0 ? '<span style="color:var(--success)">FREE</span>' : '₹'.$total_shipping); ?></span></div>
            
            <?php if($discount_amount > 0): ?>
                <div class="bill-row" style="color: var(--success);">
                    <span>Coupon Discount</span> <span>-₹<?php echo $discount_amount; ?></span>
                </div>
            <?php endif; ?>

            <div class="grand-total">
                <span style="font-weight:900; color:#0f172a;">GRAND TOTAL</span>
                <span class="total-amount">₹<?php echo number_format($final_payable, 2); ?></span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-title"><i class="fa-solid fa-truck" style="color:var(--success)"></i> Delivery Address</div>
        <form id="checkoutForm" action="order_process.php" method="POST" onsubmit="return finalizeOrder(event)">
            <input type="hidden" name="final_amount" value="<?php echo $final_payable; ?>">
            
            <div class="form-group">
                <label>Full Name</label><i class="fa-solid fa-user"></i>
                <input type="text" name="name" class="lead-track" placeholder="e.g. Rahul Sharma" value="<?php echo $logged_in_user['full_name'] ?? ''; ?>" required>
            </div>

            <div class="form-group">
                <label>Email Address</label><i class="fa-solid fa-envelope"></i>
                <input type="email" name="email" class="lead-track" placeholder="e.g. rahul@example.com" value="<?php echo $logged_in_user['email'] ?? ''; ?>" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>WhatsApp No.</label><i class="fa-solid fa-phone"></i>
                    <input type="tel" name="phone" class="lead-track" placeholder="10-digit number" value="<?php echo $logged_in_user['phone'] ?? ''; ?>" required pattern="[0-9]{10}">
                </div>
                <div class="form-group">
                    <label>Pincode</label><i class="fa-solid fa-location-pin"></i>
                    <input type="number" name="pincode" class="lead-track" placeholder="6-digit PIN" required>
                </div>
            </div>

            <div class="form-group">
                <label>Full Address Details</label><i class="fa-solid fa-house"></i>
                <textarea name="address" class="lead-track" placeholder="House no, Street, Landmark, City" rows="3" required style="padding-left:42px;"><?php echo $logged_in_user['customer_address'] ?? ''; ?></textarea>
            </div>

            <button type="submit" class="btn-pay" id="pay_btn">
                PLACE ORDER (COD) <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // 🕵️ REAL-TIME ABANDONED CART TRACKING (WITH EMAIL)
    $('.lead-track').on('blur', function() {
        var name = $('input[name="name"]').val();
        var email = $('input[name="email"]').val(); // Email captured
        var phone = $('input[name="phone"]').val();
        var pincode = $('input[name="pincode"]').val();
        var address = $('textarea[name="address"]').val();
        
        var full_address = address + (pincode ? " (PIN: " + pincode + ")" : "");

        // Sirf tabhi bhejenge jab Email ya Phone enter hua ho
        if(phone.length > 5 || email.length > 5) {
            $.post('track_lead.php', {
                name: name,
                email: email, // Sending Email to backend
                phone: phone,
                address: full_address
            }, function(res) {
                console.log("Lead Tracked: " + res);
            });
        }
    });
});

async function finalizeOrder(event) {
    $('#pay_btn').html("<i class='fa-solid fa-spinner fa-spin'></i> SECURING ORDER...").prop('disabled', true);
    return true; 
}
</script>
</body>
</html>