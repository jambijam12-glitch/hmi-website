<?php
// config.php - database and common helpers
session_start();

// Detect environment (local vs production)
$is_local = ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_NAME'] === '127.0.0.1');

// Base path for the app. Set to '' if app is deployed at web root.
if (!defined('BASE_PATH')) {
    if ($is_local) {
        define('BASE_PATH', '/hmi.adiwangsaa');
    } else {
        // InfinityFree: update this based on your account folder name
        // If you use a subdomain, set this to empty string: ''
        define('BASE_PATH', '');
    }
}

function base_url($path = '') {
    $p = rtrim(BASE_PATH, '/');
    if ($path === '' || $path === '/') return $p === '' ? '/' : $p . '/';
    return $p . '/' . ltrim($path, '/');
}

$config = [
    'db_host' => $is_local ? '127.0.0.1' : 'localhost',  // InfinityFree usually uses 'localhost'
    'db_name' => $is_local ? 'hmi_adiwangsa' : 'YOUR_INFINITYFREE_DB_NAME',  // Change this!
    'db_user' => $is_local ? 'root' : 'YOUR_INFINITYFREE_DB_USER',  // Change this!
    'db_pass' => $is_local ? '' : 'YOUR_INFINITYFREE_DB_PASS',  // Change this!
];

function db_connect() {
    global $config;
    static $pdo = null;
    if ($pdo) return $pdo;
    $dsn = "mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4";
    try {
        $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (Exception $e) {
        die('DB Connection failed: ' . $e->getMessage());
    }
    return $pdo;
}

function is_logged_in() {
    return isset($_SESSION['user']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: ' . base_url('login.php'));
        exit;
    }
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function hash_password($pwd) {
    return password_hash($pwd, PASSWORD_DEFAULT);
}

function verify_password($pwd, $hash) {
    // support legacy SHA2(*) format from init.sql if present
    if (strpos($hash, '*') === 0) {
        $sha = substr($hash,1);
        return hash('sha512', $pwd) === $sha;
    }
    return password_verify($pwd, $hash);
}

// create default admin if none exists
function ensure_default_admin() {
    $pdo = db_connect();
    $stmt = $pdo->query("SELECT COUNT(*) as c FROM users WHERE role='admin'");
    $row = $stmt->fetch();
    if ($row && $row['c'] == 0) {
        $pass = 'admin123';
        $hash = hash_password($pass);
        $ins = $pdo->prepare("INSERT INTO users (name,email,password,role,active) VALUES (?,?,?,?,1)");
        $ins->execute(['Admin HMI','admin@hmi.local',$hash,'admin']);
    }
}

// call on every request to make sure admin exists
try { ensure_default_admin(); } catch (Exception $e) { /* ignore during setup */ }
