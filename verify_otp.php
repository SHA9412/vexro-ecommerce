<?php include('header.php'); ?>

<div style="max-width: 450px; margin: 60px auto; padding: 20px; font-family: 'Inter', sans-serif;">
    <div style="background: white; padding: 40px; border-radius: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; text-align: center;">
        
        <div style="background: #f0fdf4; width: 60px; height: 60px; line-height: 60px; border-radius: 50%; margin: 0 auto 20px; font-size: 24px;">📧</div>
        
        <h2 style="color: #0f172a; font-size: 26px; font-weight: 800; margin-bottom: 10px;">Verify OTP</h2>
        <p style="color: #64748b; font-size: 14px; margin-bottom: 30px;">Humne aapki email par ek OTP bheja hai. Kripya use niche bharein.</p>

        <?php if(isset($_GET['error'])): ?>
            <p style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 10px; font-size: 13px; font-weight: 600; margin-bottom: 20px;"><?php echo $_GET['error']; ?></p>
        <?php endif; ?>

        <form action="auth_logic.php?action=verify_otp" method="POST">
            <div style="margin-bottom: 25px;">
                <input type="text" name="otp" required placeholder="0 0 0 0 0 0" maxlength="6" 
                style="width: 100%; padding: 15px; border-radius: 12px; border: 2px solid #e2e8f0; outline: none; text-align: center; font-size: 28px; font-weight: 800; letter-spacing: 8px; color: #1e293b;">
            </div>

            <button type="submit" style="width: 100%; background: #0f172a; color: white; padding: 16px; border: none; border-radius: 15px; font-weight: 700; font-size: 16px; cursor: pointer;">Verify OTP</button>
        </form>

        <p style="text-align: center; margin-top: 25px; font-size: 14px; color: #64748b;">
            OTP nahi mila? <a href="forgot_password.php" style="color: #2563eb; text-decoration: none; font-weight: 700;">Resend Again</a>
        </p>
    </div>
</div>

<?php include('footer.php'); ?>
