<?php
require_once __DIR__ . '/../config/db.php';

// Simple CLI helper to insert a test member and show result
$now = time();
$name = "Test User $now";
$email = "test.user.$now@example.com";
$phone = "0812" . rand(1000000,9999999);
$city = "Kota Test";
$password = 'TestPass123!';
$role = 'member';

try {
    // ensure unique email
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo "Email sudah ada, aborting.\n";
        exit(1);
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash, role, phone, city, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
    $stmt->execute([$name, $email, $hash, $role, $phone, $city]);
    $userId = $pdo->lastInsertId();

    // create wallet
    $pdo->prepare('INSERT INTO wallets (user_id, total_points, cash_balance) VALUES (?, 0, 0)')->execute([$userId]);

    echo "Inserted user id: $userId\n";

    $stmt = $pdo->prepare('SELECT id, full_name, email, phone, city, role, created_at FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode($row, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
    echo "Plain password: $password\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
