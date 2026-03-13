<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
// Security: Agar OTP verify nahi hua toh wapas bhej do
if(!isset($_SESSION['otp_verified'])) { header("Location: login.php"); exit(); }
include('header.php'); 
?>

<div style="max-width: 450px; margin: 60px auto; padding: 20px; font-family: 'Inter', sans-serif;">
    <div style="background: white; padding: 40px; border-radius: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;">
        
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="background: #fef9c3; width: 60px; height: 60px; line-height: 60px; border-radius: 50%; margin: 0 auto 15px; font-size: 24px;">🔐</div>
            <h2 style="color: #0f172a; font-size: 26px; font-weight: 800; margin-bottom: 10px;">Set New Password</h2>
            <p style="color: #64748b; font-size: 14px;">Ek mazboot password chunein jo aapko yaad rahe.</p>
        </div>

        <?php if(isset($_GET['error'])): ?>
            <p style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 10px; font-size: 13px; font-weight: 600; text-align: center;"><?php echo $_GET['error']; ?></p>
        <?php endif; ?>

        <form action="auth_logic.php?action=reset_password" method="POST">
            <div style="margin-bottom: 25px;">
                <label style="display: block; font-weight: 700; margin-bottom: 8px; color: #475569; font-size: 12px;">NEW PASSWORD</label>
                <input type="password" name="password" required placeholder="••••••••" 
                style="width: 100%; padding: 15px; border-radius: 12px; border: 1.5px solid #e2e8f0; outline: none; font-size: 16px;">
            </div>

            <button type="submit" style="width: 100%; background: #2563eb; color: white; padding: 16px; border: none; border-radius: 15px; font-weight: 700; font-size: 16px; cursor: pointer;">Update Password</button>
        </form>
    </div>
</div>

<?php include('footer.php'); ?>
