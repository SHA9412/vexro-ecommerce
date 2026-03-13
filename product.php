<?php
// --- 🛠️ MASTER SHIELD & SESSION ---
ob_start(); 
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once('db.php');
if (file_exists('seo_helper.php')) { include_once('seo_helper.php'); }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id == 0) { header("Location: index.php"); exit(); }

if(!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) { $_SESSION['cart'] = array(); }

// 🛒 --- DIRECT ADD TO CART LOGIC ---
if(isset($_GET['action']) && $_GET['action'] == 'add_to_cart') {
    $size = isset($_GET['size']) ? htmlspecialchars($_GET['size']) : 'M';
    if(isset($_SESSION['cart'][$id])) {
        if(is_array($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] += 1;
            $_SESSION['cart'][$id]['size'] = $size;
        } else {
            $old_qty = (int)$_SESSION['cart'][$id];
            $_SESSION['cart'][$id] = array('qty' => $old_qty + 1, 'size' => $size);
        }
    } else {
        $_SESSION['cart'][$id] = array('qty' => 1, 'size' => $size);
    }
    
    $redirect = (isset($_GET['redirect']) && $_GET['redirect'] == 'checkout') ? "checkout.php" : "product.php?id=$id&status=added";
    header("Location: $redirect");
    exit();
}

// ✍️ --- SUBMIT REVIEW LOGIC (NEW: SAVES AS PENDING) ---
$review_msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    $user_name = htmlspecialchars($_POST['customer_name'] ?? 'Guest');
    $rating = (int)($_POST['rating'] ?? 5);
    $comment = htmlspecialchars($_POST['review_text'] ?? '');
    try {
        // ✅ Status ko 'Pending' rakha hai taaki bina approval ke na dikhe
        $stmt_rev = $conn->prepare("INSERT INTO product_reviews (product_id, customer_name, rating, review_text, status) VALUES (?, ?, ?, ?, 'Pending')");
        if($stmt_rev->execute([$id, $user_name, $rating, $comment])) {
            $review_msg = "✅ Review submitted! It will appear after Admin approval.";
        }
    } catch (Exception $e) { $review_msg = "❌ Error: Could not submit review."; }
}

// --- DATA FETCH ---
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$p) { die("Product Not Found!"); }

// Size Chart Logic
$size_chart_img = null;
$cat_val = $p['category_name'] ?? $p['category_id'] ?? $p['category'] ?? null;
if ($cat_val) {
    try {
        $cat_stmt = $conn->prepare("SELECT size_chart_image FROM categories WHERE category_name = ? OR id = ? LIMIT 1");
        $cat_stmt->execute([$cat_val, $cat_val]);
        $cat_data = $cat_stmt->fetch(PDO::FETCH_ASSOC);
        $size_chart_img = $cat_data['size_chart_image'] ?? null;
    } catch (Exception $e) { }
}

// Coupons
$coupons = array();
try { $coupons = $conn->query("SELECT * FROM coupons WHERE status = 'Active'")->fetchAll(PDO::FETCH_ASSOC); } catch (Exception $e) { }

// ✅ FETCH ONLY 'APPROVED' REVIEWS FROM DATABASE
$approved_revs = array();
try {
    $rev_fetch = $conn->prepare("SELECT * FROM product_reviews WHERE product_id = ? AND status = 'Approved' ORDER BY id DESC");
    $rev_fetch->execute([$id]);
    $approved_revs = $rev_fetch->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) { }

$cart_count = 0;
if(!empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) { $cart_count += (is_array($item)) ? (int)($item['qty'] ?? 1) : 1; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo htmlspecialchars($p['product_name'] ?? 'Product'); ?> - VEXRO</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        :root { --amz-blue: #000; --orange: #fb641b; --gold: #f59e0b; --bg: #f8f9fa; }
        body { font-family: 'Inter', sans-serif; margin: 0; background: var(--bg); color: #111; overflow-x: hidden; padding-bottom: 80px; }
        .header { background: #000; color: #fff; padding: 12px 15px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 2000; }
        .header-content { max-width: 1200px; width: 100%; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .logo-text { font-weight: 900; letter-spacing: 2px; font-size: 20px; }
        .page-container { max-width: 1200px; margin: 20px auto; padding: 0 15px; }
        .product-flex { display: flex; flex-direction: column; background: #fff; border-radius: 15px; overflow: hidden; }
        .img-viewer { background: #f4f5f7; text-align: center; padding: 20px; flex: 1; }
        .img-viewer img { max-width: 100%; max-height: 500px; object-fit: contain; }
        .details-col { padding: 20px; flex: 1; }
        .curr-price { font-size: 32px; font-weight: 800; color: #b12704; }
        .old-price { font-size: 18px; text-decoration: line-through; color: #888; margin-left: 10px; }
        .shipping-tag { font-size: 14px; font-weight: 800; margin: 10px 0; color: <?php echo (($p['shipping_charge'] ?? 0) > 0 ? '#b12704' : '#007600'); ?>; }

        .coupon-slider { display: flex; gap: 12px; overflow-x: auto; margin: 15px 0; scrollbar-width: none; }
        .coupon-card { min-width: 250px; background: #111; color: #fff; padding: 15px; border-radius: 12px; border: 1px dashed var(--orange); }
        .coupon-code { background: #fff; color: #000; padding: 3px 10px; border-radius: 5px; font-weight: 900; display: inline-block; margin-top: 5px; font-size: 12px; }

        .size-header-box { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .size-guide-btn { color: #e77600; font-size: 13px; font-weight: 800; cursor: pointer; text-decoration: underline; }
        .size-btn { width: 45px; height: 45px; border: 1px solid #ccc; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; cursor: pointer; margin-right: 10px; }
        .size-btn.active { border: 2px solid #e77600; background: #fef8f2; color: #e77600; transform: scale(1.1); }
        
        .review-form-box { background: #fff; padding: 25px; border-radius: 15px; border: 1px solid #eee; margin-top: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .review-form-box input, .review-form-box textarea, .review-form-box select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; margin-bottom: 15px; outline: none; font-size: 14px; }

        .review-card { background: #fff; border: 1px solid #eee; padding: 20px; border-radius: 15px; height: 100%; display: flex; flex-direction: column; box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
        .star-active { color: #f1c40f; font-size: 12px; }

        .acc-wrapper { border: 1px solid #e0e0e0; border-radius: 12px; margin: 25px 0; overflow: hidden; background: #fdfdfd; }
        .acc-item { border-bottom: 1px solid #eee; }
        .acc-header { padding: 15px; font-size: 14px; font-weight: 700; cursor: pointer; display: flex; justify-content: space-between; color: #444; }
        .acc-content { max-height: 0; overflow: hidden; transition: 0.3s ease-out; padding: 0 15px; font-size: 13px; color: #666; line-height: 1.6; }
        .acc-item.active .acc-content { max-height: 800px; padding-bottom: 15px; }

        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 10000; justify-content: center; align-items: center; padding: 20px; }
        .modal-box { background: #fff; border-radius: 15px; padding: 25px; width: 100%; max-width: 450px; position: relative; text-align: center; }
        .close-modal { position: absolute; top: 10px; right: 15px; font-size: 28px; cursor: pointer; }
        .modal-img { max-width: 100%; height: auto; border-radius: 8px; }

        .desktop-btns { display: none; gap: 15px; margin-top: 25px; }
        .sticky-bar { position: fixed; bottom: 0; left: 0; width: 100%; background: #fff; padding: 12px 15px; display: flex; gap: 10px; box-shadow: 0 -5px 20px rgba(0,0,0,0.1); z-index: 1000; }
        .btn { flex: 1; padding: 15px; border-radius: 10px; font-weight: 800; border: none; cursor: pointer; font-size: 15px; text-transform: uppercase; }
        .btn-cart { background: #ffd814; color: #000; border: 1px solid #fcd200; }
        .btn-buy { background: #ffa41c; color: #000; border: 1px solid #ff8f00; }

        @media (min-width: 992px) {
            .product-flex { flex-direction: row; }
            .details-col { padding: 40px; }
            .desktop-btns { display: flex; }
            .sticky-bar { display: none; }
        }
        #addedToast { visibility: hidden; min-width: 250px; background-color: #1a1a1a; color: #fff; text-align: center; border-radius: 50px; padding: 16px; position: fixed; z-index: 10001; left: 50%; bottom: 100px; transform: translateX(-50%); font-weight: bold; }
        #addedToast.show { visibility: visible; animation: fadein 0.5s; }
    </style>
</head>
<body>

<div id="addedToast">Added to Bucket Successfully! 🛒</div>

<header class="header">
    <div class="header-content">
        <a href="index.php" style="color:#fff;"><i class="fa fa-arrow-left fa-lg"></i></a>
        <span class="logo-text">VEXRO</span>
        <a href="cart.php" style="color:#fff; position:relative;">
            <i class="fa-solid fa-cart-shopping fa-lg"></i>
            <span style="position:absolute; top:-12px; right:-10px; background:#f08804; border-radius:50%; padding:2px 6px; font-size:10px; font-weight:900; border:1px solid #000;"><?php echo $cart_count; ?></span>
        </a>
    </div>
</header>

<div class="page-container">
    <div class="product-flex">
        <div class="img-viewer"><img src="uploads/<?php echo htmlspecialchars($p['main_image'] ?? ''); ?>"></div>
        <div class="details-col">
            <h1 style="font-size:24px; margin:0 0 10px 0; line-height:1.4;"><?php echo htmlspecialchars($p['product_name'] ?? ''); ?></h1>
            <div class="price-box">
                <span class="curr-price">₹<?php echo $p['selling_price'] ?? '0'; ?></span>
                <span class="old-price">₹<?php echo $p['mrp'] ?? '0'; ?></span>
            </div>
            
            <div class="shipping-tag"><i class="fa-solid fa-truck-fast"></i> <?php echo (($p['shipping_charge'] ?? 0) > 0 ? "+ ₹".$p['shipping_charge']." Delivery" : "FREE Delivery"); ?></div>

            <?php if(!empty($coupons)): ?>
            <div class="coupon-slider">
                <?php foreach($coupons as $cp): ?>
                <div class="coupon-card">
                    <div style="font-size:10px; font-weight:800; color:var(--orange);">VEXRO SPECIAL</div>
                    <span class="coupon-code"><?php echo htmlspecialchars($cp['coupon_code']); ?></span>
                    <div style="font-size:11px; margin-top:8px;">Valid on this product!</div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div style="margin:25px 0;">
                <div class="size-header-box">
                    <p style="font-weight:900; font-size:14px; margin:0;">SELECT SIZE</p>
                    <?php if($size_chart_img): ?>
                        <span class="size-guide-btn" onclick="openSizeModal()"><i class="fa-solid fa-ruler"></i> Measurement Chart</span>
                    <?php endif; ?>
                </div>
                <?php foreach(['S', 'M', 'L', 'XL', 'XXL'] as $sz): ?>
                    <div class="size-btn" onclick="selectSize('<?php echo $sz; ?>', this)"><?php echo $sz; ?></div>
                <?php endforeach; ?>
                <input type="hidden" id="selectedSize" value="">
            </div>

            <div class="desktop-btns">
                <button onclick="handleAction('cart')" class="btn btn-cart">Add to Bag</button>
                <button onclick="handleAction('buy')" class="btn btn-buy">Buy Now</button>
            </div>

            <div class="acc-wrapper">
                <div class="acc-item active">
                    <div class="acc-header" onclick="toggleAcc(this)">Fabric & Quality <i class="fa fa-chevron-down"></i></div>
                    <div class="acc-content"><p><?php echo nl2br(htmlspecialchars($p['full_description'] ?? '')); ?></p></div>
                </div>
            </div>
        </div>
    </div>

    <div class="review-form-box">
        <h4 style="font-weight:900; margin-bottom:15px;"><i class="fa-solid fa-pen-nib"></i> Write Your Review</h4>
        <?php if($review_msg): ?><div style="color:#2e7d32; font-weight:700; background:#e8f5e9; padding:10px; border-radius:8px; margin-bottom:15px;"><?php echo $review_msg; ?></div><?php endif; ?>
        
        <form method="POST">
            <div style="display:flex; gap:10px;">
                <input type="text" name="customer_name" placeholder="Your Name" style="flex:2;" required>
                <select name="rating" style="flex:1;">
                    <option value="5">⭐⭐⭐⭐⭐</option>
                    <option value="4">⭐⭐⭐⭐</option>
                    <option value="3">⭐⭐⭐</option>
                </select>
            </div>
            <textarea name="review_text" rows="3" placeholder="Tell us about the fabric quality and fit..." required></textarea>
            <button type="submit" name="submit_review" class="btn btn-dark w-100 text-white py-2" style="border-radius:10px; font-weight:800;">SUBMIT REVIEW</button>
        </form>
    </div>

    <div style="margin-top:40px;">
        <h3 style="font-weight:900; margin-bottom:20px;">Customer Feedback (<?php echo count($approved_revs); ?>)</h3>
        
        <?php if(!empty($approved_revs)): ?>
        <div class="swiper swiper-reviews">
            <div class="swiper-wrapper">
                <?php foreach($approved_revs as $rev): ?>
                    <div class="swiper-slide">
                        <div class="review-card">
                            <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                                <div style="width:40px; height:40px; background:#111; color:#fff; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:16px;">
                                    <?php echo strtoupper(($rev['customer_name'] ?? 'V')[0]); ?>
                                </div>
                                <div>
                                    <b style="font-size:14px; display:block;"><?php echo htmlspecialchars($rev['customer_name']); ?></b>
                                    <span style="color:#16a34a; font-size:10px; font-weight:800;"><i class="fa-solid fa-circle-check"></i> VERIFIED VEXRO CUSTOMER</span>
                                </div>
                            </div>
                            <div style="margin-bottom:8px;">
                                <?php for($i=1; $i<=5; $i++) echo '<i class="fa-solid fa-star '.($i <= $rev['rating'] ? 'star-active' : 'text-muted').'"></i>'; ?>
                            </div>
                            <p style="font-size:13px; color:#444; margin:0; font-style: italic;">"<?php echo htmlspecialchars($rev['review_text'] ?? ''); ?>"</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
        <?php else: ?>
        <div style="padding:30px; background:#fff; border-radius:15px; border:1px solid #eee; text-align:center;">
            <p style="color:#888; margin:0;">No verified reviews yet. Be the first to review!</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="sticky-bar">
    <button onclick="handleAction('cart')" class="btn btn-cart">Add to Bag</button>
    <button onclick="handleAction('buy')" class="btn btn-buy">Buy Now</button>
</div>

<?php if($size_chart_img): ?>
<div class="modal-overlay" id="sizeModal" onclick="closeSizeModal()">
    <div class="modal-box" onclick="event.stopPropagation()">
        <span class="close-modal" onclick="closeSizeModal()">&times;</span>
        <h3 style="margin-bottom:15px; font-weight:900;">Size & Measurement Chart</h3>
        <img src="uploads/<?php echo htmlspecialchars($size_chart_img); ?>" class="modal-img">
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
    function toggleAcc(el) { el.parentElement.classList.toggle('active'); }
    function selectSize(sz, el) {
        document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
        el.classList.add('active');
        document.getElementById('selectedSize').value = sz;
    }
    function handleAction(type) {
        const size = document.getElementById('selectedSize').value;
        if(!size) { alert("⚠️ Please select your Size first!"); return; }
        let url = "product.php?id=<?php echo $id; ?>&action=add_to_cart&size=" + size;
        if(type === 'buy') url += "&redirect=checkout";
        window.location.href = url;
    }
    
    // Slider Initialization
    var swiper = new Swiper(".swiper-reviews", {
        slidesPerView: 1.1,
        spaceBetween: 15,
        pagination: { el: ".swiper-pagination", clickable: true },
        breakpoints: {
            992: { slidesPerView: 3, spaceBetween: 20 }
        }
    });

    function openSizeModal() { document.getElementById('sizeModal').style.display = 'flex'; document.body.style.overflow = 'hidden'; }
    function closeSizeModal() { document.getElementById('sizeModal').style.display = 'none'; document.body.style.overflow = 'auto'; }

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('status') === 'added') {
        const toast = document.getElementById("addedToast");
        toast.className = "show";
        setTimeout(function(){ toast.className = toast.className.replace("show", ""); }, 3500);
    }
</script>
</body>
</html>