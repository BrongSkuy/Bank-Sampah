<?php
require_once __DIR__ . '/../../app/middleware/auth.php';
require_once __DIR__ . '/../../app/Helpers/notify.php';
require_login();

header('Content-Type: application/json; charset=utf-8');
$user = bs_get_current_user();
if (!$user) { http_response_code(401); echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit; }

$subject = trim($_POST['subject'] ?? 'Profil Anda berhasil diperbarui');
$message = trim($_POST['message'] ?? sprintf("Halo %s,\nProfil Anda telah berhasil diperbarui pada %s.", $user['full_name'] ?? '', date('d M Y H:i')));

try {
    $sent = bs_notify_user($user['email'] ?? '', $subject, $message);
    echo json_encode(['success'=>true,'message'=>'Notifikasi dikirim','sent'=>$sent ? 1 : 0]);
    exit;
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Gagal mengirim notifikasi']);
    exit;
}

?>
