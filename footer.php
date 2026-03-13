<?php if(isset($popup) && $popup): ?>
<div id="discountPopup" class="popup-overlay">
    <div class="popup-card">
        <span class="close-popup" onclick="closePopup()">&times;</span>
        <img src="uploads/popup/<?php echo $popup['image_path']; ?>" class="popup-img" onerror="this.src='https://via.placeholder.com/350x150?text=Special+Discount+Inside'">
        
        <div class="popup-content-box">
            <h2><?php echo $popup['title']; ?></h2>
            <p><?php echo $popup['description']; ?></p>
            
            <div id="form-part">
                <input type="number" id="pop_mobile" class="popup-input" placeholder="WhatsApp Number Dalein" required>
                <button class="popup-btn" onclick="submitPopup()">Discount Code Payein 🔥</button>
            </div>

            <div id="coupon-part" class="coupon-display">
                <small>Aapka Code:</small><br>
                <strong><?php echo $popup['coupon_code']; ?></strong>
            </div>
        </div>
    </div>
</div>

<style>
    /* Popup Styles */
    .popup-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); z-index: 9999; justify-content: center; align-items: center; padding: 20px; }
    .popup-card { background: white; width: 100%; max-width: 360px; border-radius: 20px; position: relative; overflow: hidden; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.5); animation: popIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
    @keyframes popIn { from { transform: scale(0.5); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .close-popup { position: absolute; top: 10px; right: 15px; font-size: 28px; color: #333; cursor: pointer; z-index: 10; font-weight: bold; }
    .popup-img { width: 100%; height: 160px; object-fit: cover; }
    .popup-content-box { padding: 20px; }
    .popup-content-box h2 { margin: 0; font-size: 22px; color: #fb641b; font-weight: 800; }
    .popup-content-box p { font-size: 14px; color: #444; margin: 12px 0; line-height: 1.4; }
    .popup-input { width: 100%; padding: 12px; border: 2px solid #eee; border-radius: 10px; margin-bottom: 12px; box-sizing: border-box; outline: none; font-size: 15px; }
    .popup-input:focus { border-color: #fb641b; }
    .popup-btn { background: #232f3e; color: white; border: none; width: 100%; padding: 14px; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 16px; transition: 0.3s; }
    .popup-btn:active { transform: scale(0.98); }
    .coupon-display { display: none; background: #fff3e0; border: 2px dashed #fb641b; padding: 15px; font-size: 22px; color: #fb641b; margin-top: 10px; border-radius: 10px; }
</style>

<script>
    // 3 Second baad popup dikhana
    window.addEventListener('load', function() {
        if (!localStorage.getItem('vexro_popup_done')) {
            setTimeout(() => {
                document.getElementById('discountPopup').style.display = 'flex';
            }, 3000); 
        }
    });

    function closePopup() {
        document.getElementById('discountPopup').style.display = 'none';
        localStorage.setItem('vexro_popup_done', 'true');
    }

    function submitPopup() {
        const num = document.getElementById('pop_mobile').value;
        if(num.length < 10) { alert("Bhai sahi mobile number dalo!"); return; }
        
        // --- 🚀 UPDATE: Save Popup Lead to Database ---
        fetch('save_lead.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                mobile: num,
                name: 'Popup Visitor',
                email: 'popup@vexro.in',
                address: 'Interested in Discount Code'
            })
        });

        document.getElementById('form-part').style.display = 'none';
        document.getElementById('coupon-part').style.display = 'block';
    }
</script>
<?php endif; ?>

<style>
    footer { background: #0f172a; color: #94a3b8; padding: 60px 5% 20px; margin-top: 50px; font-family: 'Inter', sans-serif; }
    .footer-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; }
    .footer-col h4 { color: white; margin-bottom: 25px; font-size: 18px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }
    .footer-col p { font-size: 14px; line-height: 1.6; margin-bottom: 10px; }
    .footer-col ul { list-style: none; padding: 0; }
    .footer-col ul li { margin-bottom: 12px; }
    .footer-col ul li a { color: #94a3b8; text-decoration: none; font-size: 14px; transition: 0.3s ease; }
    .footer-col ul li a:hover { color: #2563eb; padding-left: 5px; }
    .social-links { display: flex; gap: 15px; margin-top: 25px; }
    .social-links a { color: white; background: rgba(255,255,255,0.05); width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 50%; transition: 0.3s; border: 1px solid rgba(255,255,255,0.1); }
    .social-links a:hover { background: #2563eb; transform: translateY(-3px); border-color: #2563eb; }
    .copy { text-align: center; margin-top: 50px; padding-top: 25px; border-top: 1px solid rgba(255,255,255,0.1); font-size: 13px; color: #64748b; }
    .contact-item { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 15px; font-size: 14px; }
    .contact-item i { color: #2563eb; margin-top: 4px; }
</style>

<footer>
    <div class="footer-grid">
        <div class="footer-col">
            <h4>VEXRO STORE</h4>
            <p>Premium Quality Clothing Manufacturer. We deliver style and comfort across India with a focus on durability and trend-setting designs.</p>
            <div class="social-links">
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://wa.me/919278180802"><i class="fa-brands fa-whatsapp"></i></a>
            </div>
        </div>
        
        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="sitemap.php">Sitemap</a></li>
            </ul>
        </div>
        
        <div class="footer-col">
            <h4>Support & Policy</h4>
            <ul>
                <?php
                try {
                    $stmt_footer = $conn->query("SELECT page_title, page_slug FROM site_pages");
                    while ($f_page = $stmt_footer->fetch(PDO::FETCH_ASSOC)) {
                        echo "<li><a href='page.php?slug=" . $f_page['page_slug'] . "'>" . htmlspecialchars($f_page['page_title']) . "</a></li>";
                    }
                } catch (Exception $e) {
                    echo '<li><a href="#">Privacy Policy</a></li>';
                    echo '<li><a href="#">Terms & Conditions</a></li>';
                    echo '<li><a href="#">Return Policy</a></li>';
                }
                ?>
                <li><a href="track_order.php">Track Order</a></li>
            </ul>
        </div>
        
        <div class="footer-col">
            <h4>Contact Info</h4>
            <div class="contact-item">
                <i class="fa-solid fa-location-dot"></i>
                <span>Shop no 7, Hodal, Faridabad<br>Pin Code: 121106, Haryana</span>
            </div>
            <div class="contact-item">
                <i class="fa-solid fa-envelope"></i>
                <span>info@vexro.in</span>
            </div>
            <div class="contact-item">
                <i class="fa-solid fa-phone"></i>
                <span>+91 9278180802</span>
            </div>
        </div>
    </div>
    
    <div class="copy">
        &copy; <?php echo date("Y"); ?> Vexro Store. Crafted with <i class="fa-solid fa-heart" style="color: #ef4444;"></i> for you.
    </div>
</footer>

<script>
document.addEventListener("DOMContentLoaded", function() {
    function logSession(action) {
        fetch('log_session.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: action })
        });
    }

    // Scroll tracking
    let scrolled = false;
    window.addEventListener('scroll', function() {
        if (!scrolled && window.scrollY > 800) {
            logSession("User Scrolled Deeply");
            scrolled = true;
        }
    });

    // Link/Button Click tracking
    document.addEventListener("click", function(e) {
        if (e.target.closest('a') || e.target.closest('button')) {
            let tag = e.target.closest('a') || e.target.closest('button');
            logSession("Clicked: " + tag.innerText.substring(0, 20));
        }
    });
});
</script>

</body>
</html>
