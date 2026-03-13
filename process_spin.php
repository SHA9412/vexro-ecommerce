<?php
require_once('db.php');
session_start();

$input = json_decode(file_get_contents("php://input"), true);
$mobile = $input['mobile'] ?? '';

if(strlen($mobile) < 10) {
    echo json_encode(['status' => 'error', 'msg' => 'Invalid Mobile Number']);
    exit;
}

// 1. Check karo ki pichle 24 ghante mein is number ne spin kiya hai?
$check = $conn->prepare("SELECT id FROM spin_history WHERE mobile = ? AND created_at > NOW() - INTERVAL 1 DAY");
$check->execute([$mobile]);
if($check->fetch()) {
    echo json_encode(['status' => 'exists', 'msg' => 'Bhai, aap aaj ka spin kar chuke ho! Kal phir aana.']);
    exit;
}

// 2. Wheel ki settings fetch karo
$slots = $conn->query("SELECT * FROM spin_config WHERE status = 'active' ORDER BY slot_number ASC")->fetchAll(PDO::FETCH_ASSOC);

// 3. Probability ke hisab se Winner chunno
$winner_slot = null;
$total_prob = 0;
foreach($slots as $s) { $total_prob += $s['probability']; }
$random = rand(1, $total_prob);
$current = 0;

foreach($slots as $s) {
    $current += $s['probability'];
    if($random <= $current) {
        $winner_slot = $s;
        break;
    }
}

// 4. History mein save karo
$stmt = $conn->prepare("INSERT INTO spin_history (mobile, won_item, won_code) VALUES (?, ?, ?)");
$stmt->execute([$mobile, $winner_slot['label'], $winner_slot['coupon_code']]);

echo json_encode([
    'status' => 'success',
    'winner_index' => $winner_slot['slot_number'] - 1, // JS array 0 se shuru hoti hai
    'label' => $winner_slot['label'],
    'code' => $winner_slot['coupon_code']
]);
?>
