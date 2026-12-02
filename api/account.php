<?php
/**
 * ACCOUNT API - Funkcje panelu konta
 */

require_once __DIR__ . '/../config.php';

// ============================================
// GET USER ORDERS
// ============================================

function getUserOrders($userId) {
    global $conn;
    
    $stmt = $conn->prepare("
        SELECT 
            o.id,
            o.order_number,
            o.total_amount,
            o.status,
            o.created_at,
            COUNT(oi.id) as items_count
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        WHERE o.user_id = ?
        GROUP BY o.id
        ORDER BY o.created_at DESC
    ");
    
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    
    return $orders;
}

// ============================================
// GET ORDER DETAILS
// ============================================

function getOrderDetails($orderId, $userId) {
    global $conn;
    
    // Sprawdź czy zamówienie należy do użytkownika
    $checkStmt = $conn->prepare("SELECT id FROM orders WHERE id = ? AND user_id = ?");
    $checkStmt->bind_param("ii", $orderId, $userId);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows === 0) {
        return null;
    }
    
    // Pobierz szczegóły zamówienia
    $stmt = $conn->prepare("
        SELECT o.*, 
               u.email, u.first_name, u.last_name, u.phone
        FROM orders o
        JOIN users u ON o.user_id = u.id
        WHERE o.id = ? AND o.user_id = ?
    ");
    
    $stmt->bind_param("ii", $orderId, $userId);
    $stmt->execute();
    $orderResult = $stmt->get_result();
    
    $order = $orderResult->fetch_assoc();
    
    // Pobierz pozycje zamówienia
    $itemsStmt = $conn->prepare("
        SELECT oi.*, p.name, p.price, p.image_url
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = ?
    ");
    
    $itemsStmt->bind_param("i", $orderId);
    $itemsStmt->execute();
    $itemsResult = $itemsStmt->get_result();
    
    $items = [];
    while ($item = $itemsResult->fetch_assoc()) {
        $items[] = $item;
    }
    
    $order['items'] = $items;
    
    return $order;
}

// ============================================
// CREATE ORDER FROM CART
// ============================================

function createOrder($userId, $cartItems, $deliveryInfo) {
    global $conn;
    
    if (empty($cartItems)) {
        return ['success' => false, 'error' => 'Koszyk jest pusty'];
    }
    
    // Oblicz sumę
    $totalAmount = 0;
    foreach ($cartItems as $item) {
        $totalAmount += $item['price'] * $item['quantity'];
    }
    
    // Dodaj VAT
    $totalAmount = $totalAmount * 1.23;
    
    // Generuj numer zamówienia
    $orderNumber = 'ORD-' . time() . '-' . rand(1000, 9999);
    
    // Wstaw zamówienie
    $stmt = $conn->prepare("
        INSERT INTO orders (user_id, order_number, total_amount, delivery_info, status, created_at)
        VALUES (?, ?, ?, ?, 'pending', NOW())
    ");
    
    $deliveryJson = json_encode($deliveryInfo);
    $stmt->bind_param("isds", $userId, $orderNumber, $totalAmount, $deliveryJson);
    
    if (!$stmt->execute()) {
        return ['success' => false, 'error' => 'Błąd podczas tworzenia zamówienia'];
    }
    
    $orderId = $stmt->insert_id;
    
    // Wstaw pozycje zamówienia
    $insertStmt = $conn->prepare("
        INSERT INTO order_items (order_id, product_id, quantity, price, size)
        VALUES (?, ?, ?, ?, ?)
    ");
    
    foreach ($cartItems as $item) {
        $productId = $item['id'];
        $quantity = $item['quantity'];
        $price = $item['price'];
        $size = $item['size'] ?? 'XS';
        
        $insertStmt->bind_param("iidis", $orderId, $productId, $quantity, $price, $size);
        $insertStmt->execute();
    }
    
    return ['success' => true, 'order_id' => $orderId, 'order_number' => $orderNumber];
}

// ============================================
// FORMAT PRICE
// ============================================

// ============================================
// GET ORDER STATUS LABEL
// ============================================

function getOrderStatusLabel($status) {
    $statuses = [
        'pending' => 'Oczekujące',
        'confirmed' => 'Potwierdzone',
        'shipped' => 'Wysłane',
        'delivered' => 'Dostarczone',
        'cancelled' => 'Anulowane'
    ];
    
    return $statuses[$status] ?? $status;
}

// ============================================
// GET ORDER STATUS COLOR
// ============================================

function getOrderStatusColor($status) {
    $colors = [
        'pending' => '#FFA500',
        'confirmed' => '#4169E1',
        'shipped' => '#32CD32',
        'delivered' => '#228B22',
        'cancelled' => '#FF0000'
    ];
    
    return $colors[$status] ?? '#000000';
}
