<a class="product-card-mini" href="product.php?id=<?php echo (int) $product['id']; ?>">
    <img src="<?php echo htmlspecialchars($product['image_url'] ?: 'img/logo.png', ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>">
    <h5><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></h5>
    <p class="price"><?php echo formatPrice($product['price']); ?></p>
</a>
