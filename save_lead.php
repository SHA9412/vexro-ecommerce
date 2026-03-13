<?php
require_once('db.php');
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Data capture
$n = $_POST['name'] ?? '';
$m = $_POST['mobile'] ?? '';
$p = $_POST['pincode'] ?? '';
$a = $_POST['address'] ?? '';
$e = $_POST['email'] ?? '';
$t = $_POST['total'] ?? 0;

if(!empty($m) && strlen($m) >= 10) {
    try {
        // 🔍 Mobile number ke basis par check karo
        $check = $conn->prepare("SELECT id FROM temp_leads WHERE mobile = ?");
        $check->execute([$m]);
        $existing = $check->fetch();

        if ($existing) {
            // ✅ Agar mobile number pehle se hai, toh sirf update karo
            $sql = "UPDATE temp_leads SET 
                    customer_name = ?, 
                    email = ?, 
                    address = ?, 
                    pincode = ?, 
                    total_amount = ? 
                    WHERE mobile = ?";
            $conn->prepare($sql)->execute([$n, $e, $a, $p, $t, $m]);
        } else {
            // ✅ Agar naya number hai, toh nayi row insert karo
            $sql = "INSERT INTO temp_leads (customer_name, mobile, email, address, pincode, total_amount) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $conn->prepare($sql)->execute([$n, $m, $e, $a, $p, $t]);
        }
        echo "OK";
    } catch (Exception $err) {
        echo "Error: " . $err->getMessage();
    }
}
?>