<?php
ini_set('display_errors', 0);
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('db.php');

// ✅ 1. CART COUNT FIX (Original preserved)
if (isset($_GET['action']) && $_GET['action'] == 'add') {
    $pid = (int)$_GET['id'];
    if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
    if (isset($_SESSION['cart'][$pid])) {
        if(is_array($_SESSION['cart'][$pid])) { $_SESSION['cart'][$pid]['qty']++; } 
        else { $_SESSION['cart'][$pid] = ['qty' => (int)$_SESSION['cart'][$pid] + 1, 'size' => 'M']; }
    } else { $_SESSION['cart'][$pid] = ['qty' => 1, 'size' => 'M']; }
    header("Location: index.php?status=success"); 
    exit();
}

$cart_count = 0;
if(!empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $qty = is_array($item) ? (int)($item['qty'] ?? 1) : (int)$item;
        $cart_count += $qty;
    }
}

// ✅ 2. CLICK TRACKER LOGIC
if(isset($_GET['track_id']) && isset($_GET['url'])) {
    $tid = (int)$_GET['track_id'];
    $conn->prepare("UPDATE gallery_settings SET click_count = click_count + 1 WHERE id = ?")->execute([$tid]);
    header("Location: " . $_GET['url']); exit();
}

// ✅ 3. DATA FETCH (Original preserved)
try {
    $featured = $conn->query("SELECT * FROM products WHERE status='Active' ORDER BY id DESC LIMIT 150")->fetchAll(PDO::FETCH_ASSOC);
    $categories = $conn->query("SELECT * FROM categories LIMIT 15")->fetchAll(PDO::FETCH_ASSOC);
    $banners = $conn->query("SELECT * FROM banners WHERE status='Active' ORDER BY id DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    $site_pages = $conn->query("SELECT * FROM site_pages LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
    $db_popups = $conn->query("SELECT s.customer_name, s.city, p.product_name, p.main_image FROM sales_popups s JOIN products p ON s.product_id = p.id WHERE s.status='Active'")->fetchAll(PDO::FETCH_ASSOC);
    $gallery_photos = $conn->query("SELECT * FROM gallery_settings WHERE status='ON' ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) { $featured = $categories = $banners = $site_pages = $gallery_photos = []; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>VEXRO | Premium Store</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* ⚠️ AAPKA ORIGINAL CSS */
        :root { --amz-navy: #131921; --amz-blue: #232f3e; --amz-orange: #febd69; --bg: #f1f3f6; }
        body { background: var(--bg); font-family: Roboto, Arial, sans-serif; margin: 0; padding-bottom: 70px; }
        .news-ticker { background: #000; color: #fff; font-size: 11px; padding: 8px 0; overflow: hidden; white-space: nowrap; font-weight: 700; border-bottom: 1px solid var(--amz-orange); }
        .ticker-content { display: inline-block; animation: ticker 25s linear infinite; }
        @keyframes ticker { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }
        .header-main { background: var(--amz-navy); padding: 12px 15px; position: sticky; top: 0; z-index: 5000; }
        .search-box { background: #fff; display: flex; border-radius: 8px; overflow: hidden; height: 40px; margin-top: 8px; }
        .search-box input { flex: 1; border: none; padding: 0 12px; outline: none; }
        .search-box button { background: var(--amz-orange); border: none; width: 45px; }
        #vexroSidebar { height: 100%; width: 0; position: fixed; z-index: 9999; top: 0; left: 0; background: #fff; transition: 0.3s; overflow-x: hidden; box-shadow: 5px 0 15px rgba(0,0,0,0.3); }
        .sidebar-head { background: var(--amz-navy); color: #fff; padding: 20px; font-weight: 700; display: flex; justify-content: space-between; align-items: center; }
        .sidebar-links a { padding: 15px 20px; text-decoration: none; font-size: 15px; color: #111; display: block; border-bottom: 1px solid #f1f1f1; font-weight: 500; }
        .overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 9998; }
        .amz-cat-strip { background: var(--amz-blue); overflow-x: auto; white-space: nowrap; padding: 12px 5px; display: flex; gap: 15px; border-bottom: 1px solid #3a4553; }
        .amz-cat-strip::-webkit-scrollbar { display: none; }
        .cat-bubble { text-align: center; text-decoration: none; color: #fff; font-size: 10px; min-width: 70px; display: flex; flex-direction: column; align-items: center; }
        .cat-bubble img { width: 55px; height: 55px; border-radius: 50%; border: 2px solid var(--amz-orange); margin-bottom: 5px; background: #fff; object-fit: contain; }
        .cat-bubble span { display: block; width: 100%; text-align: center; }
        .p-grid { display: grid; gap: 8px; padding: 8px; grid-template-columns: repeat(2, 1fr); }
        @media (min-width: 992px) { .p-grid { grid-template-columns: repeat(3, 1fr); padding: 20px 15%; gap: 20px; } }
        .amz-card { background: #fff; padding: 10px; border: 1px solid #ddd; border-radius: 4px; display: flex; flex-direction: column; position: relative; }
        .img-box img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .sold-timer { font-size: 11px; color: #cc0c39; font-weight: 700; margin-top: 5px; background: #fff0f0; padding: 4px; border-radius: 4px; text-align: center; }
        .view-tag { font-size: 10px; color: #555; background: #eee; padding: 2px 5px; border-radius: 3px; display: inline-block; margin-top: 5px; }
        .btn-atc { background: #ffd814; border: 1px solid #fcd200; border-radius: 8px; font-size: 12px; padding: 10px; margin-top: 10px; font-weight: 600; text-align: center; color: #000; cursor: pointer; border: none; width: 100%; text-decoration: none; display: block; }
        .btn-buy { background: #ffa41c; border: 1px solid #ff9900; border-radius: 8px; font-size: 12px; padding: 10px; margin-top: 5px; font-weight: 600; text-align: center; color: #000; text-decoration: none; display: block; }
        
        /* 🚀 MASTER SLIDER CSS */
        .v-slider-container { width: 100%; overflow: hidden; padding: 10px 0; background: #fff; }
        .v-slider-wrapper { display: flex; overflow-x: auto; gap: 12px; padding: 0 15px; scrollbar-width: none; }
        .v-slider-wrapper::-webkit-scrollbar { display: none; }
        .v-slider-item { min-width: 200px; position: relative; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .v-slider-img { width: 100%; aspect-ratio: 1/1.2; object-fit: cover; border:none; }
        .v-slider-overlay { position: absolute; bottom: 0; width: 100%; background: linear-gradient(transparent, rgba(0,0,0,0.8)); padding: 10px; text-align: center; }
        .v-slider-btn { background: #febd69; color: #111; padding: 5px 12px; border-radius: 20px; font-size: 10px; font-weight: 900; text-decoration: none; display: inline-block; animation: pulse 1.5s infinite; }
        @keyframes pulse { 0% { transform: scale(1); } 70% { transform: scale(1.05); } 100% { transform: scale(1); } }
        .v-slider-badge { position: absolute; top: 10px; right: 10px; background: #cc0c39; color: #fff; padding: 3px 8px; border-radius: 4px; font-size: 9px; font-weight: 900; z-index: 10; }

        /* ✨ NEW 2-COLUMN RESPONSIVE FOOTER */
        .main-footer { background: #131a22; color: #fff; padding: 40px 20px 110px; margin-top: 30px; border-top: 3px solid var(--amz-orange); }
        .footer-grid { display: grid; grid-template-columns: 1fr; gap: 30px; max-width: 1100px; margin: auto; }
        @media (min-width: 768px) { .footer-grid { grid-template-columns: 1fr 1fr; } }
        .footer-col h6 { color: var(--amz-orange); font-size: 14px; font-weight: 700; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px; }
        .footer-col a { color: #bdc3c7; text-decoration: none; display: block; margin-bottom: 12px; font-size: 13px; transition: 0.3s; }
        .footer-col a i { width: 20px; color: var(--amz-orange); }
        .footer-col a:hover { color: #fff; transform: translateX(5px); }

        .wa-float { position: fixed; bottom: 85px; right: 20px; background: #25d366; color: white; width: 55px; height: 55px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); z-index: 5000; text-decoration: none; }
        .bottom-nav { position: fixed; bottom: 0; width: 100%; background: #fff; display: flex; justify-content: space-around; padding: 12px 0; border-top: 1px solid #ddd; z-index: 4500; }
        
        .sales-popup { position: fixed; bottom: 85px; left: 15px; background: #fff; width: 190px; border-radius: 12px; padding: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); display: none; z-index: 9999; border: 1px solid #eee; animation: slideUp 0.5s ease-out; }
        @keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .popup-flex { display: flex; align-items: center; gap: 10px; }
        .popup-flex img { width: 45px; height: 45px; border-radius: 8px; object-fit: cover; flex-shrink: 0; }
        .popup-info { font-size: 9px; line-height: 1.3; color: #444; }
        .popup-info strong { display: block; color: #2ecc71; font-size: 10px; margin-bottom: 2px; }
    </style>
</head>
<body>

<div id="sidebarOverlay" class="overlay" onclick="toggleMenu()"></div>
<div id="vexroSidebar">
    <div class="sidebar-head"><span>VEXRO MENU</span><i class="fa-solid fa-xmark fs-4" onclick="toggleMenu()"></i></div>
    <div class="sidebar-links">
        <a href="index.php"><i class="fa-solid fa-house me-2"></i> Home</a>
        <a href="cart.php">My Bucket (<?php echo $cart_count; ?>)</a>
        <?php foreach($categories as $c): ?>
            <a href="category.php?id=<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['category_name']); ?></a>
        <?php endforeach; ?>
    </div>
</div>

<div class="news-ticker"><div class="ticker-content">🚚 FREE SHIPPING ALL OVER INDIA | 💵 CASH ON DELIVERY AVAILABLE | ⚡ HELP: 9278180802</div></div>

<header class="header-main">
    <div class="d-flex align-items-center justify-content-between text-white">
        <i class="fa-solid fa-bars fs-4" onclick="toggleMenu()"></i>
        <a href="index.php"><img src="uploads/logo.png" style="height: 25px;"></a>
        <a href="cart.php" class="text-white position-relative"><i class="fa-solid fa-cart-shopping fs-4"></i><span class="badge-num"><?php echo $cart_count; ?></span></a>
    </div>
    <form action="search.php" method="GET" class="search-box">
        <input type="text" name="q" placeholder="Search VEXRO Premium...">
        <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
</header>

<div class="amz-cat-strip">
    <?php foreach($categories as $c): ?>
    <a href="category.php?id=<?php echo $c['id']; ?>" class="cat-bubble">
        <img src="uploads/<?php echo $c['category_image']; ?>" onerror="this.src='https://via.placeholder.com/60'">
        <span><?php echo htmlspecialchars($c['category_name']); ?></span>
    </a>
    <?php endforeach; ?>
</div>

<?php if(!empty($banners)): ?>
<div class="swiper mySwiper">
    <div class="swiper-wrapper">
        <?php foreach($banners as $b): ?><div class="swiper-slide"><img src="uploads/banners/<?php echo $b['banner_image']; ?>" style="width:100%;"></div><?php endforeach; ?>
    </div>
    <div class="swiper-pagination"></div>
</div>
<?php endif; ?>

<?php 
function renderVexroSlider($data, $title) {
    if(empty($data)) return;
    echo '<div class="v-slider-container">';
    echo '<h6 style="padding:0 15px; font-weight:900; margin-bottom:10px;">'.$title.'</h6>';
    echo '<div class="v-slider-wrapper">';
    foreach($data as $img) { 
        $url = $img['target_link'];
        $track_url = "index.php?track_id=".$img['id']."&url=".urlencode($url);
        $final_media = "";
        if($img['is_video']) {
            if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
                $id = $match[1];
                $final_media = '<iframe class="v-slider-img" src="https://www.youtube.com/embed/'.$id.'?autoplay=1&mute=1&loop=1&playlist='.$id.'&controls=0&modestbranding=1" frameborder="0" allow="autoplay; encrypted-media"></iframe>';
            }
            elseif (strpos($url, 'drive.google.com') !== false || strpos($img['image_path'], '.mp4') !== false) {
                $src = (strpos($url, 'drive.google.com') !== false) ? $url : 'uploads/'.$img['image_path'];
                $final_media = '<video class="v-slider-img" autoplay muted loop playsinline><source src="'.$src.'" type="video/mp4"></video>';
            }
            else { $final_media = '<iframe class="v-slider-img" src="'.$url.'" frameborder="0" allow="autoplay"></iframe>'; }
        } else { $final_media = '<img src="uploads/'.$img['image_path'].'" class="v-slider-img">'; }
    ?>
        <div class="v-slider-item">
            <?php if($img['discount_tag']): ?><div class="v-slider-badge"><?php echo $img['discount_tag']; ?></div><?php endif; ?>
            <div style="width:100%; aspect-ratio:1/1.2; overflow:hidden;"><?php echo $final_media; ?></div>
            <div class="v-slider-overlay">
                <?php if($img['gallery_text']): ?><div style="color:#fff; font-size:11px; font-weight:bold; margin-bottom:5px;"><?php echo $img['gallery_text']; ?></div><?php endif; ?>
                <a href="<?php echo $track_url; ?>" class="v-slider-btn"><?php echo $img['btn_text']; ?></a>
            </div>
        </div>
    <?php } echo '</div></div>';
}

$spec = array_filter($gallery_photos, function($g){return $g['position']=='special';});
renderVexroSlider($spec, "🔥 VEXRO SPECIALS");

$mid = array_filter($gallery_photos, function($g){return $g['position']=='middle';});
renderVexroSlider($mid, "✨ TRENDING NOW");
?>

<div class="p-grid">
    <?php foreach($featured as $p): 
        $fake_views = rand(500, 2500); $fake_left = rand(2, 7);
    ?>
    <div class="amz-card">
        <a href="product.php?id=<?php echo $p['id']; ?>" class="img-box"><img src="uploads/<?php echo $p['main_image']; ?>" loading="lazy"></a>
        <div style="font-size:13px; margin-top:8px; height:34px; overflow:hidden;"><?php echo $p['product_name']; ?></div>
        <div class="view-tag"><i class="fa-solid fa-eye"></i> <?php echo $fake_views; ?> viewed</div>
        <div class="sold-timer" id="timer-<?php echo $p['id']; ?>">Sold out in: 00:00:00</div>
        <div class="fw-bold fs-5 mt-1">₹<?php echo number_format($p['selling_price'], 0); ?></div>
        <div class="left-stock" style="font-size:10px;">Only <?php echo $fake_left; ?> left!</div>
        <a href="index.php?action=add&id=<?php echo $p['id']; ?>" class="btn-atc">Add to Bucket</a>
        <a href="product.php?id=<?php echo $p['id']; ?>&action=buy" class="btn-buy">Buy Now</a>
    </div>
    <?php endforeach; ?>
</div>

<?php 
$bot = array_filter($gallery_photos, function($g){return $g['position']=='bottom';});
renderVexroSlider($bot, "🕶️ SHOP THE LOOK");
?>


<footer class="main-footer">
    <div class="footer-grid">
        <div class="footer-col">
            <h6>Information</h6>
            <?php foreach($site_pages as $page): ?>
                <a href="page.php?slug=<?php echo $page['page_slug']; ?>">
                    <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i> <?php echo htmlspecialchars($page['page_title']); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="footer-col">
            <h6>Customer Support</h6>
            <a href="track_order.php"><i class="fa-solid fa-truck-fast"></i> Track My Order</a>
            <a href="https://wa.me/919278180802"><i class="fa-brands fa-whatsapp"></i> WhatsApp Support</a>
            <a href="login.php"><i class="fa-solid fa-user-lock"></i> My Account / Login</a>
            <a href="contact.php"><i class="fa-solid fa-headset"></i> Help Center</a>
        </div>
    </div>
    
    <div class="text-center mt-5" style="font-size: 11px; color: #777; border-top: 1px solid #333; padding-top: 20px;">
        © 2026 VEXRO PREMIUM STORE. All Rights Reserved.
    </div>
</footer>

<a href="https://wa.me/919278180802" class="wa-float" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>

<div class="bottom-nav">
    <a href="index.php" style="color:#111; text-align:center;"><i class="fa-solid fa-house fs-4 d-block"></i><small style="font-size:10px;">Home</small></a>
    <a href="https://wa.me/919278180802" style="color:#25d366; text-align:center;"><i class="fa-brands fa-whatsapp fs-4 d-block"></i><small style="font-size:10px;">WhatsApp</small></a>
    <a href="login.php" style="color:#666; text-align:center;"><i class="fa-solid fa-user fs-4 d-block"></i><small style="font-size:10px;">Login</small></a>
    <a href="track_order.php" style="color:#666; text-align:center;"><i class="fa-solid fa-truck-fast fs-4 d-block"></i><small style="font-size:10px;">Track</small></a>
</div>

<div class="sales-popup" id="vexro-pop">
    <div class="popup-flex">
        <img id="p-img" src="">
        <div class="popup-info">
            <strong id="p-user" class="d-block" style="color:#2ecc71;"></strong>
            <span id="p-item"></span>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
    function startTimers() {
        $('.sold-timer').each(function() {
            let h = Math.floor(Math.random() * 2), m = Math.floor(Math.random() * 60), s = Math.floor(Math.random() * 60), display = $(this);
            setInterval(() => { if(s>0) s--; else { s=59; if(m>0) m--; else { m=59; if(h>0) h--; } } display.text(`Sold out in: ${h.toString().padStart(2,'0')}:${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`); }, 1000);
        });
    }
    startTimers();
    var swiper = new Swiper(".mySwiper", { autoplay: { delay: 3500 }, loop: true, pagination: { el: ".swiper-pagination" } });
    function toggleMenu() {
        var s = document.getElementById("vexroSidebar"), o = document.getElementById("sidebarOverlay");
        if (s.style.width === "280px") { s.style.width = "0"; o.style.display = "none"; } else { s.style.width = "280px"; o.style.display = "block"; }
    }
    const adminPopups = <?php echo json_encode($db_popups); ?>;
    function showPopup() {
        if(adminPopups.length == 0) return;
        const p = adminPopups[Math.floor(Math.random() * adminPopups.length)];
        $('#p-img').attr('src', 'uploads/' + p.main_image);
        $('#p-user').text(p.customer_name + ' from ' + p.city);
        $('#p-item').text('Purchased ' + p.product_name.substring(0, 15) + '...');
        $('#vexro-pop').fadeIn();
        setTimeout(() => { $('#vexro-pop').fadeOut(); }, 4000);
    }
    setInterval(showPopup, 12000);
    setTimeout(showPopup, 4000);
</script>
</body>
</html>