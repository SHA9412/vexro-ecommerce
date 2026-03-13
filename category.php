<?php
// 1. Database Connection
require_once 'db.php';

// 2. URL se Category ID lena
$cat_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($cat_id <= 0) {
    header("Location: index.php");
    exit();
}

try {
    // 3. Category ka naam fetch karna
    $cat_stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $cat_stmt->execute([$cat_id]);
    $category = $cat_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$category) {
         die("<div style='padding:50px; text-align:center;'><h2>Category Not Found!</h2><a href='index.php'>Go back to Home</a></div>");
    }
    
    // Category ka naam (agar category_name set na ho toh normal 'Premium Collection' dikhayega)
    $cat_name = $category['category_name'] ?? 'Premium Collection';

    // 4. Products Fetch Karna (Aapke database ke exact column 'Active' ke hisaab se)
    $prod_stmt = $conn->prepare("SELECT * FROM products WHERE category_id = ? AND status = 'Active' ORDER BY id DESC");
    $prod_stmt->execute([$cat_id]);
    $products = $prod_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("<div style='padding:20px; color:red; text-align:center;'><b>Database Error:</b> " . $e->getMessage() . "</div>");
}

include 'header.php'; 
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    .vexro-card {
        transition: all 0.3s ease;
        border: 1px solid #eaeaea;
    }
    .vexro-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        border-color: #333;
    }
    .vexro-img-wrapper {
        background: #f8f9fa;
        overflow: hidden;
    }
    .vexro-img-wrapper img {
        transition: transform 0.3s ease;
    }
    .vexro-card:hover .vexro-img-wrapper img {
        transform: scale(1.05);
    }
</style>

<div class="container mt-5 mb-5">
    <div class="row mb-4">
        <div class="col-12 border-bottom pb-3">
            <h2 class="fw-bold text-uppercase m-0" style="letter-spacing: 1px;">
                <?php echo htmlspecialchars($cat_name); ?>
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mt-2 mb-0" style="font-size: 0.85rem;">
                    <li class="breadcrumb-item"><a href="index.php" class="text-dark text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active text-muted"><?php echo htmlspecialchars($cat_name); ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <?php if(!empty($products)): ?>
            <?php foreach($products as $row): 
                
                // DATA MAPPING
                $p_id = $row['id'];
                $p_name = $row['product_name'];
                $p_price = $row['selling_price'];
                $p_mrp = $row['mrp'];
                $p_img = $row['main_image'];
                
                // Dhyan dein: Agar image show na ho toh "uploads/" ki jagah "admin/uploads/" karke dekh lena
                $image_path = "uploads/" . $p_img; 
                $product_link = "product.php?id=" . $p_id;
            ?>
                <div class="col-6 col-md-3 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-3 vexro-card">
                        
                        <a href="<?php echo $product_link; ?>" class="text-decoration-none">
                            <div class="position-relative vexro-img-wrapper rounded-top">
                                <img src="<?php echo htmlspecialchars($image_path); ?>" class="card-img-top w-100" 
                                     alt="<?php echo htmlspecialchars($p_name); ?>" style="aspect-ratio: 4/5; object-fit: cover;">
                            </div>
                        </a>
                        
                        <div class="card-body p-3 text-center d-flex flex-column">
                            <a href="<?php echo $product_link; ?>" class="text-decoration-none text-dark">
                                <h6 class="card-title text-truncate fw-bold mb-1" style="font-size: 0.95rem;">
                                    <?php echo htmlspecialchars($p_name); ?>
                                </h6>
                            </a>
                            
                            <div class="mt-auto mb-3">
                                <span class="text-muted text-decoration-line-through small me-2">₹<?php echo number_format((float)$p_mrp, 2); ?></span>
                                <span class="text-danger fw-bold" style="font-size: 1.1rem;">₹<?php echo number_format((float)$p_price, 2); ?></span>
                            </div>
                            
                            <a href="https://wa.me/919278180802?text=Hi Vexro, I want to buy: <?php echo urlencode($p_name); ?> (Price: ₹<?php echo $p_price; ?>)" 
                               class="btn btn-dark btn-sm w-100 rounded-1 fw-bold" target="_blank">
                               <i class="fab fa-whatsapp text-success"></i> Buy Now
                            </a>
                            
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="alert alert-light border shadow-sm p-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h5 class="fw-bold text-muted">Exclusive Drops Coming Soon</h5>
                    <p class="mb-0 text-muted">Is category mein abhi koi naya collection add nahi hua hai.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>