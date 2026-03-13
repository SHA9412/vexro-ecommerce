<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
require_once('db.php'); // Connection zaroori hai session log karne ke liye

// --- 🕵️ LIVE TRACKING LOGIC START ---
$session_id = session_id();
$ip = $_SERVER['REMOTE_ADDR'];
$current_page = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

// Source Pata Karo (FB, Google or Direct)
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
$source = "Direct";
if (strpos($referer, 'facebook.com') !== false) { $source = "Facebook"; }
elseif (strpos($referer, 'google.com') !== false) { $source = "Google Search"; }
elseif (isset($_GET['utm_source'])) { $source = $_GET['utm_source']; }

// Pehli baar visit par entry ya existing par update
try {
    $track_stmt = $conn->prepare("INSERT INTO user_sessions (session_id, ip_address, source, current_page, last_action) 
        VALUES (:sid, :ip, :src, :page, 'Page Visit') 
        ON DUPLICATE KEY UPDATE 
        current_page = VALUES(current_page), 
        updated_at = CURRENT_TIMESTAMP");
    $track_stmt->execute([':sid' => $session_id, ':ip' => $ip, ':src' => $source, ':page' => $current_page]);
} catch (Exception $e) { /* Error silent rakhein taaki site na ruke */ }
// --- LIVE TRACKING LOGIC END ---
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --v-dark: #0f172a; --v-blue: #2563eb; }
        nav { background: white; padding: 15px 5%; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .logo { font-size: 24px; font-weight: 800; color: var(--v-dark); text-decoration: none; letter-spacing: -1px; }
        .logo span { color: var(--v-blue); }
        .nav-links { display: flex; gap: 25px; align-items: center; }
        .nav-links a { text-decoration: none; color: #475569; font-weight: 600; font-size: 15px; transition: 0.3s; }
        .btn-account { background: var(--v-dark); color: white !important; padding: 8px 18px; border-radius: 50px; text-decoration: none; }
    </style>
</head>
<body>
<nav>
    <a href="index.php" class="logo">VEXRO<span>STORE</span></a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <?php if(isset($_SESSION['customer_id'])): ?>
            <a href="dashboard.php" class="btn-account">My Account</a>
        <?php else: ?>
            <a href="login.php" class="btn-account">Login</a>
        <?php endif; ?>
    </div>
</nav>

<script>
document.addEventListener("DOMContentLoaded", function() {
    function logBehavior(action) {
        fetch('log_session.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: action })
        });
    }

    // 1. Scroll Tracking (Jab banda end tak pahunche)
    let scrolled = false;
    window.onscroll = function() {
        if (!scrolled && (window.innerHeight + window.scrollY) >= document.body.offsetHeight - 100) {
            logBehavior("Scrolled to Bottom");
            scrolled = true; 
        }
    };

    // 2. Click Tracking (Product/Buy buttons)
    document.addEventListener("click", function(e) {
        if (e.target.closest('a') || e.target.closest('button')) {
            let elementText = e.target.innerText || "Element";
            logBehavior("Clicked: " + elementText.substring(0, 20));
        }
    });
});
</script>
