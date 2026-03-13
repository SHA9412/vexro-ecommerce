<?php
header("Content-Type: application/xml; charset=utf-8");
require_once('db.php');

$base_url = "https://vexro.in/"; // Apna sahi domain yahan likhein

echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

// 1. Home Page
echo '<url><loc>'.$base_url.'</loc><priority>1.0</priority></url>';

// 2. Static Pages
echo '<url><loc>'.$base_url.'cart.php</loc><priority>0.5</priority></url>';
echo '<url><loc>'.$base_url.'categories.php</loc><priority>0.5</priority></url>';

// 3. Dynamic Products (Database se auto uthayega)
$stmt = $conn->query("SELECT id FROM products WHERE status='Active'");
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo '<url>';
    echo '<loc>'.$base_url.'product.php?id='.$row['id'].'</loc>';
    echo '<changefreq>weekly</changefreq>';
    echo '<priority>0.8</priority>';
    echo '</url>';
}

// 4. Dynamic Categories
$cat_stmt = $conn->query("SELECT id FROM categories");
while($cat = $cat_stmt->fetch(PDO::FETCH_ASSOC)) {
    echo '<url>';
    echo '<loc>'.$base_url.'category.php?id='.$cat['id'].'</loc>';
    echo '<priority>0.6</priority>';
    echo '</url>';
}

// --- NEW UPDATE: 5. Dynamic City SEO Pages (Programmatic SEO) ---
// Ye section aapke hazaron city pages ko sitemap mein add kar dega
$city_stmt = $conn->query("SELECT page_slug FROM city_pages WHERE status = 'Active'");
while($city = $city_stmt->fetch(PDO::FETCH_ASSOC)) {
    echo '<url>';
    echo '<loc>'.$base_url.'location.php?slug='.$city['page_slug'].'</loc>';
    echo '<changefreq>monthly</changefreq>';
    echo '<priority>0.7</priority>';
    echo '</url>';
}

echo '</urlset>';
?>
