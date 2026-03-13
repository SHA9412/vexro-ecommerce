<?php
// --- 🛠️ DEVELOPER MODE ON ---
// Ab koi bhi error aayega toh seedha screen par dikhega, 500 error nahi aayega.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// -----------------------------

// Database Configuration
$host = "localhost";
$db_name = "u694518823_vexro1";
$username = "u694518823_vexro2";
$password = "Ravi9412";

try {
    // PDO connection
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    
    // SQL Queries mein koi error ho toh wo bhi screen par dikhegi
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {
    // Database fail hone par exact karan batayega
    die("<div style='color:red; padding:20px;'>
            <b>Database Connection Failed!</b><br>
            Reason: " . $e->getMessage() . "
         </div>");
}
?>