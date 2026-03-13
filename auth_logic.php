<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('db.php'); 

$action = isset($_GET['action']) ? $_GET['action'] : '';

// --- 1. LOGOUT LOGIC ---
if ($action == 'logout') {
    session_unset();
    session_destroy();
    header("Location: login.php?msg=Logged out successfully!");
    exit();
}

// --- 2. SIGNUP LOGIC (Updated with Referral System) ---
if ($action == 'signup' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // ✅ NEW: Referral tracking variables
    $referred_by = !empty($_POST['referred_by']) ? trim($_POST['referred_by']) : null;
    $my_referral_code = 'VEX' . strtoupper(substr(md5(uniqid($phone, true)), 0, 6));

    try {
        // ✅ Updated Query: Adding referral_code and referred_by
        $stmt = $conn->prepare("INSERT INTO `customers` (`full_name`, `phone`, `email`, `password`, `referral_code`, `referred_by`) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $phone, $email, $password, $my_referral_code, $referred_by]);
        
        $new_user_id = $conn->lastInsertId();

        // 💰 COMMISSION LOGIC: Purane user ko reward dena
        if (!empty($referred_by)) {
            // Admin Panel se settings fetch karna
            $ref_settings = $conn->query("SELECT setting_value FROM site_settings WHERE setting_key = 'refer_system'")->fetchColumn() ?: 'ON';
            $ref_amount = $conn->query("SELECT setting_value FROM site_settings WHERE setting_key = 'refer_value'")->fetchColumn() ?: 50;

            if ($ref_settings == 'ON') {
                // Purane customer (Referrer) ka refer_wallet update karna
                $update_ref = $conn->prepare("UPDATE customers SET refer_wallet = refer_wallet + ? WHERE referral_code = ?");
                $update_ref->execute([$ref_amount, $referred_by]);

                // Transaction History Entry (Optional but good for tracking)
                $ref_owner = $conn->prepare("SELECT id FROM customers WHERE referral_code = ?");
                $ref_owner->execute([$referred_by]);
                $owner = $ref_owner->fetch();
                
                if($owner) {
                    $log_stmt = $conn->prepare("INSERT INTO wallet_transactions (customer_id, amount, type, reason) VALUES (?, ?, 'CREDIT', ?)");
                    $log_stmt->execute([$owner['id'], $ref_amount, "Referral Bonus for $name"]);
                }
            }
        }

        header("Location: login.php?msg=Registration Success! Please Login.");
        exit();
    } catch (PDOException $e) {
        header("Location: register.php?error=Phone or Email already exists!");
        exit();
    }
}

// --- 3. LOGIN LOGIC ---
if ($action == 'login' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_input = trim($_POST['phone']); 
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM `customers` WHERE `phone` = ? OR `email` = ?");
    $stmt->execute([$user_input, $user_input]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['customer_id'] = $user['id'];
        $_SESSION['customer_name'] = $user['full_name'];
        $_SESSION['customer_phone'] = $user['phone'];
        $_SESSION['customer_email'] = $user['email'];
        
        header("Location: dashboard.php");
        exit();
    } else {
        header("Location: login.php?error=Invalid Phone/Email or Password!");
        exit();
    }
}

// --- 4. FORGOT PASSWORD REQUEST ---
if ($action == 'forgot_request' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = trim($_POST['email']); 
    
    $stmt = $conn->prepare("SELECT * FROM customers WHERE email = ? OR phone = ?");
    $stmt->execute([$input, $input]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $otp = rand(111111, 999999);
        $_SESSION['reset_otp'] = $otp;
        $_SESSION['reset_email'] = $user['email'];

        $em = $user['email'];
        $masked_email = substr($em, 0, 1) . "****" . substr($em, strpos($em, "@") - 1);

        $to = $user['email'];
        $subject = "OTP for Password Reset - Vexro";
        $message = "Hello " . $user['full_name'] . ",\n\nYour OTP is: " . $otp . "\n\nRegards,\nVexro Team";
        $headers = "From: info@vexro.in";

        if(@mail($to, $subject, $message, $headers)) {
            header("Location: verify_otp.php?msg=OTP sent to " . $masked_email);
        } else {
            header("Location: forgot_password.php?error=Mail Server Error. Try again.");
        }
        exit();
    } else {
        header("Location: forgot_password.php?error=No account found with this Detail!");
        exit();
    }
}

// --- 5. VERIFY OTP ---
if ($action == 'verify_otp' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_otp = trim($_POST['otp']);
    if (isset($_SESSION['reset_otp']) && $user_otp == $_SESSION['reset_otp']) {
        $_SESSION['otp_verified'] = true;
        header("Location: new_password.php");
    } else {
        header("Location: verify_otp.php?error=Invalid OTP Code!");
    }
    exit();
}

// --- 6. RESET PASSWORD ---
if ($action == 'reset_password' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['otp_verified']) || !isset($_SESSION['reset_email'])) { 
        header("Location: login.php"); 
        exit(); 
    }
    
    $new_pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE customers SET password = ? WHERE email = ?");
    $stmt->execute([$new_pass, $_SESSION['reset_email']]);
    
    session_unset();
    session_destroy();
    
    header("Location: login.php?msg=Password updated! Please login.");
    exit();
}
?>