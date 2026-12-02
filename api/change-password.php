<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Nie zalogowano']);
    exit;
}

$userId = $_SESSION['user_id'];
$oldPassword = $_POST['old_password'] ?? '';
$newPassword = $_POST['new_password'] ?? '';
$confirmPassword = $_POST['confirm_new_password'] ?? '';

if (empty($oldPassword) || empty($newPassword)) {
    echo json_encode(['success' => false, 'error' => 'Podaj wszystkie hasła']);
    exit;
}

if ($newPassword !== $confirmPassword) {
    echo json_encode(['success' => false, 'error' => 'Nowe hasła się nie zgadzają']);
    exit;
}

if (strlen($newPassword) < 6) {
    echo json_encode(['success' => false, 'error' => 'Hasło musi mieć co najmniej 6 znaków']);
    exit;
}

$result = changePassword($userId, $oldPassword, $newPassword);
echo json_encode($result);
