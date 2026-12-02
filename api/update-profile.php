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
$firstName = trim($_POST['first_name'] ?? '');
$lastName = trim($_POST['last_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');

if (empty($firstName)) {
    echo json_encode(['success' => false, 'error' => 'Imię jest wymagane']);
    exit;
}

$result = updateUserProfile($userId, $firstName, $lastName, $phone);
echo json_encode($result);
