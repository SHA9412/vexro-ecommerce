<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
// Agar user pehle se login hai toh dashboard bhej do
if (isset($_SESSION['customer_id'])) { header("Location: dashboard.php"); exit(); }
include('header.php'); 
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div style="max-width: 450px; margin: 40px auto; padding: 20px; font-family: 'Inter', sans-serif;">
    <div style="background: white; padding: 40px; border-radius: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); border: 1px solid #f1f5f9;">
        
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="font-size: 40px; margin-bottom: 10px;">👋</div>
            <h2 style="color: #0f172a; font-size: 28px; font-weight: 800; margin-bottom: 5px;">Welcome Back!</h2>
            <p style="color: #64748b; font-size: 14px;">Hume khushi hai aap wapas aaye!</p>
        </div>

        <?php if(isset($_GET['error'])): ?>
            <p style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 10px; font-size: 13px; text-align: center; font-weight: 600;"><?php echo $_GET['error']; ?></p>
        <?php endif; ?>

        <?php if(isset($_GET['msg'])): ?>
            <p style="background: #dcfce7; color: #15803d; padding: 12px; border-radius: 10px; font-size: 13px; text-align: center; font-weight: 600;"><?php echo $_GET['msg']; ?></p>
        <?php endif; ?>

        <form action="auth_logic.php?action=login" method="POST">
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 700; margin-bottom: 8px; color: #475569; font-size: 13px;">PHONE OR EMAIL ADDRESS</label>
                <input type="text" name="phone" required placeholder="Enter mobile or email" 
                style="width: 100%; padding: 16px; border-radius: 15px; border: 1.5px solid #e2e8f0; outline: none; font-size: 16px; box-sizing: border-box; -webkit-appearance: none;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: 700; margin-bottom: 8px; color: #475569; font-size: 13px;">PASSWORD</label>
                <input type="password" name="password" required placeholder="••••••••" 
                style="width: 100%; padding: 16px; border-radius: 15px; border: 1.5px solid #e2e8f0; outline: none; font-size: 16px; box-sizing: border-box; -webkit-appearance: none;">
            </div>

            <div style="text-align: right; margin-bottom: 25px;">
                <a href="forgot_password.php" style="color: #2563eb; font-size: 13px; text-decoration: none; font-weight: 700;">Forgot Password?</a>
            </div>

            <button type="submit" style="width: 100%; background: #0f172a; color: white; padding: 18px; border: none; border-radius: 18px; font-weight: 700; font-size: 16px; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">Login Now</button>
        </form>

        <p style="text-align: center; margin-top: 25px; font-size: 14px; color: #64748b;">
            Don't have an account? <a href="signup.php" style="color: #2563eb; text-decoration: none; font-weight: 700;">Sign Up</a>
        </p>
    </div>
</div>

<?php if(isset($_SESSION['customer_id']) && !isset($_SESSION['welcome_notified'])): ?>
<script>
    Swal.fire({
        title: 'Thank You for Login! ❤️',
        text: 'Welcome back, <?php echo htmlspecialchars($_SESSION['customer_name']); ?>. Hum aapki behtarin service ke liye hamesha taiyar hain!',
        icon: 'success',
        confirmButtonText: 'Great!',
        confirmButtonColor: '#0f172a'
    });
</script>
<?php $_SESSION['welcome_notified'] = true; endif; ?>

<?php include('footer.php'); ?>
