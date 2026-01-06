<?php
// CLI script to simulate an authenticated admin request to the members API
if (session_status() === PHP_SESSION_NONE) session_start();
// set a fake admin session
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'admin';
// make API return JSON
$_SERVER['HTTP_ACCEPT'] = 'application/json';
$_SERVER['REQUEST_METHOD'] = 'GET';

// include the API (it will output JSON and exit)
require __DIR__ . '/../api/admin/members.php';
