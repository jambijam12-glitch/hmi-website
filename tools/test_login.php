<?php
require __DIR__.'/../config.php';
header('Content-Type: text/plain; charset=utf-8');
$email = $_GET['email'] ?? ($_POST['email'] ?? '');
$pwd = $_GET['password'] ?? ($_POST['password'] ?? '');
if (!$email) {
    echo "Usage: /tools/test_login.php?email=admin@hmi.local&password=admin123\n";
    exit;
}
try {
    $pdo = db_connect();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if (!$u) {
        echo "No user found with email: $email\n";
        exit;
    }
    echo "Found user:\n";
    echo "ID: " . $u['id'] . "\n";
    echo "Name: " . $u['name'] . "\n";
    echo "Email: " . $u['email'] . "\n";
    echo "Role: " . $u['role'] . "\n";
    echo "Active: " . $u['active'] . "\n";
    echo "Password hash (start): " . substr($u['password'],0,40) . "...\n";
    // verify
    $ok = false;
    if (strpos($u['password'],'*') === 0) {
        $sha = substr($u['password'],1);
        $ok = (hash('sha512', $pwd) === $sha);
        echo "Using legacy SHA check\n";
    } else {
        if (function_exists('password_verify')) {
            $ok = password_verify($pwd, $u['password']);
        } else {
            echo "password_verify not available in this PHP build.\n";
        }
    }
    echo "Password verify with provided password: " . ($ok ? "MATCH\n" : "NO MATCH\n");
    if ($ok && $u['active']) echo "Login WOULD succeed (active=1)\n";
    elseif ($ok && !$u['active']) echo "Password correct but account is inactive.\n";
    else echo "Password incorrect or other issue.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
