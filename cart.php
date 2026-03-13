<?php
// Errors check karne ke liye (Debug)
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('db.php');

// 🛠️ 1. LOGIC: ADD / REMOVE / UPDATE (PLUS, MINUS & SIZE)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $pid = (int)$_GET['id'];

    // ADD TO CART
    if ($_GET['action'] == 'add') {
        if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
        if (isset($_SESSION['cart'][$pid])) {
            if (is_array($_SESSION['cart'][$pid])) { $_SESSION['cart'][$pid]['qty']++; } 
            else { $_SESSION['cart'][$pid] = ['qty' => (int)$_SESSION['cart'][$pid] + 1, 'size' => 'M']; }
        } else {
            $_SESSION['cart'][$pid] = ['qty' => 1, 'size' => 'M'];
        }
        header("Location: cart.php"); exit();
    }

    // UPDATE SIZE (Flipkart Style inside Cart)
    if ($_GET['action'] == 'update_size' && isset($_GET['size'])) {
        $new_size = htmlspecialchars($_GET['size']);
        if (isset($_SESSION['cart'][$pid])) {
            if (is_array($_SESSION['cart'][$pid])) {
                $_SESSION['cart'][$pid]['size'] = $new_size;
            } else {
                $old_qty = (int)$_SESSION['cart'][$pid];
                $_SESSION['cart'][$pid] = ['qty' => $old_qty, 'size' => $new_size];
            }
        }
        header("Location: cart.php"); exit();
    }

    // INCREASE QUANTITY
    if ($_GET['action'] == 'increase') {
        if (isset($_SESSION['cart'][$pid])) {
            if (is_array($_SESSION['cart'][$pid])) { $_SESSION['cart'][$pid]['qty']++; } 
            else { $_SESSION['cart'][$pid]++; }
        }
        header("Location: cart.php"); exit();
    }

    // DECREASE QUANTITY
    if ($_GET['action'] == 'decrease') {
        if (isset($_SESSION['cart'][$pid])) {
            $current_qty = is_array($_SESSION['cart'][$pid]) ? $_SESSION['cart'][$pid]['qty'] : (int)$_SESSION['cart'][$pid];
            if ($current_qty > 1) {
                if (is_array($_SESSION['cart'][$pid])) { $_SESSION['cart'][$pid]['qty']--; } 
                else { $_SESSION['cart'][$pid]--; }
            } else {
                unset($_SESSION['cart'][$pid]); // Remove if qty goes to 0
            }
        }
        header("Location: cart.php"); exit();
    }

    // REMOVE FROM CART
    if ($_GET['action'] == 'remove') {
        unset($_SESSION['cart'][$pid]);
        header("Location: cart.php"); exit();
    }
}

// Cart Count for display
$cart_count = 0;
if(!empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $cart_count += (is_array($item) ? $item['qty'] : (int)$item);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bucket | VEXRO PREMIUM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --amz-navy: #131921; --amz-orange: #febd69; --bg: #eaeded; }
        body { background: var(--bg); font-family: Arial, sans-serif; margin: 0; padding-bottom: 120px; }
        
        .header { background: var(--amz-navy); padding: 15px; color: white; display: flex; align-items: center; gap: 15px; position: sticky; top: 0; z-index: 1000; }
        .item-card { background: white; padding: 15px; border-bottom: 1px solid #ddd; display: flex; gap: 15px; align-items: flex-start; }
        .item-card img { width: 90px; height: 110px; object-fit: contain; background: #f9f9f9; border-radius: 4px; border: 1px solid #eee; }
        
        .item-info { flex: 1; }
        .item-info h4 { font-size: 15px; color: #007185; margin: 0; line-height: 1.3; transition: 0.2s; }
        .item-info h4:hover { color: #c45500; text-decoration: underline; }
        .price { font-size: 18px; font-weight: 700; margin: 5px 0; color: #0f1111; }
        
        /* 🔥 SIZE DROPDOWN & QTY CSS */
        .size-dropdown { background: #f0f2f2; border: 1px solid #d5d9d9; border-radius: 6px; padding: 2px 8px; font-size: 13px; font-weight: bold; color: #0f1111; outline: none; cursor: pointer; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
        .size-dropdown:hover { background: #e3e6e6; }

        .qty-control { display: inline-flex; align-items: center; border: 1px solid #d5d9d9; border-radius: 8px; background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 5px; }
        .qty-btn { background: #f0f2f2; color: #0f1111; padding: 6px 14px; text-decoration: none; font-size: 12px; display: flex; align-items: center; justify-content: center; transition: 0.2s; }
        .qty-btn:hover { background: #e3e6e6; color: #000; }
        .qty-val { padding: 6px 15px; font-size: 14px; font-weight: bold; border-left: 1px solid #d5d9d9; border-right: 1px solid #d5d9d9; color: #0f1111; min-width: 40px; text-align: center; }
        
        .delete-link { color: #cc0c39; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-block; padding-left: 10px; border-left: 1px solid #ddd; margin-left: 5px; }
        .delete-link:hover { text-decoration: underline; color: #a10a2d; }

        .footer-checkout { position: fixed; bottom: 0; left: 0; width: 100%; background: white; padding: 15px; border-top: 1px solid #ddd; box-shadow: 0 -5px 10px rgba(0,0,0,0.05); z-index: 1000; }
        .btn-proceed { background: #ffd814; border: 1px solid #fcd200; border-radius: 8px; width: 100%; padding: 14px; font-weight: 700; font-size: 15px; display: block; text-align: center; color: #111; text-decoration: none; transition: 0.2s; }
        .btn-proceed:hover { background: #f7ca00; }
    </style>
</head>
<body>

<div class="header">
    <a href="index.php" style="color:white;"><i class="fa-solid fa-arrow-left fs-4"></i></a>
    <h5 class="mb-0">Shopping Bucket (<?php echo $cart_count; ?>)</h5>
</div>

<div class="container-fluid px-0">
    <?php 
    $total = 0;
    if(!empty($_SESSION['cart'])):
        foreach($_SESSION['cart'] as $id => $data):
            $qty = is_array($data) ? $data['qty'] : (int)$data;
            $size = is_array($data) ? ($data['size'] ?? 'M') : 'M'; // Default M agar select na kiya ho
            
            $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $p = $stmt->fetch();
            if(!$p) continue;

            $subtotal = $p['selling_price'] * $qty;
            $total += $subtotal;
    ?>
    <div class="item-card">
        <a href="product.php?id=<?php echo $id; ?>">
            <img src="uploads/<?php echo $p['main_image']; ?>" onerror="this.src='https://via.placeholder.com/90x110'">
        </a>
        
        <div class="item-info">
            <a href="product.php?id=<?php echo $id; ?>" style="text-decoration: none;">
                <h4><?php echo htmlspecialchars($p['product_name']); ?></h4>
            </a>
            
            <div class="price">₹<?php echo number_format($p['selling_price'], 0); ?></div>
            
            <div style="font-size: 12px; margin-bottom: 12px; display: flex; align-items: center; gap: 10px;">
                <span style="color: #007600;">In Stock</span> | 
                <span style="color: #555; font-weight: 600;">Size:</span>
                <select class="size-dropdown" onchange="window.location.href='cart.php?action=update_size&id=<?php echo $id; ?>&size=' + this.value">
                    <?php foreach(['S', 'M', 'L', 'XL', 'XXL'] as $sz): ?>
                        <option value="<?php echo $sz; ?>" <?php if($size == $sz) echo 'selected'; ?>><?php echo $sz; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="d-flex align-items-center">
                <div class="qty-control">
                    <a href="cart.php?action=decrease&id=<?php echo $id; ?>" class="qty-btn"><i class="fa-solid fa-minus"></i></a>
                    <span class="qty-val"><?php echo $qty; ?></span>
                    <a href="cart.php?action=increase&id=<?php echo $id; ?>" class="qty-btn"><i class="fa-solid fa-plus"></i></a>
                </div>
                <a href="cart.php?action=remove&id=<?php echo $id; ?>" class="delete-link">Delete</a>
            </div>

        </div>
    </div>
    <?php endforeach; ?>

    <div class="footer-checkout">
        <div class="d-flex justify-content-between mb-2 px-2">
            <span class="fw-bold text-dark">Subtotal (<?php echo $cart_count; ?> items):</span>
            <span class="fw-bold fs-5 text-dark">₹<?php echo number_format($total, 0); ?></span>
        </div>
        <a href="checkout.php" class="btn-proceed">Proceed to Buy</a>
    </div>

    <?php else: ?>
    <div class="text-center py-5 mt-5">
        <i class="fa-solid fa-cart-shopping text-muted mb-3" style="font-size: 60px; opacity: 0.5;"></i>
        <h5 class="fw-bold text-dark">Your Bucket is empty</h5>
        <p class="text-muted small">Looks like you haven't added anything yet.</p>
        <a href="index.php" class="btn btn-warning mt-2 px-4 fw-bold shadow-sm" style="background: #ffd814; border: 1px solid #fcd200;">Continue Shopping</a>
    </div>
    <?php endif; ?>
</div>

</body>
</html>