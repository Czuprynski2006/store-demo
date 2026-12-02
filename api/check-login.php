<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

if (isLoggedIn()) {
    echo json_encode([
        'logged_in' => true,
        'user_name' => $_SESSION['user_name'] ?? 'Użytkownik',
        'user_email' => $_SESSION['user_email'] ?? ''
    ]);
} else {
    echo json_encode([
        'logged_in' => false
    ]);
}
