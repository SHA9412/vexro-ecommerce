<?php
require_once('db.php');
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
if(empty($slug)) { header("Location: index.php"); exit(); }

$stmt = $conn->prepare("SELECT * FROM city_pages WHERE page_slug = ? AND status = 'Active'");
$stmt->execute([$slug]);
$page = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$page) { echo "<h1>Page Not Found!</h1>"; exit(); }

// --- DYNAMIC LOCATION NAME (City + Area) ---
$full_location = !empty($page['sub_area']) ? $page['sub_area'] . ", " . $page['city_name'] : $page['city_name'];

// --- CONTACT & LINKS ---
$whatsapp_number = "917017981362"; 
$official_email = "info@vexro.in";
$website_url = "https://www.vexro.in";

$default_msg = "Hello Vexro! I'm reaching out from " . $full_location . ". I'm interested in " . $page['main_keyword'];
$final_msg = !empty($page['custom_whatsapp_msg']) ? $page['custom_whatsapp_msg'] : $default_msg;
$wa_link = "https://wa.me/$whatsapp_number?text=" . urlencode($final_msg);

$hero_img = !empty($page['location_image']) ? 'uploads/'.$page['location_image'] : 'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?q=80&w=1548&auto=format&fit=crop';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page['meta_title']; ?></title>
    <meta name="description" content="<?php echo $page['meta_description']; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #0f172a; --accent: #2563eb; --whatsapp: #128c7e; --bg: #f8fafc; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--bg); color: #334155; overflow-x: hidden; }

        /* Modern Hero Section */
        .hero { position: relative; height: 45vh; min-height: 350px; background: url('<?php echo $hero_img; ?>') center/cover; overflow: hidden; }
        .hero::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(15,23,42,0.2) 0%, rgba(15,23,42,0.8) 100%); }
        .hero-content { position: relative; z-index: 10; height: 100%; display: flex; flex-direction: column; justify-content: flex-end; padding: 40px 20px; text-align: left; }
        
        .loc-badge { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); padding: 6px 16px; border-radius: 100px; color: #fff; font-size: 13px; font-weight: 600; border: 1px solid rgba(255,255,255,0.2); margin-bottom: 12px; width: fit-content; }
        h1 { color: #fff; font-size: clamp(28px, 6vw, 42px); font-weight: 800; line-height: 1.1; margin-bottom: 15px; }

        /* Content Card */
        .container { max-width: 600px; margin: 0 auto; padding: 0 16px; transform: translateY(-30px); }
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); padding: 30px 24px; border-radius: 32px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.1); border: 1px solid #fff; }

        .description { font-size: 16px; line-height: 1.7; color: #475569; margin-bottom: 30px; }

        /* Premium Buttons */
        .btn-stack { display: flex; flex-direction: column; gap: 12px; }
        .btn { display: flex; align-items: center; justify-content: center; gap: 10px; padding: 18px; border-radius: 20px; text-decoration: none; font-weight: 700; font-size: 16px; transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        
        .btn-primary { background: var(--primary); color: white; border: 1px solid var(--primary); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(15,23,42,0.2); }
        
        .btn-wa { background: var(--whatsapp); color: white; }
        .btn-wa:active { transform: scale(0.97); }

        /* Trust Badges */
        .trust-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin: 30px 0; }
        .trust-item { background: #f1f5f9; padding: 15px 10px; border-radius: 16px; text-align: center; }
        .trust-item i { color: var(--accent); font-size: 20px; margin-bottom: 8px; display: block; }
        .trust-item span { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; }

        /* Footer Info */
        .footer-info { text-align: center; margin-top: 20px; padding: 20px; border-top: 1px solid #f1f5f9; }
        .footer-info p { font-size: 14px; color: #94a3b8; margin-bottom: 4px; }

        .wa-float { position: fixed; bottom: 24px; right: 24px; background: #25d366; color: white; width: 60px; height: 60px; border-radius: 30px; display: flex; align-items: center; justify-content: center; font-size: 30px; box-shadow: 0 10px 25px rgba(37,211,102,0.4); z-index: 100; text-decoration: none; }

        @media (max-width: 480px) {
            .hero { height: 40vh; }
            .glass-card { padding: 25px 20px; }
        }
    </style>
</head>
<body>

<a href="<?php echo $wa_link; ?>" class="wa-float"><i class="fa-brands fa-whatsapp"></i></a>

<div class="hero">
    <div class="hero-content">
        <div class="loc-badge"><i class="fa-solid fa-location-dot"></i> Now in <?php echo $full_location; ?></div>
        <h1>Best <?php echo $page['main_keyword']; ?></h1>
    </div>
</div>

<div class="container">
    <div class="glass-card">
        <div class="description">
            <p><strong>Vexro Store</strong> brings you premium quality <strong><?php echo $page['main_keyword']; ?></strong> specifically for our customers in <strong><?php echo $full_location; ?></strong>. We focus on durability, comfort, and the latest trends.</p>
            <br>
            <?php echo nl2br($page['meta_description']); ?>
        </div>

        <div class="trust-grid">
            <div class="trust-item"><i class="fa-solid fa-truck-fast"></i><span>Express Delivery</span></div>
            <div class="trust-item"><i class="fa-solid fa-shield-check"></i><span>100% Quality</span></div>
            <div class="trust-item"><i class="fa-solid fa-indian-rupee-sign"></i><span>Best Price</span></div>
        </div>

        <div class="btn-stack">
            <a href="<?php echo $website_url; ?>" class="btn btn-primary">
                <i class="fa-solid fa-globe"></i> Visit Official Website
            </a>
            
            <a href="<?php echo $wa_link; ?>" class="btn btn-wa">
                <i class="fa-brands fa-whatsapp"></i> Order from <?php echo $page['sub_area'] ? $page['sub_area'] : $page['city_name']; ?>
            </a>
        </div>

        <div class="footer-info">
            <p><i class="fa-solid fa-envelope"></i> <?php echo $official_email; ?></p>
            <p><i class="fa-solid fa-phone"></i> +91 7017981362</p>
            <p style="margin-top:10px; font-weight:600; color:var(--accent);">VEXRO STORE KANPUR</p>
        </div>
    </div>
</div>

</body>
</html>
