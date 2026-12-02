<div class="product-card" data-product-id="<?php echo (int) $product['id']; ?>">
    <div class="product-image">
        <a href="product.php?id=<?php echo (int) $product['id']; ?>">
            <img src="<?php echo htmlspecialchars($product['image_url'] ?: 'img/logo.png', ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>">
        </a>
        <?php if ($product['is_new']): ?>
            <span class="badge badge-new">NOWY</span>
        <?php endif; ?>
        <?php if ($product['old_price']): ?>
            <span class="badge badge-sale">-<?php echo calculateDiscount($product['old_price'], $product['price']); ?>%</span>
        <?php endif; ?>
    </div>
    <div class="product-info">
        <p class="product-category"><?php echo htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8'); ?></p>
        <h3><a href="product.php?id=<?php echo (int) $product['id']; ?>"><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
        <div class="product-price">
            <span class="price"><?php echo formatPrice($product['price']); ?></span>
            <?php if ($product['old_price']): ?>
                <span class="old-price"><?php echo formatPrice($product['old_price']); ?></span>
            <?php endif; ?>
        </div>
        <?php if (in_array((int) $product['category_id'], [1, 2, 3], true)): ?>
            <a class="product-select-size" href="product.php?id=<?php echo (int) $product['id']; ?>">Wybierz rozmiar</a>
        <?php else: ?>
            <button class="add-to-cart-btn">Dodaj do koszyka</button>
        <?php endif; ?>
    </div>
</div>
