<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if(!isset($_SESSION['customer_id'])) { header("Location: login.php"); exit(); }
include('header.php'); 
require_once('db.php');

// 🔑 STEP 1: Login User ki ID aur Session Data nikalna
$c_id = $_SESSION['customer_id'];
$u_name = $_SESSION['customer_name'] ?? 'Customer'; 

$orders = [];
try {
    // 🔥 FIX: Ab hum phone number ke bajaye customer_id se orders fetch kar rahe hain
    // Taaki checkout mein number badalne par bhi order history na tute
    $stmt = $conn->prepare("SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC");
    $stmt->execute([$c_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) { 
    $orders = []; 
}

function getActiveStep($status) {
    $status = strtolower(trim($status));
    $map = [
        'order received'    => 1,
        'order confirmed'   => 2,
        'processing'        => 3,
        'quality check'     => 4,
        'packing'           => 5,
        'shipped'           => 6,
        'out for delivery'  => 7,
        'delivered'         => 8,
        'return / exchange' => 9,
        'cancelled'         => -1
    ];
    return $map[$status] ?? 1;
}
?>

<div style="max-width: 800px; margin: 20px auto; padding: 0 20px; font-family: 'Inter', sans-serif;">
    
    <div style="background: #0f172a; color: white; padding: 10px; border-radius: 12px; margin-bottom: 20px; overflow: hidden; position: relative; display: flex; align-items: center;">
        <span style="background: #ef4444; padding: 2px 8px; border-radius: 4px; font-size: 10px; font-weight: 900; margin-right: 10px; z-index: 10;">UPDATE</span>
        <marquee behavior="scroll" direction="left" style="font-size: 13px; font-weight: 500;">
            🚀 Welcome to Vexro! Check your live order status below. • For any support, WhatsApp us. • Stay tuned for new collection updates!
        </marquee>
    </div>

    <div style="background: linear-gradient(to right, #2563eb, #3b82f6); padding: 30px; border-radius: 25px; margin-bottom: 30px; color: white; position: relative; overflow: hidden; box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);">
        <div style="position: relative; z-index: 2;">
            <h1 style="margin: 0; font-size: 24px; font-weight: 800;">Hi, <?php echo htmlspecialchars($u_name); ?>! 👋</h1>
            <p style="margin: 5px 0 0; opacity: 0.9; font-size: 14px;">Keep track of your latest styles and deliveries here.</p>
        </div>
        <div style="position: absolute; right: -20px; top: -20px; font-size: 100px; opacity: 0.1; transform: rotate(-15deg);">🛍️</div>
    </div>

    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px;">
        <h2 style="font-weight: 800; margin: 0; color: #0f172a; font-size: 20px;">Your History</h2>
        <span style="background: #eff6ff; color: #2563eb; padding: 5px 15px; border-radius: 50px; font-size: 13px; font-weight: 700;">Orders: <?php echo count($orders); ?></span>
    </div>

    <?php if(count($orders) > 0): ?>
        <?php foreach($orders as $order): 
            $current_status_raw = $order['order_status'];
            $active_step = getActiveStep($current_status_raw);
            $tracking_id = $order['tracking_id'] ?? '';
            $carrier = $order['carrier_name'] ?? '';
        ?>
            <div style="background: white; padding: 25px; border-radius: 30px; border: 1px solid #f1f5f9; margin-bottom: 35px; box-shadow: 0 15px 35px rgba(0,0,0,0.03);">
                
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 25px; border-bottom: 1px dashed #f1f5f9; padding-bottom: 15px;">
                    <div>
                        <span style="font-size: 11px; color: #94a3b8; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">Order ID: #<?php echo $order['id']; ?></span>
                        <h4 style="margin: 5px 0; font-size: 22px; color: #0f172a; font-weight: 900;">₹<?php echo number_format($order['total_amount'], 2); ?></h4>
                        <p style="margin:0; font-size: 12px; color: #64748b; font-weight: 500; margin-bottom: 10px;">Placed on <?php echo date('d M Y', strtotime($order['order_date'])); ?></p>
                        
                        <a href="admin/generate_invoice.php?id=<?php echo $order['id']; ?>" target="_blank" style="background: #f1f5f9; color: #2563eb; padding: 8px 15px; border-radius: 10px; text-decoration: none; font-size: 11px; font-weight: 800; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #e2e8f0;">
                            <i class="fa-solid fa-file-pdf"></i> DOWNLOAD BILL
                        </a>
                    </div>
                    <div style="text-align:right;">
                        <span style="background: <?php echo ($active_step == -1) ? '#fee2e2' : '#f0fdf4'; ?>; color: <?php echo ($active_step == -1) ? '#b91c1c' : '#15803d'; ?>; padding: 8px 16px; border-radius: 14px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; border: 1px solid <?php echo ($active_step == -1) ? '#fecaca' : '#dcfce7'; ?>;">
                            <?php echo $current_status_raw; ?>
                        </span>
                    </div>
                </div>

                <?php if(!empty($tracking_id)): ?>
                <div style="background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); padding: 20px; border-radius: 20px; margin-bottom: 25px; border: 1px solid #bae6fd; display: flex; align-items: center; gap: 15px;">
                    <div style="font-size: 30px;">🚚</div>
                    <div style="flex-grow: 1;">
                        <p style="margin: 0; font-size: 11px; color: #0369a1; font-weight: 800; text-transform: uppercase;">Tracking Details</p>
                        <p style="margin: 2px 0; font-size: 15px; font-weight: 700; color: #0c4a6e;"><?php echo htmlspecialchars($carrier); ?>: <span style="color: #2563eb;"><?php echo htmlspecialchars($tracking_id); ?></span></p>
                    </div>
                    <a href="https://www.google.com/search?q=track+<?php echo urlencode($carrier . ' ' . $tracking_id); ?>" target="_blank" style="background: #0c4a6e; color: white; padding: 8px 15px; border-radius: 10px; text-decoration: none; font-size: 12px; font-weight: 700; box-shadow: 0 4px 10px rgba(12, 74, 110, 0.2);">Track ↗</a>
                </div>
                <?php endif; ?>

                <?php if($active_step != -1): ?>
                <div style="position: relative; padding-left: 45px; margin-top: 10px;">
                    <div style="position: absolute; left: 15px; top: 10px; bottom: 10px; width: 4px; background: #f1f5f9; z-index: 1; border-radius: 10px;"></div>
                    
                    <?php 
                    $stages = [
                        1 => ['icon' => '📝', 'label' => 'Order Received'],
                        2 => ['icon' => '✅', 'label' => 'Order Confirmed'],
                        3 => ['icon' => '⚙️', 'label' => 'Processing'],
                        5 => ['icon' => '📦', 'label' => 'Packing'],
                        6 => ['icon' => '🚀', 'label' => 'Shipped'],
                        7 => ['icon' => '🛵', 'label' => 'Out for Delivery'],
                        8 => ['icon' => '🏠', 'label' => 'Delivered']
                    ];

                    foreach($stages as $num => $stage): 
                        $is_done = ($active_step >= $num);
                        $is_current = ($active_step == $num);
                    ?>
                        <div style="position: relative; margin-bottom: 22px; display: flex; align-items: center; gap: 15px;">
                            <div style="width: 34px; height: 34px; border-radius: 50%; background: <?php echo $is_done ? '#22c55e' : '#ffffff'; ?>; color: <?php echo $is_done ? 'white' : '#cbd5e1'; ?>; display: flex; align-items: center; justify-content: center; z-index: 3; border: <?php echo $is_done ? 'none' : '2px solid #f1f5f9'; ?>; box-shadow: <?php echo $is_done ? '0 5px 15px rgba(34, 197, 94, 0.3)' : 'none'; ?>; transition: 0.5s; font-size: 14px;">
                                <?php echo $is_done ? $stage['icon'] : '○'; ?>
                            </div>
                            <div>
                                <p style="margin:0; font-size: 14px; font-weight: <?php echo $is_current ? '800' : '600'; ?>; color: <?php echo $is_done ? '#0f172a' : '#94a3b8'; ?>;">
                                    <?php echo $stage['label']; ?>
                                    <?php if($is_current): ?>
                                        <span class="status-pulse">Active</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div style="background: #f8fafc; margin-top: 15px; padding: 15px; border-radius: 18px; text-align: center; border: 1px solid #edf2f7;">
                    <p style="margin: 0; font-size: 13px; color: #475569; font-weight: 600;">
                        <?php 
                            if($active_step <= 5) echo "✨ Hamara warehouse team aapka parcel pack kar raha hai.";
                            elseif($active_step == 6) echo "🚀 Aapka parcel courier partner ko de diya gaya hai.";
                            elseif($active_step == 7) echo "🛵 Taiyar ho jaiye! Parcel aaj aapke darwaze par hoga.";
                            elseif($active_step == 8) echo "🎉 Order deliver ho chuka hai. Shopping ke liye shukriya!";
                        ?>
                    </p>
                </div>

                <?php else: ?>
                    <div style="background: #fff1f2; padding: 20px; border-radius: 20px; text-align: center; border: 1px dashed #fda4af;">
                        <p style="margin: 0; color: #9f1239; font-weight: 800; font-size: 15px;">❌ THIS ORDER WAS CANCELLED</p>
                        <p style="margin: 5px 0 0; font-size: 12px; color: #e11d48;">Refund will be processed as per policy.</p>
                    </div>
                <?php endif; ?>

            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div style="text-align: center; padding: 80px 20px; background: white; border-radius: 40px; border: 2px dashed #e2e8f0;">
            <div style="font-size: 60px; margin-bottom: 20px;">🛍️</div>
            <h3 style="margin:0; color: #0f172a;">No Orders Yet</h3>
            <p style="color: #64748b; margin-bottom: 25px;">Aapne abhi tak koi order nahi kiya hai.</p>
            <a href="index.php" style="background: #2563eb; color: white; padding: 12px 30px; border-radius: 15px; font-weight: 700; text-decoration: none; display: inline-block;">Start Shopping</a>
        </div>
    <?php endif; ?>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
.status-pulse {
    font-size: 9px; 
    background: #22c55e; 
    color: white; 
    padding: 3px 10px; 
    border-radius: 50px; 
    margin-left: 10px; 
    text-transform: uppercase;
    font-weight: 900;
    letter-spacing: 0.5px;
    animation: shadow-pulse 1.5s infinite;
}
@keyframes shadow-pulse {
    0% { box-shadow: 0 0 0 0px rgba(34, 197, 94, 0.4); }
    100% { box-shadow: 0 0 0 10px rgba(34, 197, 94, 0); }
}
</style>

<?php include('footer.php'); ?>
