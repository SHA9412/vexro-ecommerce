<div class="product-card" style="position:relative; width:100%; overflow:hidden; aspect-ratio: 1/1;">
    <a href="product.php?id=<?php echo $product['id']; ?>">
        <img src="uploads/<?php echo $product['main_image']; ?>" class="img-main" style="width:100%; height:100%; object-fit:cover; transition: opacity 0.4s;">
        
        <?php if(!empty($product['back_image'])): ?>
            <img src="uploads/<?php echo $product['back_image']; ?>" class="img-hover" style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:cover; opacity:0; transition: opacity 0.4s;">
        <?php endif; ?>
    </a>
</div>

<style>
.product-card:hover .img-main { opacity: 0; }
.product-card:hover .img-hover { opacity: 1; }
</style>
