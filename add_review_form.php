<div style="background: #fff; padding: 20px; margin-top: 20px; border-radius: 12px; border: 1px solid #eee;">
    <h3 style="font-weight: 800; margin-bottom: 15px;">Customer Review & Photo 📸</h3>
    
    <form action="submit_review.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
        
        <div style="margin-bottom: 12px;">
            <label style="font-size: 13px; font-weight: 700;">Aapka Naam</label>
            <input type="text" name="user_name" placeholder="Enter your name" required 
                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 12px;">
            <label style="font-size: 13px; font-weight: 700;">Aapka Comment</label>
            <textarea name="comment" rows="3" placeholder="Share your experience..." required 
                      style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;"></textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-size: 13px; font-weight: 700;">Photo Upload Karein (Optional)</label>
            <input type="file" name="review_image" accept="image/*" 
                   style="width: 100%; font-size: 12px; padding: 5px; background: #f9f9f9; border: 1px dashed #ccc; border-radius: 6px;">
        </div>

        <button type="submit" style="background: #fb641b; color: #fff; border: none; padding: 12px 20px; width: 100%; font-weight: 800; border-radius: 6px; cursor: pointer;">
            Submit Review ✅
        </button>
    </form>
</div>
