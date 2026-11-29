<?php
/**
 * Authenticate a user with a prepared statement and password_verify().
 * Creates a session only after successful authentication.
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

start_app_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    header('Location: login.php?error=1');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT userId, userName, password, role
     FROM USER
     WHERE userName = :userName'
);
$stmt->execute([':userName' => $username]);
$user = $stmt->fetch();

if ($user === false || !password_verify($password, (string) $user['password'])) {
    header('Location: login.php?error=1');
    exit;
}

session_regenerate_id(true);
$_SESSION['userId'] = (int) $user['userId'];
$_SESSION['userName'] = (string) $user['userName'];
$_SESSION['role'] = (string) $user['role'];

header('Location: card-list.php');
exit;
