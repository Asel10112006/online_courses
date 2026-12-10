<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = getenv("DB_HOST") ?: "localhost";
$dbname = getenv("DB_NAME") ?: "courses_db";
$user = getenv("DB_USER") ?: "root";
$pass = getenv("DB_PASS") ?: "";
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("Дерекқорға қосылу қатесі.");
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function isLoggedIn() { return isset($_SESSION['user_id']); }
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}
function canEdit($ownerId) {
    return isLoggedIn() && ($_SESSION['user_id'] == $ownerId || ($_SESSION['role'] ?? '') === 'admin');
}
