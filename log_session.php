<?php
require_once('db.php');
session_start();
$sid = session_id();

$data = json_decode(file_get_contents("php://input"), true);
$ip = $_SERVER['REMOTE_ADDR'];

if($data) {
    $stmt = $conn->prepare("INSERT INTO user_sessions (session_id, ip_address, source, current_page, last_action) 
        VALUES (:sid, :ip, :src, :page, :act) 
        ON DUPLICATE KEY UPDATE 
        current_page = VALUES(current_page), 
        last_action = VALUES(last_action),
        stay_duration = stay_duration + 5"); // Har hit par time badhega
        
    $stmt->execute([
        ':sid' => $sid,
        ':ip' => $ip,
        ':src' => $data['source'],
        ':page' => $data['page'],
        ':act' => $data['action']
    ]);
}
?>
