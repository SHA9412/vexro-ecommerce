<?php
// 1. Errors on karein taaki dikat saaf dikhe
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('db.php');

// Check Login
if(!isset($_SESSION['customer_id'])){
    echo "<h2 style='color:red;'>Pehle Login karein!</h2><p>Login karne ke baad is page ko refresh karein.</p>";
    exit();
}

$session_phone = $_SESSION['customer_phone'] ?? 'Nahi Mila';
$session_id = $_SESSION['customer_id'];

echo "<div style='font-family:sans-serif; padding:20px; border:2px solid #ddd; border-radius:10px;'>";
echo "<h1>🔍 Debugging: Orders Link Check</h1>";
echo "<b>Session Phone:</b> " . $session_phone . "<br>";
echo "<b>Session ID:</b> " . $session_id . "<br><hr>";

try {
    // Test 1: Kya 'orders' naam ki table hai?
    $check_table = $conn->query("SHOW TABLES LIKE 'orders'");
    if($check_table->rowCount() == 0) {
        echo "<b style='color:red;'>❌ Error: 'orders' naam ki koi table nahi mili database mein!</b><br>";
    } else {
        echo "<b style='color:green;'>✅ Success: 'orders' table mil gayi hai.</b><br><br>";

        // Test 2: Table ke columns check karein
        echo "<b>Asli Columns ke Naam:</b><br><ul>";
        $q = $conn->query("DESCRIBE orders");
        $found_phone_col = false;
        $found_id_col = false;

        while($row = $q->fetch(PDO::FETCH_ASSOC)) {
            $col = $row['Field'];
            echo "<li>" . $col . "</li>";
            if($col == 'phone') $found_phone_col = true;
            if($col == 'customer_id') $found_id_col = true;
        }
        echo "</ul><hr>";

        // Test 3: Phone number se data dhoondna
        if($found_phone_col) {
            $stmt = $conn->prepare("SELECT COUNT(*) FROM orders WHERE phone = ?");
            $stmt->execute([$session_phone]);
            $count = $stmt->fetchColumn();
            echo "<b>Phone Match Result:</b> " . $count . " orders mile.<br>";
        } else {
            echo "<b style='color:orange;'>⚠️ Warning: Table mein 'phone' naam ka column nahi hai.</b><br>";
        }

        // Test 4: Ek baar sabse naya order dikhao bina kisi filter ke
        echo "<br><b>Sabse Latest Order (Bina Filter):</b><br>";
        $latest = $conn->query("SELECT * FROM orders ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        if($latest) {
            echo "<pre>"; print_r($latest); echo "</pre>";
            echo "<i>Check karein ki upar wale data mein aapka phone ya ID hai?</i>";
        } else {
            echo "Table ek dum khali hai.";
        }
    }
} catch (Exception $e) {
    echo "<b style='color:red;'>SQL Error:</b> " . $e->getMessage();
}
echo "</div>";
?>
