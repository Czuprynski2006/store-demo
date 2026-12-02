<?php
/**
 * API: POBIERANIE PRODUKTÓW
 * Funkcje do dynamicznego ładowania produktów z bazy
 */

require_once __DIR__ . '/../config.php';

/**
 * Pobierz produkty z bazy
 * @param int $limit - liczba produktów
 * @param int $offset - początek
 * @return array
 */
function getProducts($limit = 12, $offset = 0) {
    global $conn;
    
    $query = "
        SELECT 
            p.id,
            p.name,
            p.slug,
            p.description,
            p.price,
            p.old_price,
            p.stock,
            p.image_url,
            p.is_new,
            p.is_sale,
            c.name as category_name,
            c.slug as category_slug
        FROM products p
        JOIN categories c ON p.category_id = c.id
        ORDER BY p.created_at DESC
        LIMIT ? OFFSET ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    
    return $products;
}

/**
 * Pobierz produkty polecane
 * @param int $limit - liczba produktów
 * @return array
 */
function getFeaturedProducts($limit = 12) {
    global $conn;
    
    $query = "
        SELECT 
            p.id,
            p.name,
            p.slug,
            p.description,
            p.price,
            p.old_price,
            p.stock,
            p.category_id,
            p.image_url,
            p.is_new,
            p.is_sale,
            c.name as category_name,
            c.slug as category_slug
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.is_featured = TRUE
        ORDER BY p.created_at DESC
        LIMIT ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    
    return $products;
}

/**
 * Pobierz nowe produkty
 * @param int $limit - liczba produktów
 * @return array
 */
function getNewProducts($limit = 12) {
    global $conn;
    
    $query = "
        SELECT 
            p.id,
            p.name,
            p.slug,
            p.description,
            p.price,
            p.old_price,
            p.stock,
            p.image_url,
            p.is_new,
            p.is_sale,
            c.name as category_name,
            c.slug as category_slug
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.is_new = TRUE
        ORDER BY p.created_at DESC
        LIMIT ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    
    return $products;
}

/**
 * Pobierz produkty z konkretnej kategorii
 * @param int $category_id - ID kategorii
 * @param int $limit - liczba produktów
 * @return array
 */
function getProductsByCategory($category_id, $limit = 4) {
    global $conn;
    
    $query = "
        SELECT 
            p.id,
            p.name,
            p.slug,
            p.description,
            p.price,
            p.old_price,
            p.stock,
            p.image_url,
            p.is_new,
            p.is_sale
        FROM products p
        WHERE p.category_id = ?
        LIMIT ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $category_id, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    
    return $products;
}

/**
 * Pobierz kategorie
 * @return array
 */
function getCategories() {
    global $conn;
    
    $query = "
        SELECT id, name, slug, description, image_url
        FROM categories
        ORDER BY id ASC
    ";
    
    $result = $conn->query($query);
    
    $categories = [];
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
    
    return $categories;
}

/**
 * Pobierz podkategorie dla kategorii
 * @param int $category_id - ID kategorii
 * @return array
 */
function getSubcategoriesByCategory($category_id) {
    global $conn;
    
    $query = "
        SELECT id, name, slug
        FROM subcategories
        WHERE category_id = ?
        ORDER BY id ASC
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $subcategories = [];
    while ($row = $result->fetch_assoc()) {
        $subcategories[] = $row;
    }
    
    return $subcategories;
}

function getSubcategory($subcategory_id) {
    global $conn;

    $stmt = $conn->prepare("
        SELECT s.id, s.name, s.category_id, c.name AS category_name
        FROM subcategories s
        JOIN categories c ON c.id = s.category_id
        WHERE s.id = ?
    ");
    $stmt->bind_param("i", $subcategory_id);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}

function getProductsBySubcategory($subcategory_id, $category_id) {
    global $conn;

    $stmt = $conn->prepare("
        SELECT p.id, p.name, p.price, p.old_price, p.image_url, p.is_new, p.category_id,
               c.name AS category_name
        FROM products p
        JOIN categories c ON c.id = p.category_id
        WHERE p.subcategory_id = ? AND p.category_id = ?
        ORDER BY p.created_at DESC, p.id DESC
    ");
    $stmt->bind_param("ii", $subcategory_id, $category_id);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

/**
 * Pobierz pojedynczy produkt
 * @param int $product_id - ID produktu
 * @return array|null
 */
function getProduct($product_id) {
    global $conn;
    
    $query = "
        SELECT 
            p.id,
            p.name,
            p.slug,
            p.description,
            p.price,
            p.old_price,
            p.stock,
            p.image_url,
            p.is_new,
            p.is_sale,
            p.category_id,
            s.id as subcategory_id,
            s.name as subcategory_name,
            c.name as category_name,
            c.slug as category_slug
        FROM products p
        JOIN categories c ON p.category_id = c.id
        LEFT JOIN subcategories s ON s.id = p.subcategory_id AND s.category_id = p.category_id
        WHERE p.id = ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_assoc();
}

/**
 * Formatuj ceny
 * @param float $price - cena
 * @return string
 */
function formatPrice($price) {
    return number_format($price, 2, ',', ' ') . ' zł';
}

/**
 * Oblicz procent rabatu
 * @param float $old_price - stara cena
 * @param float $price - nowa cena
 * @return int
 */
function calculateDiscount($old_price, $price) {
    if ($old_price == 0) return 0;
    return round((($old_price - $price) / $old_price) * 100);
}

?>
