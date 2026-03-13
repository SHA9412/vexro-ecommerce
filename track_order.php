<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('header.php'); 
require_once('db.php');

$order_details = null;
$error = "";

if (isset($_POST['track_now'])) {
    $search_input = trim($_POST['search_input']);
    if (!empty($search_input)) {
        $clean_id = preg_replace('/[^0-9]/', '', $search_input);
        // Teeno sources se search karega: ID, Phone, Email
        $sql = "SELECT * FROM orders WHERE id = ? OR customer_phone = ? OR customer_email = ? ORDER BY id DESC LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$clean_id, $search_input, $search_input]);
        $order_details = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order_details) { $error = "Afsos! Is Detail se koi Order nahi mila."; }
    } else { $error = "Kripya detail darj karein."; }
}

// ✅ WELCOME MESSAGE LOGIC (Sirf ek baar session mein dikhega)
$show_welcome = false;
if(!isset($_SESSION['welcome_seen'])) {
    $show_welcome = true;
    $_SESSION['welcome_seen'] = true;
}
?>

<div style="background: #0f172a; color: white; padding: 10px 0; position: sticky; top: 0; z-index: 999; overflow: hidden; white-space: nowrap; font-family: 'Inter', sans-serif; font-size: 12px; font-weight: 600; border-bottom: 2px solid #2563eb;">
    <div style="display: inline-block; animation: marquee 20s linear infinite; padding-left: 100%;">
        🚀 VEXRO Update: All orders before 2 PM are shipped same day! | 📦 Track your delivery status live below | 🔥 New collection is live! | 💬 Contact WhatsApp support 24/7.
    </div>
</div>

<style>
@keyframes marquee { 0% { transform: translate(0, 0); } 100% { transform: translate(-100%, 0); } }
@keyframes pulse { 0% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.5); opacity: 0.5; } 100% { transform: scale(1); opacity: 1; } }
</style>

<?php if($show_welcome): ?>
<div id="welcomeModal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); display: flex; align-items: center; justify-content: center; z-index: 10000; backdrop-filter: blur(8px);">
    <div style="background: white; padding: 40px; border-radius: 30px; text-align: center; max-width: 350px; position: relative; border: 4px solid #2563eb; margin: 20px;">
        <div style="font-size: 50px; margin-bottom: 15px;">📦</div>
        <h2 style="margin: 0; color: #0f172a; font-weight: 900;">Welcome, Vexro User!</h2>
        <p style="color: #64748b; font-size: 14px; margin-top: 10px;">Apne order ki live status jaanne ke liye ID ya Phone taiyar rakhein.</p>
        <button onclick="closeModal()" style="background: #2563eb; color: white; padding: 15px; border: none; border-radius: 15px; font-weight: 800; cursor: pointer; margin-top: 20px; width: 100%;">CHALU KAREIN</button>
    </div>
</div>
<script>function closeModal() { document.getElementById('welcomeModal').style.display = 'none'; }</script>
<?php endif; ?>

<div style="max-width: 500px; margin: 30px auto; padding: 15px; font-family: 'Inter', sans-serif;">
    <div style="background: white; padding: 30px; border-radius: 35px; border: 1px solid #f1f5f9; box-shadow: 0 10px 40px rgba(0,0,0,0.05);">
        
        <div style="text-align: center; margin-bottom: 30px;">
            <span style="background: #eff6ff; color: #2563eb; padding: 6px 12px; border-radius: 8px; font-size: 10px; font-weight: 900;">VEXRO TRACKING</span>
            <h1 style="color: #0f172a; font-weight: 900; margin-top: 10px; font-size: 24px;">Track My Order</h1>
        </div>

        <form method="POST">
            <input type="text" name="search_input" required placeholder="Order ID / Phone / Email" 
                   style="width: 100%; padding: 18px; border-radius: 18px; border: 2px solid #e2e8f0; outline: none; font-size: 15px; box-sizing: border-box; margin-bottom: 15px;">
            <button type="submit" name="track_now" 
                    style="width: 100%; background: #0f172a; color: white; padding: 18px; border: none; border-radius: 18px; font-weight: 800; font-size: 16px; cursor: pointer;">
                SEARCH ORDER 🔍
            </button>
        </form>

        <?php if($error): ?>
            <div style="margin-top: 20px; background: #fef2f2; color: #991b1b; padding: 12px; border-radius: 15px; text-align: center; font-weight: 700; font-size: 13px; border: 1px solid #fee2e2;">
                ❌ <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if($order_details): ?>
            <div style="margin-top: 30px; padding: 25px; background: #f8fafc; border-radius: 30px; border: 1px solid #e2e8f0;">
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px;">
                    <div>
                        <small style="color: #94a3b8; font-weight: 800; font-size: 9px; text-transform: uppercase;">Package ID</small>
                        <h4 style="margin: 0; color: #0f172a; font-weight: 900;">#ORD-<?php echo $order_details['id']; ?></h4>
                    </div>
                    <span style="background: #16a34a; color: white; padding: 5px 12px; border-radius: 10px; font-size: 10px; font-weight: 900; text-transform: uppercase;">
                        <?php echo $order_details['order_status'] ?? 'Pending'; ?>
                    </span>
                </div>

                <?php 
                $status_steps = [
                    ["label" => "Pending", "icon" => "📝"],
                    ["label" => "Confirmed", "icon" => "📋"],
                    ["label" => "Processing", "icon" => "⚙️"],
                    ["label" => "Packing", "icon" => "📦"],
                    ["label" => "Shipped", "icon" => "🚚"],
                    ["label" => "Delivered", "icon" => "✅"]
                ];
                $current_idx = array_search($order_details['order_status'] ?? 'Pending', array_column($status_steps, 'label'));
                if($current_idx === false) $current_idx = 0;
                ?>

                <div style="position: relative; padding-left: 40px; margin-bottom: 25px;">
                    <div style="position: absolute; left: 16px; top: 10px; bottom: 10px; width: 3px; background: #e2e8f0; border-radius: 10px; z-index: 1;"></div>
                    <div style="position: absolute; left: 16px; top: 10px; height: <?php echo ($current_idx / 5) * 100; ?>%; width: 3px; background: #16a34a; border-radius: 10px; z-index: 2; transition: 1.5s ease;"></div>

                    <?php foreach($status_steps as $idx => $step): 
                        $is_active = ($idx <= $current_idx);
                        $is_current = ($idx == $current_idx);
                    ?>
                    <div style="position: relative; margin-bottom: 25px;">
                        <div style="position: absolute; left: -36px; top: 0; width: 28px; height: 28px; background: <?php echo $is_active ? '#16a34a' : '#fff'; ?>; border: 3px solid <?php echo $is_active ? '#16a34a' : '#e2e8f0'; ?>; border-radius: 50%; z-index: 3; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                            <?php echo $step['icon']; ?>
                        </div>
                        <div style="padding-top: 3px;">
                            <h5 style="margin: 0; font-size: 14px; font-weight: 800; color: <?php echo $is_active ? '#0f172a' : '#94a3b8'; ?>;">
                                <?php echo $step['label']; ?>
                                <?php if($is_current): ?>
                                    <span style="display:inline-block; width:8px; height:8px; background:#16a34a; border-radius:50%; margin-left:8px; animation: pulse 1s infinite;"></span>
                                <?php endif; ?>
                            </h5>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div style="background: white; padding: 20px; border-radius: 20px; border: 1px solid #f1f5f9;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <div>
                            <small style="color:#94a3b8; font-weight:800; font-size:9px;">DATE</small>
                            <p style="margin:0; font-weight:700; font-size:12px;"><?php echo date('d M, Y', strtotime($order_details['order_date'] ?? 'now')); ?></p>
                        </div>
                        <div style="text-align: right;">
                            <small style="color:#94a3b8; font-weight:800; font-size:9px;">PAYMENT</small>
                            <p style="margin:0; font-weight:700; font-size:12px;"><?php echo strtoupper($order_details['payment_method'] ?? 'COD'); ?></p>
                        </div>
                    </div>
                    <div style="border-top: 1px dashed #e2e8f0; padding-top: 10px; text-align: center;">
                        <small style="color:#94a3b8; font-weight:800; font-size:9px;">BILL AMOUNT</small>
                        <h2 style="margin:0; color:#16a34a; font-weight:900; font-size:24px;">₹<?php 
                            // 🔍 Sabhi sambhav columns ko check karega (Smart Detection)
                            $val = $order_details['total_price'] ?? 
                                   $order_details['amount'] ?? 
                                   $order_details['price'] ?? 
                                   $order_details['total'] ?? 
                                   $order_details['total_amount'] ?? 
                                   0;
                            echo number_format((float)$val, 2); 
                        ?></h2>
                    </div>
                </div>
                
                <a href="https://wa.me/917300645000?text=Help with Order #ORD-<?php echo $order_details['id']; ?>" 
                   target="_blank"
                   style="display: block; text-align: center; margin-top: 20px; background: #25d366; color: white; padding: 15px; border-radius: 15px; text-decoration: none; font-weight: 800; font-size: 14px;">
                   CONNECT ON WHATSAPP
                </a>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include('footer.php'); ?>