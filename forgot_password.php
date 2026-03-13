<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('header.php'); 
?>

<div style="max-width: 450px; margin: 60px auto; padding: 20px; font-family: 'Inter', sans-serif;">
    <div style="background: white; padding: 40px; border-radius: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;">
        
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="background: #eff6ff; width: 65px; height: 65px; line-height: 65px; border-radius: 50%; margin: 0 auto 20px; font-size: 28px; color: #2563eb; display: flex; align-items: center; justify-content: center;">
                🔑
            </div>
            <h2 style="color: #0f172a; font-size: 26px; font-weight: 800; margin-bottom: 10px;">Forgot Password?</h2>
            <p style="color: #64748b; font-size: 14px; line-height: 1.5;">Apna register <b>Email ID</b> ya <b>Phone Number</b> bharein, hum aapke email par OTP bhejenge.</p>
        </div>

        <?php if(isset($_GET['error'])): ?>
            <div style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 12px; font-size: 13px; text-align: center; font-weight: 600; margin-bottom: 20px; border: 1px solid #fecaca;">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['msg'])): ?>
            <div style="background: #dcfce7; color: #15803d; padding: 12px; border-radius: 12px; font-size: 13px; text-align: center; font-weight: 600; margin-bottom: 20px; border: 1px solid #bbf7d0;">
                <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
        <?php endif; ?>

        <form action="auth_logic.php?action=forgot_request" method="POST">
            <div style="margin-bottom: 25px;">
                <label style="display: block; font-weight: 700; margin-bottom: 10px; color: #475569; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Email or Mobile Number</label>
                <input type="text" name="email" required placeholder="example@gmail.com or 8825xxxxxx" 
                style="width: 100%; padding: 16px; border-radius: 15px; border: 1.5px solid #e2e8f0; outline: none; font-size: 15px; transition: 0.3s; box-sizing: border-box;">
            </div>

            <button type="submit" style="width: 100%; background: #0f172a; color: white; padding: 16px; border: none; border-radius: 15px; font-weight: 700; font-size: 16px; cursor: pointer; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);">
                Send OTP Now
            </button>
        </form>

        <p style="text-align: center; margin-top: 30px; font-size: 14px; color: #64748b;">
            Password yaad aa gaya? <a href="login.php" style="color: #2563eb; text-decoration: none; font-weight: 700;">Back to Login</a>
        </p>
    </div>
</div>

<?php include('footer.php'); ?>
