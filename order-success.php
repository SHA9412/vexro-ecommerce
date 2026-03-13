<?php
// URL se data nikalna (Jo order_process.php ne bheja hai)
$oid = $_GET['oid'] ?? 'VEX-2026-000';
$customer_name = $_GET['name'] ?? 'Customer';
$my_whatsapp = "917017981362"; 
$wa_message = "Hi Vexro! My Order ID is $oid. Please confirm my order.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed | Vexro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #2563eb; --success: #22c55e; --wa: #25d366; }
        body { font-family: 'Inter', sans-serif; background: #f0fdf4; margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; box-sizing: border-box; }
        
        /* Subtle Animation for Trust */
        @keyframes pop { 0% { transform: scale(0.9); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }

        .card { 
            background: white; padding: 30px; border-radius: 25px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.08); width: 100%; 
            max-width: 450px; text-align: center; border: 2px solid #dcfce7;
            animation: pop 0.4s ease-out;
        }
        
        .check-icon { font-size: 70px; color: var(--success); margin-bottom: 15px; }
        h1 { font-size: 26px; color: #166534; margin: 0; font-weight: 900; }
        p { color: #64748b; font-size: 14px; margin: 10px 0 25px; line-height: 1.6; }
        
        .order-id-box { 
            background: #f8fafc; padding: 18px; border-radius: 15px; 
            border: 2px dashed #cbd5e1; margin-bottom: 25px; 
            position: relative; overflow: hidden;
        }
        .order-id-box::after { content: 'CONFIRMED'; position: absolute; top: 5px; right: -20px; background: var(--success); color: white; font-size: 8px; padding: 2px 20px; transform: rotate(45deg); font-weight: bold; }
        
        .order-id-box small { display: block; font-size: 11px; color: #94a3b8; text-transform: uppercase; font-weight: 800; margin-bottom: 5px; }
        .order-id-box span { font-size: 22px; font-weight: 900; color: #1e293b; letter-spacing: 1.5px; }

        .btn { display: flex; align-items: center; justify-content: center; gap: 10px; text-decoration: none; padding: 16px; border-radius: 14px; font-weight: 700; font-size: 15px; margin-bottom: 12px; transition: 0.3s; }
        
        .btn-wa { background: var(--wa); color: white; box-shadow: 0 8px 20px rgba(37, 211, 102, 0.2); }
        .btn-wa:hover { background: #1eb956; }
        .btn-wa:active { transform: scale(0.96); }

        .btn-home { background: #f1f5f9; color: #475569; }
        .btn-home:hover { background: #e2e8f0; }
        .btn-home:active { transform: scale(0.96); }

        .steps-info { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-top: 25px; border-top: 1px solid #f1f5f9; padding-top: 20px; }
        .step { font-size: 10px; color: #94a3b8; font-weight: 600; }
        .step i { display: block; font-size: 18px; color: #cbd5e1; margin-bottom: 5px; }
        .step.active i { color: var(--success); }
    </style>
</head>
<body>

<div class="card">
    <div class="check-icon"><i class="fa-solid fa-circle-check"></i></div>
    <h1>Thank You!</h1>
    <p>Hi <b><?php echo htmlspecialchars($customer_name); ?></b>, aapka order receive ho gaya hai. Hum jaldi hi aapse contact karenge!</p>

    <div class="order-id-box">
        <small>Tracking Order ID</small>
        <span><?php echo htmlspecialchars($oid); ?></span>
    </div>

    <a href="https://wa.me/<?php echo $my_whatsapp; ?>?text=<?php echo urlencode($wa_message); ?>" class="btn btn-wa">
        <i class="fa-brands fa-whatsapp fa-xl"></i> Confirm on WhatsApp
    </a>

    <a href="index.php" class="btn btn-home">
        <i class="fa-solid fa-cart-shopping"></i> Continue Shopping
    </a>

    <div class="steps-info">
        <div class="step active"><i class="fa-solid fa-file-invoice"></i>Placed</div>
        <div class="step"><i class="fa-solid fa-box-open"></i>Packed</div>
        <div class="step"><i class="fa-solid fa-truck"></i>Shipped</div>
    </div>
</div>

</body>
</html>
