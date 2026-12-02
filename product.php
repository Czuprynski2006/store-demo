<?php
require_once 'api/products.php';

$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);
$detailProduct = $productId ? getProduct($productId) : null;

if (!$detailProduct) {
    http_response_code(404);
}

$pageTitle = $detailProduct ? $detailProduct['name'] : 'Nie znaleziono produktu';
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

    <main class="main-content product-page">
        <?php if ($detailProduct): ?>
            <nav class="category-breadcrumb" aria-label="Ścieżka nawigacji">
                <a href="index.php">Strona główna</a>
                <span aria-hidden="true">/</span>
                <span><?php echo htmlspecialchars($detailProduct['category_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                <?php if ($detailProduct['subcategory_id']): ?>
                    <span aria-hidden="true">/</span>
                    <a href="category.php?id=<?php echo (int) $detailProduct['subcategory_id']; ?>"><?php echo htmlspecialchars($detailProduct['subcategory_name'], ENT_QUOTES, 'UTF-8'); ?></a>
                <?php endif; ?>
                <span aria-hidden="true">/</span>
                <span aria-current="page"><?php echo htmlspecialchars($detailProduct['name'], ENT_QUOTES, 'UTF-8'); ?></span>
            </nav>

            <div class="product-detail">
                <div class="product-detail-image">
                    <img src="<?php echo htmlspecialchars($detailProduct['image_url'] ?: 'img/logo.png', ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($detailProduct['name'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="product-detail-info">
                    <p class="product-detail-category"><?php echo htmlspecialchars($detailProduct['category_name'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <h1><?php echo htmlspecialchars($detailProduct['name'], ENT_QUOTES, 'UTF-8'); ?></h1>
                    <div class="product-detail-price">
                        <span class="price"><?php echo formatPrice($detailProduct['price']); ?></span>
                        <?php if ($detailProduct['old_price']): ?>
                            <span class="old-price"><?php echo formatPrice($detailProduct['old_price']); ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($detailProduct['description'])): ?>
                        <p class="product-detail-description"><?php echo nl2br(htmlspecialchars($detailProduct['description'], ENT_QUOTES, 'UTF-8')); ?></p>
                    <?php endif; ?>

                    <form id="productForm"
                          data-id="<?php echo (int) $detailProduct['id']; ?>"
                          data-name="<?php echo htmlspecialchars($detailProduct['name'], ENT_QUOTES, 'UTF-8'); ?>"
                          data-price="<?php echo htmlspecialchars($detailProduct['price'], ENT_QUOTES, 'UTF-8'); ?>"
                          data-image="<?php echo htmlspecialchars($detailProduct['image_url'] ?: 'img/logo.png', ENT_QUOTES, 'UTF-8'); ?>">
                        <?php if (in_array((int) $detailProduct['category_id'], [1, 2, 3], true)): ?>
                            <fieldset class="product-sizes">
                                <legend>Rozmiar</legend>
                                <div class="product-size-options">
                                    <?php foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $size): ?>
                                        <label>
                                            <input type="radio" name="size" value="<?php echo $size; ?>" required>
                                            <span><?php echo $size; ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                                <p class="product-size-note">Rozmiary są przykładowe — ich dostępność nie jest jeszcze połączona z bazą.</p>
                            </fieldset>
                        <?php endif; ?>

                        <?php if ((int) $detailProduct['stock'] > 0): ?>
                            <label class="product-quantity-label" for="productQuantity">Ilość</label>
                            <div class="product-quantity-control">
                                <button type="button" id="decreaseProductQuantity" aria-label="Zmniejsz ilość">−</button>
                                <input class="product-quantity" id="productQuantity" name="quantity" type="number" min="1" max="<?php echo (int) $detailProduct['stock']; ?>" value="1" required>
                                <button type="button" id="increaseProductQuantity" aria-label="Zwiększ ilość">+</button>
                            </div>
                            <button type="submit" class="add-to-cart-btn product-detail-add">Dodaj do koszyka</button>
                        <?php else: ?>
                            <p class="product-unavailable">Produkt jest obecnie niedostępny.</p>
                            <button type="button" class="add-to-cart-btn product-detail-add" disabled>Niedostępny</button>
                        <?php endif; ?>
                        <p class="product-add-message" id="productAddMessage" role="status" aria-live="polite"></p>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="category-empty">
                <h1>Nie znaleziono produktu</h1>
                <p>Ten produkt nie istnieje lub adres jest nieprawidłowy.</p>
                <a href="index.php">Wróć do sklepu</a>
            </div>
        <?php endif; ?>
    </main>

    <?php include 'includes/footer.php'; ?>
    <script src="js/cart.js"></script>
    <script src="script.js"></script>
    <script src="js/product.js"></script>
</body>
</html>
