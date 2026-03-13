<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if(!isset($_SESSION['customer_id'])) { header("Location: login.php"); exit(); }
include('header.php'); 
require_once('db.php');

$c_id = $_SESSION['customer_id'];

// ✅ 1. FETCH ADMIN SETTINGS (Master Switch)
$settings = $conn->query("SELECT setting_key, setting_value FROM site_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
$sys_status = $settings['wallet_system'] ?? 'ON';
// Note: refer_status fetch ho raha hai par niche UI se section hata diya gaya hai.

// 2. Customer & Wallet Details Fetch
$cust_stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
$cust_stmt->execute([$c_id]);
$user = $cust_stmt->fetch(PDO::FETCH_ASSOC);
$wallet_balance = $user['wallet_balance'] ?? 0.00;

// 🛠️ 3. LATEST ORDER TRACKING LOGIC
$track_stmt = $conn->prepare("SELECT id, order_status, order_date FROM orders WHERE customer_id = ? ORDER BY id DESC LIMIT 1");
$track_stmt->execute([$c_id]);
$latest_order = $track_stmt->fetch(PDO::FETCH_ASSOC);

$status_steps = ["Pending", "Confirmed", "Processing", "Packing", "Shipped", "Delivered"];
$current_status = $latest_order['order_status'] ?? 'None';
$current_index = array_search($current_status, $status_steps);
if($current_index === false) $current_index = 0;

// 4. Orders Count
$total_orders = 0;
try {
    $stmt_count = $conn->prepare("SELECT COUNT(*) as total FROM orders WHERE customer_id = ?");
    $stmt_count->execute([$c_id]);
    $order_data = $stmt_count->fetch(PDO::FETCH_ASSOC);
    $total_orders = $order_data['total'] ?? 0;
} catch (Exception $e) { $total_orders = 0; }

$c_display_phone = !empty($user['phone']) ? $user['phone'] : ($_SESSION['customer_phone'] ?? 'Not Set');
?>

<div style="max-width: 800px; margin: 40px auto; padding: 20px; font-family: 'Inter', sans-serif;">
    
    <div style="background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%); padding: 35px; border-radius: 35px; color: white; position: relative; overflow: hidden; box-shadow: 0 20px 40px rgba(37, 99, 235, 0.2);">
        <div style="position: relative; z-index: 2;">
            <h1 style="font-size: 28px; margin: 0; font-weight: 900; letter-spacing: 5px;">V E X R O</h1>
            <p style="opacity: 0.9; font-size: 15px; margin-top: 5px;">Hlo, <?php echo htmlspecialchars($user['full_name'] ?? 'User'); ?>! Welcome back.</p>
        </div>
    </div>

    <?php if($sys_status == 'ON'): ?>
    <div style="margin-top: 20px; background: #fff; padding: 25px; border-radius: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 2px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <small style="color: #64748b; font-weight: 800; font-size: 11px; text-transform: uppercase;">Shopping Wallet</small>
            <h2 style="margin: 5px 0 0; font-size: 32px; color: #0f172a; font-weight: 900;">₹<?php echo number_format($wallet_balance, 2); ?></h2>
        </div>
        <div style="font-size: 35px; opacity: 0.2;">💳</div>
    </div>
    <?php endif; ?>

    <?php if($latest_order): ?>
    <div style="margin-top: 25px; background: white; border-radius: 24px; padding: 25px; border: 1px solid #f1f5f9; box-shadow: 0 10px 25px rgba(0,0,0,0.03);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h4 style="margin: 0; font-weight: 800; font-size: 14px; color: #0f172a;">📦 LATEST ORDER STATUS</h4>
            <span style="font-size: 11px; font-weight: 800; background: #f1f5f9; padding: 5px 12px; border-radius: 10px; color: #2563eb;">#ORD-<?php echo $latest_order['id']; ?></span>
        </div>

        <div style="display: flex; justify-content: space-between; position: relative; margin-bottom: 10px; padding: 0 10px;">
            <div style="position: absolute; top: 12px; left: 0; width: 100%; height: 4px; background: #f1f5f9; z-index: 1;"></div>
            <div style="position: absolute; top: 12px; left: 0; width: <?php echo ($current_index / (count($status_steps)-1)) * 100; ?>%; height: 4px; background: #16a34a; z-index: 2; transition: 0.5s;"></div>
            
            <?php foreach($status_steps as $index => $step): 
                $is_active = ($index <= $current_index);
                $is_current = ($index == $current_index);
            ?>
            <div style="z-index: 3; text-align: center; width: 20px;">
                <div style="width: 24px; height: 24px; border-radius: 50%; background: <?php echo $is_active ? '#16a34a' : '#fff'; ?>; border: 3px solid <?php echo $is_active ? '#16a34a' : '#f1f5f9'; ?>; margin: 0 auto; display: flex; align-items: center; justify-content: center; color: white; font-size: 10px;">
                    <?php if($is_active) echo '✓'; ?>
                </div>
                <p style="font-size: 8px; font-weight: 800; margin-top: 8px; color: <?php echo $is_current ? '#16a34a' : '#94a3b8'; ?>; text-transform: uppercase;">
                    <?php echo $step; ?>
                </p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <div style="margin-top: 25px; display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div style="background: #ffffff; padding: 25px; border-radius: 24px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;">
            <span style="font-size: 30px;">🛍️</span>
            <h2 style="margin: 5px 0 0; font-size: 28px; color: #0f172a;"><?php echo $total_orders; ?></h2>
            <p style="margin: 0; font-size: 11px; color: #94a3b8; font-weight: 800;">TOTAL ORDERS</p>
        </div>
        <div style="background: #ffffff; padding: 25px; border-radius: 24px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;">
            <span style="font-size: 30px;">⭐</span>
            <h2 style="margin: 5px 0 0; font-size: 28px; color: #10b981;">Premium</h2>
            <p style="margin: 0; font-size: 11px; color: #94a3b8; font-weight: 800;">MEMBERSHIP</p>
        </div>
    </div>

    <div style="margin-top: 30px; background: white; border-radius: 30px; padding: 30px; border: 1px solid #f1f5f9;">
        <h3 style="margin-bottom: 25px; font-weight: 800;">👤 Account Details</h3>
        <div style="display: grid; gap: 15px;">
            <div style="padding: 15px; background: #f8fafc; border-radius: 15px;">
                <small style="color:#94a3b8; font-weight:800; font-size: 10px;">REGISTERED PHONE</small>
                <p style="margin:0; font-weight:600;"><?php echo htmlspecialchars($c_display_phone); ?></p>
            </div>
            <div style="padding: 15px; background: #f8fafc; border-radius: 15px;">
                <small style="color:#94a3b8; font-weight:800; font-size: 10px;">EMAIL ADDRESS</small>
                <p style="margin:0; font-weight:600;"><?php echo htmlspecialchars($user['email'] ?? 'Not Set'); ?></p>
            </div>
        </div>
    </div>

    <div style="margin-top: 30px;">
        <a href="my_orders.php" style="display: block; background: #0f172a; color: white; padding: 20px; border-radius: 20px; text-decoration: none; font-weight: 700; text-align: center; margin-bottom: 15px; box-shadow: 0 10px 20px rgba(15, 23, 42, 0.1);">
            📜 View All Orders History
        </a>
        <a href="auth_logic.php?action=logout" style="display: block; text-align: center; color: #ef4444; font-weight: 700; text-decoration: none; font-size: 14px;">Logout from Device</a>
    </div>

</div>
<?php include('footer.php'); ?>