<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('header.php'); 

// ✅ UPDATE: Referral code ko URL se pakadne ke liye (vexro.in/register.php?ref=VEX123)
$ref_code = isset($_GET['ref']) ? htmlspecialchars($_GET['ref']) : '';
?>

<div style="max-width: 450px; margin: 50px auto; padding: 20px; font-family: 'Inter', sans-serif;">
    <div style="background: white; padding: 40px; border-radius: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); border: 1px solid #f1f5f9;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="color: #0f172a; font-size: 28px; font-weight: 800; margin-bottom: 10px;">Create Account</h2>
            <p style="color: #64748b; font-size: 14px;">Join Vexro Store today</p>
        </div>

        <?php if(isset($_GET['error'])): ?>
            <p style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 10px; font-size: 13px; text-align: center; font-weight: 600;"><?php echo $_GET['error']; ?></p>
        <?php endif; ?>

        <?php if(!empty($ref_code)): ?>
            <div style="background: #f0fdf4; color: #166534; padding: 10px; border-radius: 12px; font-size: 11px; text-align: center; font-weight: 700; border: 1px dashed #16a34a; margin-bottom: 20px;">
                🎁 Referral Applied: <?php echo $ref_code; ?>
            </div>
        <?php endif; ?>

        <form action="auth_logic.php?action=signup" method="POST">
            
            <input type="hidden" name="referred_by" value="<?php echo $ref_code; ?>">

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 700; margin-bottom: 8px; color: #475569; font-size: 12px;">FULL NAME</label>
                <input type="text" name="name" required placeholder="John Doe" style="width: 100%; padding: 15px; border-radius: 12px; border: 1.5px solid #e2e8f0; outline: none;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 700; margin-bottom: 8px; color: #475569; font-size: 12px;">PHONE NUMBER</label>
                <input type="text" name="phone" required placeholder="Enter mobile number" style="width: 100%; padding: 15px; border-radius: 12px; border: 1.5px solid #e2e8f0; outline: none;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 700; margin-bottom: 8px; color: #475569; font-size: 12px;">EMAIL ADDRESS</label>
                <input type="email" name="email" required placeholder="john@example.com" style="width: 100%; padding: 15px; border-radius: 12px; border: 1.5px solid #e2e8f0; outline: none;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; font-weight: 700; margin-bottom: 8px; color: #475569; font-size: 12px;">PASSWORD</label>
                <input type="password" name="password" required placeholder="Create a strong password" style="width: 100%; padding: 15px; border-radius: 12px; border: 1.5px solid #e2e8f0; outline: none;">
            </div>

            <button type="submit" style="width: 100%; background: #2563eb; color: white; padding: 16px; border: none; border-radius: 15px; font-weight: 700; font-size: 16px; cursor: pointer;">Create Account</button>
        </form>

        <p style="text-align: center; margin-top: 25px; font-size: 14px; color: #64748b;">
            Already have an account? <a href="login.php" style="color: #2563eb; text-decoration: none; font-weight: 700;">Login</a>
        </p>
    </div>
</div>
<?php include('footer.php'); ?>