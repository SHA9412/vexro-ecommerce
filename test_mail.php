<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$to = "aapka-personal-email@gmail.com"; // Yahan apni mail daalein
$subject = "Vexro Test Mail";
$message = "Bhai, agar ye mail mil gayi toh system sahi hai!";
$headers = "From: support@yourdomain.com";

if(mail($to, $subject, $message, $headers)) {
    echo "✅ Success: Mail chali gayi!";
} else {
    echo "❌ Error: Hosting ne mail() block kiya hai.";
}
?>
