<?php
/**
 * AUTH API - Funkcje autentykacji
 */

require_once __DIR__ . '/../config.php';

// ============================================
// REGISTER USER
// ============================================

function registerUser($email, $password, $firstName, $lastName, $phone = '') {
    global $conn;
    
    // Sprawdź czy email już istnieje
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows > 0) {
        return ['success' => false, 'error' => 'Ten email jest już zarejestrowany'];
    }
    
    // Hash hasła
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Wstaw użytkownika
    $stmt = $conn->prepare("INSERT INTO users (email, password, first_name, last_name, phone, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssss", $email, $hashedPassword, $firstName, $lastName, $phone);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Konto zostało utworzone! Zaloguj się.'];
    } else {
        return ['success' => false, 'error' => 'Błąd podczas tworzenia konta'];
    }
}

// ============================================
// LOGIN USER
// ============================================

function loginUser($email, $password) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT id, email, first_name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        return ['success' => false, 'error' => 'Email lub hasło jest błędne'];
    }
    
    $user = $result->fetch_assoc();
    
    if (!password_verify($password, $user['password'])) {
        return ['success' => false, 'error' => 'Email lub hasło jest błędne'];
    }
    
    // Ustaw sesję
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['first_name'];
    $_SESSION['logged_in'] = true;
    
    return ['success' => true, 'message' => 'Zalogowano pomyślnie'];
}

// ============================================
// GET USER INFO
// ============================================

function getUserInfo($userId) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT id, email, first_name, last_name, phone, created_at FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_assoc();
}

// ============================================
// UPDATE USER PROFILE
// ============================================

function updateUserProfile($userId, $firstName, $lastName, $phone) {
    global $conn;
    
    $stmt = $conn->prepare("UPDATE users SET first_name = ?, last_name = ?, phone = ? WHERE id = ?");
    $stmt->bind_param("sssi", $firstName, $lastName, $phone, $userId);
    
    if ($stmt->execute()) {
        $_SESSION['user_name'] = $firstName;
        return ['success' => true, 'message' => 'Profil zaktualizowany'];
    } else {
        return ['success' => false, 'error' => 'Błąd podczas aktualizacji profilu'];
    }
}

// ============================================
// CHANGE PASSWORD
// ============================================

function changePassword($userId, $oldPassword, $newPassword) {
    global $conn;
    
    // Pobierz aktualne hasło
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if (!password_verify($oldPassword, $user['password'])) {
        return ['success' => false, 'error' => 'Stare hasło jest błędne'];
    }
    
    // Ustaw nowe hasło
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $updateStmt->bind_param("si", $hashedPassword, $userId);
    
    if ($updateStmt->execute()) {
        return ['success' => true, 'message' => 'Hasło zostało zmienione'];
    } else {
        return ['success' => false, 'error' => 'Błąd podczas zmiany hasła'];
    }
}

// ============================================
// LOGOUT
// ============================================

function logoutUser() {
    session_destroy();
    return ['success' => true, 'message' => 'Wylogowano pomyślnie'];
}

// ============================================
// IS LOGGED IN
// ============================================

function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}
