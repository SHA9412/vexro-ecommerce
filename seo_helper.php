<?php
// Root ke db.php se connect karein
require_once('db.php');

function getDynamicSEO($conn, $pageType = 'home', $productName = '', $productPrice = '') {
    // 1. Sabse best ranking wala keyword uthao
    $stmt = $conn->prepare("SELECT keyword_text FROM seo_keywords ORDER BY rank_score DESC LIMIT 1");
    $stmt->execute();
    $kw = $stmt->fetch(PDO::FETCH_ASSOC);
    $mainKW = ($kw) ? $kw['keyword_text'] : "Mens Shirt Manufacturer Kanpur";

    // 2. SEO SCORE LOGIC (Ranking Check)
    // Hum check kar rahe hain ki kya keyword product name mein hai
    $seoScore = 50; // Base score
    if (!empty($productName) && stripos($productName, $mainKW) !== false) {
        $seoScore += 30; // Keyword match bonus
    }

    if ($pageType == 'product') {
        // Dynamic Title: Name + Main Keyword + Location
        $title = $productName . " - " . $mainKW . " | Vexro Store";
        
        // Dynamic Meta Description: Ismein Price aur Location auto-add hogi
        $priceText = (!empty($productPrice)) ? " starting at ₹" . $productPrice : "";
        $desc = "Looking for " . $productName . "? Vexro is a premium " . $mainKW . " in Kanpur. Get high-quality fabric" . $priceText . ". Fast delivery and best fit guaranteed. Shop now!";
        
    } else {
        // Home Page SEO
        $title = $mainKW . " | Best Clothing Store in Kanpur - Vexro";
        $desc = "Welcome to Vexro, the leading " . $mainKW . ". We provide premium cotton shirts, oversized t-shirts, and wholesale fashion in Kanpur. Visit us for quality clothing.";
    }

    return [
        'title' => $title, 
        'desc' => $desc, 
        'score' => $seoScore . "%", // Ye admin panel mein ranking dikhayega
        'keyword' => $mainKW
    ];
}
?>
