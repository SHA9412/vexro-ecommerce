<?php
// Developer Mode
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once('db.php'); // Aapki perfect db file

echo "<h3>Testing Abandoned Cart System...</h3>";

try {
    // Dummy Data
    $session_id = "TEST_SESSION_123";
    $name = "Test Bhai";
    $phone = "9999999999";
    $address = "Delhi, India";
    $items = "Polo T-Shirt (Size: M)";

    // Insert Query
    $stmt = $conn->prepare("INSERT INTO abandoned_leads (session_id, full_name, phone, address, items_in_cart) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$session_id, $name, $phone, $address, $items]);

    echo "<div style='color:green; font-size:20px;'><b>✅ SUCCESS:</b> Database table ekdum theek hai aur data save ho gaya!</div>";
    echo "<br>Ab apna admin panel (admin_leads.php) khol kar check karo, wahan 'Test Bhai' naam se entry aa gayi hogi.";

} catch (Exception $e) {
    echo "<div style='color:red; font-size:20px;'><b>❌ ERROR:</b> Table mein kuch problem hai!</div>";
    echo "<br><b>Galti ye hai:</b> " . $e->getMessage();
}
?>