<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('db.php'); // Aapki database connection file

// Search query ko safe tarike se pakadna
$query = isset($_GET['q']) ? trim($_GET['q']) : '';

$results = [];
if(!empty($query)) {
    // Database mein product name ya category mein search karna
    $stmt = $conn->prepare("SELECT * FROM products WHERE (product_name LIKE ? OR status='Active') AND status='Active' LIMIT 20");
    $stmt->execute(["%$query%"]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search: <?php echo htmlspecialchars($query); ?> - Vexro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --amazon-blue: #232f3e; --bg: #f1f3f6; --orange: #fb641b; }
        body { font-family: 'Inter', sans-serif; margin: 0; background: var(--bg); padding-bottom: 80px; }
        
        /* Header Style */
        .search-header { background: var(--amazon-blue); color: white; padding: 15px; display: flex; align-items: center; gap: 15px; position: sticky; top: 0; z-index: 100; }
        .search-header a { color: white; text-decoration: none; font-size: 20px; }
        .search-info { font-size: 14px; color: #ccc; margin: 10px 15px; }

        /* Product Grid Style (Same as Index) */
        .product-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; padding: 12px; }
        .p-card { background: white; border-radius: 8px; padding: 10px; display: flex; flex-direction: column; box-shadow: 0 3px 10px rgba(0,0,0,0.08); text-decoration: none; color: inherit; }
        .p-img-box { height: 160px; overflow: hidden; border-radius: 5px; margin-bottom: 8px; }
        .p-img-box img { width: 100%; height: 100%; object-fit: cover; }
        .p-title { font-size: 13px; color: #212121; margin: 5px 0; height: 32px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; line-height: 1.2; }
        .p-price { font-size: 16px; font-weight: 800; color: #000; }
        
        /* No Result Style */
        .no-result { text-align: center; padding: 100px 20px; color: #888; }
        .no-result i { font-size: 50px; margin-bottom: 15px; color: #ddd; }
        
        .btn-view { background: var(--orange); color: white; border: none; padding: 8px; border-radius: 4px; font-size: 12px; font-weight: bold; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>

<div class="search-header">
    <a href="index.php"><i class="fa-solid fa-arrow-left"></i></a>
    <span style="font-weight: 600;">Search Results</span>
</div>

<?php if(!empty($query)): ?>
    <div class="search-info">Showing results for "<b><?php echo htmlspecialchars($query); ?></b>"</div>
<?php endif; ?>

<div class="product-grid">
    <?php if(count($results) > 0): ?>
        <?php foreach($results as $p): ?>
        <a href="product.php?id=<?php echo $p['id']; ?>" class="p-card">
            <div class="p-img-box">
                <img src="uploads/<?php echo $p['main_image']; ?>" alt="">
            </div>
            <div class="p-title"><?php echo $p['product_name']; ?></div>
            <div class="p-price">₹<?php echo $p['selling_price']; ?></div>
            <div class="btn-view">View Details</div>
        </a>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-result" style="grid-column: span 2;">
            <i class="fa-solid fa-magnifying-glass"></i>
            <p>Bhai, is naam ka koi product nahi mila.</p>
            <a href="index.php" style="color: var(--orange); text-decoration: none; font-weight: bold;">Wapas Home par jao</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
