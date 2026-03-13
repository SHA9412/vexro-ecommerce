<?php
require_once('db.php');
session_start();

// Sirf 'Approved' reviews aur unki photos nikalna
// NOTE: Maine yahan check kiya hai ki agar user_name khali hai toh 'Verified Customer' dikhaye
$stmt = $conn->query("SELECT r.*, i.image_path FROM product_reviews r 
                      INNER JOIN review_images i ON r.id = i.review_id 
                      WHERE r.status = 'Approved' ORDER BY r.id DESC");
$gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Review Gallery | VEXRO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f9f9f9; margin:0; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; padding: 20px 0; }
        .gallery-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; max-width: 1200px; margin: 0 auto; }
        @media (min-width: 1024px) { .gallery-grid { grid-template-columns: repeat(4, 1fr); gap: 20px; } }
        
        .gallery-item { border-radius: 15px; overflow: hidden; background: #fff; border: 1px solid #eaeaea; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: 0.3s; }
        .gallery-item:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        
        .gallery-item img { width: 100%; height: 280px; object-fit: cover; display: block; border-bottom: 1px solid #f0f0f0; }
        
        .overlay { padding: 15px; }
        /* NAAM KO HIGHLIGHT KARNE KE LIYE STYLE */
        .user-name { font-weight: 800; font-size: 15px; color: #1a1a1a; display: flex; align-items: center; gap: 5px; margin-bottom: 4px; }
        .user-name i { color: #2ecc71; font-size: 14px; } /* Verified Tick Color */
        
        .stars { color: #f1c40f; font-size: 11px; margin-bottom: 8px; }
        .comment { font-size: 13px; color: #555; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; font-style: italic; }
        
        .back-btn { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #333; font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>

    <div class="header">
        <a href="index.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back to Store</a>
        <h1 style="font-weight: 900; letter-spacing: -1px; margin: 10px 0 5px 0;">VEXRO WALL OF FAME 📸</h1>
        <p style="color: #666;">Real photos from our happy customers</p>
    </div>

    <div class="gallery-grid">
        <?php foreach($gallery_items as $item): ?>
        <div class="gallery-item">
            <img src="uploads/reviews/<?php echo $item['image_path']; ?>" loading="lazy" onerror="this.src='https://via.placeholder.com/300x300?text=No+Image'">
            
            <div class="overlay">
                <span class="user-name">
                    <?php 
                        // Agar naam database mein hai toh wo dikhaye, nahi toh 'Verified Buyer'
                        echo !empty($item['user_name']) ? htmlspecialchars($item['user_name']) : "Verified Buyer"; 
                    ?> 
                    <i class="fa-solid fa-circle-check"></i>
                </span>
                
                <div class="stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                
                <p class="comment">"<?php echo htmlspecialchars($item['comment']); ?>"</p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</body>
</html>
