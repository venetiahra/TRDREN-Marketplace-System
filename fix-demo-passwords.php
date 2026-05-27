<?php
/**
 * TRDREN Market — Fix Demo User Passwords
 * ----------------------------------------
 * Run this ONCE in your browser: http://localhost/trdren-market/fix-demo-passwords.php
 * DELETE this file after running it.
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/app/Models/Database.php';

$db = Database::connect();

$users = [
    ['username' => 'admin',    'password' => 'admin123',    'role' => 'admin',    'approval_status' => 'approved'],
    ['username' => 'seller',   'password' => 'seller123',   'role' => 'seller',   'approval_status' => 'approved'],
    ['username' => 'customer', 'password' => 'customer123', 'role' => 'customer', 'approval_status' => 'approved'],
];

echo "<h2>TRDREN Market — Fix Demo Passwords</h2><pre>";

foreach ($users as $u) {
    $hash = password_hash($u['password'], PASSWORD_DEFAULT);

    // Check if user exists
    $check = $db->prepare("SELECT id FROM users WHERE username = :username");
    $check->execute([':username' => $u['username']]);
    $existing = $check->fetch();

    if ($existing) {
        $stmt = $db->prepare("UPDATE users SET password = :password, approval_status = :status WHERE username = :username");
        $stmt->execute([':password' => $hash, ':status' => $u['approval_status'], ':username' => $u['username']]);
        echo "✅ Updated: {$u['username']} / {$u['password']} (role: {$u['role']})\n";
    } else {
        $stmt = $db->prepare("INSERT INTO users (username, password, role, approval_status) VALUES (:username, :password, :role, :status)");
        $stmt->execute([':username' => $u['username'], ':password' => $hash, ':role' => $u['role'], ':status' => $u['approval_status']]);
        echo "✅ Created: {$u['username']} / {$u['password']} (role: {$u['role']})\n";
    }
}

echo "\n🎉 Done! Delete this file now: fix-demo-passwords.php\n</pre>";
