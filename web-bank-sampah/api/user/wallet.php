<?php
require_once __DIR__ . '/../../app/middleware/auth.php';
require_login();
header('Content-Type: application/json');
$user = bs_get_current_user();
if (!$user) { http_response_code(401); echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit; }

try{
    $stmt = $pdo->prepare('SELECT total_points, cash_balance FROM wallets WHERE user_id = ?');
    $stmt->execute([$user['id']]);
    $row = $stmt->fetch();
    if (!$row) { echo json_encode(['success'=>false,'message'=>'Wallet not found']); exit; }
    echo json_encode(['success'=>true,'data'=>$row]);
    exit;
}catch(Exception $e){ http_response_code(500); echo json_encode(['success'=>false,'message'=>'Server error']); exit; }

?>
