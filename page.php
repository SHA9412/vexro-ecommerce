<?php
require_once('db.php');
require_once('seo_helper.php'); 
session_start();

// 1. Slug check karein (Hum slug ke base par page load karenge)
if(!isset($_GET['slug'])) { 
    header("Location: index.php"); 
    exit(); 
}

$slug = $_GET['slug'];

try {
    // 2. Database se page ka data nikalein
    // Note: 'pages' table ka naam wahi rakhiyega jo aapke DB mein hai
    $stmt = $conn->prepare("SELECT * FROM pages WHERE page_slug = ? AND status = 'Published' LIMIT 1");
    $stmt->execute([$slug]);
    $page = $stmt->fetch(PDO::FETCH_ASSOC);

    // Agar page nahi mila toh index par bhej dein ya error dikhayein
    if(!$page) {
        echo "<h2 style='text-align:center; margin-top:50px;'>Oops! Page not found.</h2>";
        echo "<p style='text-align:center;'><a href='index.php'>Return to Home</a></p>";
        exit();
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    exit();
}

// 3. SEO Settings (Agar dynamic hai toh)
$title = $page['page_title'] . " | VEXRO";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .nav-header { padding: 15px 5%; border-bottom: 1px solid #eee; text-align: center; position: sticky; top: 0; background: #fff; }
        .container { max-width: 800px; margin: 40px auto; padding: 0 20px; min-height: 60vh; }
        .page-title { font-size: 32px; font-weight: 800; margin-bottom: 20px; color: #000; }
        .page-content { font-size: 16px; color: #475569; }
        .page-content h2, .page-content h3 { color: #000; margin-top: 30px; }
        .back-home { display: inline-block; margin-top: 40px; color: #2563eb; text-decoration: none; font-weight: 600; }
        footer { padding: 40px 5%; background: #f8fafc; border-top: 1px solid #eee; text-align: center; margin-top: 50px; }
    </style>
</head>
<body>

<div class="nav-header">
    <a href="index.php" style="text-decoration:none; color:#000; font-weight:900; letter-spacing:4px; font-size:20px;">V E X R O</a>
</div>

<div class="container">
    <h1 class="page-title"><?php echo htmlspecialchars($page['page_title']); ?></h1>
    
    <div class="page-content">
        <?php echo $page['page_content']; ?>
    </div>

    <a href="index.php" class="back-home"><i class="fa-solid fa-arrow-left"></i> Back to Shopping</a>
</div>

<footer>
    <p>&copy; <?php echo date('Y'); ?> VEXRO. All Rights Reserved.</p>
</footer>

</body>
</html>
