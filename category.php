<?php
require_once 'api/products.php';

$subcategoryId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);
$subcategory = $subcategoryId ? getSubcategory($subcategoryId) : null;

if ($subcategory) {
    $products = getProductsBySubcategory($subcategoryId, (int) $subcategory['category_id']);
    $pageTitle = $subcategory['name'] . ' - ' . $subcategory['category_name'];
} else {
    http_response_code(404);
    $pageTitle = 'Nie znaleziono kategorii';
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?> - Excellent</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <main class="main-content category-page">
        <?php if ($subcategory): ?>
            <nav class="category-breadcrumb" aria-label="Ścieżka nawigacji">
                <a href="index.php">Strona główna</a>
                <span aria-hidden="true">/</span>
                <span><?php echo htmlspecialchars($subcategory['category_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span aria-hidden="true">/</span>
                <span aria-current="page"><?php echo htmlspecialchars($subcategory['name'], ENT_QUOTES, 'UTF-8'); ?></span>
            </nav>

            <header class="category-header">
                <p><?php echo htmlspecialchars($subcategory['category_name'], ENT_QUOTES, 'UTF-8'); ?></p>
                <h1><?php echo htmlspecialchars($subcategory['name'], ENT_QUOTES, 'UTF-8'); ?></h1>
                <span>Liczba produktów: <?php echo count($products); ?></span>
            </header>

            <?php if ($products): ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <?php include 'includes/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="category-empty">
                    <h2>Brak produktów w tej kategorii</h2>
                    <p>Sprawdź pozostałe kategorie lub wróć na stronę główną.</p>
                    <a href="index.php">Wróć do sklepu</a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="category-empty">
                <h1>Nie znaleziono kategorii</h1>
                <p>Ta kategoria nie istnieje lub adres jest nieprawidłowy.</p>
                <a href="index.php">Wróć do sklepu</a>
            </div>
        <?php endif; ?>
    </main>

    <?php include 'includes/footer.php'; ?>
    <script src="js/cart.js"></script>
    <script src="script.js"></script>
</body>
</html>
