<?php
function send_automated_email($event_name, $customer_email, $data = []) {
    global $conn;
    if (empty($customer_email)) return false;

    try {
        $stmt = $conn->prepare("SELECT * FROM email_settings WHERE event_name = ?");
        $stmt->execute([$event_name]);
        $template = $stmt->fetch(PDO::FETCH_ASSOC);
        if(!$template) return false;

        $subject = $template['subject'];
        $message_body = $template['message_body'];
        $banner = !empty($template['banner_url']) ? $template['banner_url'] : 'https://vexro.in/assets/default-banner.jpg';
        $footer = $template['footer_text'] ?? '© 2026 VEXRO. All Rights Reserved.';

        // Replace Shortcodes
        foreach($data as $key => $value) {
            $message_body = str_replace("{".$key."}", $value, $message_body);
            $subject = str_replace("{".$key."}", $value, $subject);
        }

        // 📧 PROFESSIONAL HTML TEMPLATE
        $full_html = '
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: auto; border: 1px solid #eee; border-radius: 10px; overflow: hidden;">
            <div style="width: 100%; height: auto;">
                <img src="'.$banner.'" alt="VEXRO" style="width: 100%; display: block;">
            </div>
            
            <div style="padding: 30px; line-height: 1.6; color: #333;">
                <h2 style="color: #0f172a; margin-top: 0;">'.$subject.'</h2>
                <div style="font-size: 15px;">'.nl2br($message_body).'</div>
                
                <div style="text-align: center; margin-top: 30px;">
                    <a href="'.$template['button_url'].'" style="background: #2563eb; color: #ffffff; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">
                        '.$template['button_text'].'
                    </a>
                </div>
            </div>

            <div style="background: #f8fafc; padding: 20px; text-align: center; border-top: 1px solid #eee;">
                <p style="font-size: 12px; color: #64748b; margin: 0;">'.$footer.'</p>
                <div style="margin-top: 10px;">
                    <a href="https://instagram.com/vexro" style="margin: 0 5px;"><img src="https://cdn-icons-png.flaticon.com/512/174/174855.png" width="20"></a>
                    <a href="https://wa.me/91XXXXXXXXXX" style="margin: 0 5px;"><img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" width="20"></a>
                </div>
            </div>
        </div>';

        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: VEXRO <info@vexro.in>" . "\r\n";
        $headers .= "Reply-To: info@vexro.in" . "\r\n";

        return mail($customer_email, $subject, $full_html, $headers);
    } catch (Exception $e) { return false; }
}
?>
