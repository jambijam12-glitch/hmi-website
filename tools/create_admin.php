<?php
require __DIR__.'/../config.php';
header('Content-Type: text/plain; charset=utf-8');
try {
    $pdo = db_connect();
    // check existing admin
    $stmt = $pdo->query("SELECT id,email,role,active FROM users WHERE role='admin' LIMIT 1");
    $row = $stmt->fetch();
    $email = 'admin@hmi.local';
    $pass = 'admin123';
    if ($row) {
        echo "An admin account already exists: ".($row['email'] ?? 'unknown')."\n";
        echo "Updating its email to $email and resetting password to $pass...\n";
        $hash = hash_password($pass);
        $upd = $pdo->prepare("UPDATE users SET email=?, password=?, active=1 WHERE id=? LIMIT 1");
        $upd->execute([$email,$hash,$row['id']]);
        echo "Done. You can now login with $email / $pass\n";
        exit;
    }
    // no admin: create
    $hash = hash_password($pass);
    $ins = $pdo->prepare("INSERT INTO users (name,email,password,role,active) VALUES (?,?,?,?,1)");
    $ins->execute(['Admin HMI',$email,$hash,'admin']);
    echo "Created admin account: $email with password $pass\n";
    echo "Please login and immediately change the password, then delete this script (tools/create_admin.php)\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
