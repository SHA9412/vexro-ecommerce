<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($conn)) {
        die("Bhai, db.php mein connection check karein. '$conn' variable missing hai.");
    }

    try {
        $p_id = $_POST['product_id'] ?? 0;
        $name = $_POST['name'] ?? 'Guest';
        $rating = $_POST['rating'] ?? 5;
        $review = $_POST['review'] ?? '';

        // --- Step 1: Pehle Table ka structure check karte hain ---
        $check = $conn->query("DESCRIBE product_reviews");
        $cols = $check->fetchAll(PDO::FETCH_COLUMN);

        // --- Step 2: Sahi Column Name chunna (Auto-detect) ---
        $name_col = in_array('customer_name', $cols) ? 'customer_name' : (in_array('user_name', $cols) ? 'user_name' : 'name');
        $text_col = in_array('review_text', $cols) ? 'review_text' : (in_array('comment', $cols) ? 'comment' : 'review');

        // --- Step 3: Insert Query ---
        // Hum status ko 'Pending' rakh rahe hain taaki admin approve kar sake
        $sql = "INSERT INTO product_reviews (product_id, $name_col, rating, $text_col, status) VALUES (?, ?, ?, ?, 'Pending')";
        $stmt = $conn->prepare($sql);
        
        $result = $stmt->execute([$p_id, $name, $rating, $review]);

        if ($result) {
            echo "<script>alert('✅ Review Saved Successfully!'); window.location.href='product.php?id=".$p_id."';</script>";
        }

    } catch (Exception $e) {
        // Bhai, agar yahan error aata hai toh screen ka screenshot lena
        echo "<div style='font-family:sans-serif; color:red; background:#fff5f5; padding:20px; border:2px solid red; border-radius:10px; margin:20px;'>";
        echo "<h2 style='margin-top:0;'>⚠️ Pakda Gaya Error!</h2>";
        echo "<strong>Wajah:</strong> " . $e->getMessage() . "<br><br>";
        echo "<strong>Aapke Table ke Columns:</strong> " . implode(', ', $cols);
        echo "</div>";
        exit;
    }
}
?>
