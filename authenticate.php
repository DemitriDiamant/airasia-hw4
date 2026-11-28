<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare(
    'SELECT userId, userName, password, role
     FROM USER WHERE userName = :username'
);

$stmt->execute(['username' => $username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    session_start();
    session_regenerate_id(true);

    $_SESSION = [];
    $_SESSION['userId'] = $user['userId'];
    $_SESSION['userName'] = $user['userName'];
    $_SESSION['role'] = $user['role'];

    header('Location: card-list.php');
    exit;
}

header('Location: login.php?error=1');
exit;
