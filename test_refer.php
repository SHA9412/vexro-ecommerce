<?php
// Simple Test to check if file exists
echo "<h1 style='color:green; text-align:center; margin-top:50px;'>✅ VEXRO DEBUGGER IS LIVE!</h1>";
echo "<p style='text-align:center;'>Agar aap ye dekh rahe hain, toh file mil gayi hai.</p>";

require_once('db.php');
if($conn) {
    echo "<p style='text-align:center; color:blue;'>Database bhi connected hai!</p>";
} else {
    echo "<p style='text-align:center; color:red;'>Database connection mein error hai.</p>";
}
?>