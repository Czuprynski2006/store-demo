<?php
/**
 * NAVBAR - Wspólny dla wszystkich stron
 * Wymagane zmienne z index.php:
 * - $womensSubcategories, $mensSubcategories, $kidsSubcategories, $accessoriesSubcategories
 * - $womensProducts, $mensProducts, $kidsProducts, $accessoriesProducts
 */

// Jeśli zmienne nie są ustawione, pobierz je
if (!isset($womensSubcategories)) {
    require_once __DIR__ . '/../api/products.php';
    
    $womensSubcategories = getSubcategoriesByCategory(1);
    $mensSubcategories = getSubcategoriesByCategory(2);
    $kidsSubcategories = getSubcategoriesByCategory(3);
    $accessoriesSubcategories = getSubcategoriesByCategory(4);
    
    $womensProducts = getProductsByCategory(1, 4);
    $mensProducts = getProductsByCategory(2, 4);
    $kidsProducts = getProductsByCategory(3, 4);
    $accessoriesProducts = getProductsByCategory(4, 4);
}
?>

<nav class="navbar">
    <div class="navbar-container">
        <!-- Logo -->
        <div class="navbar-logo">
            <a href="index.php">
                <img src="img/logo.png" alt="Excellent Logo" class="logo-img">
            </a>
        </div>

        <!-- Menu Nawigacyjne -->
        <ul class="nav-menu" id="nav-menu">
            <li class="nav-item">
                <a href="index.php" class="nav-link">NOWOŚCI</a>
            </li>

            <!-- MEGAMENU: DAMSKIE -->
            <li class="nav-item has-megamenu">
                <a href="#" class="nav-link">DAMSKIE</a>
                <div class="megamenu">
                    <div class="megamenu-container">
                        <div class="megamenu-categories">
                            <h4>Kategorie</h4>
                            <ul>
                                <?php foreach ($womensSubcategories as $subcat): ?>
                                    <li><a href="category.php?id=<?php echo $subcat['id']; ?>"><?php echo htmlspecialchars($subcat['name']); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="megamenu-products">
                            <?php foreach ($womensProducts as $product): ?>
                                <?php include __DIR__ . '/product-card-mini.php'; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </li>

            <!-- MEGAMENU: MĘSKIE -->
            <li class="nav-item has-megamenu">
                <a href="#" class="nav-link">MĘSKIE</a>
                <div class="megamenu">
                    <div class="megamenu-container">
                        <div class="megamenu-categories">
                            <h4>Kategorie</h4>
                            <ul>
                                <?php foreach ($mensSubcategories as $subcat): ?>
                                    <li><a href="category.php?id=<?php echo $subcat['id']; ?>"><?php echo htmlspecialchars($subcat['name']); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="megamenu-products">
                            <?php foreach ($mensProducts as $product): ?>
                                <?php include __DIR__ . '/product-card-mini.php'; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </li>

            <!-- MEGAMENU: DZIECIĘCE -->
            <li class="nav-item has-megamenu">
                <a href="#" class="nav-link">DZIECIĘCE</a>
                <div class="megamenu">
                    <div class="megamenu-container">
                        <div class="megamenu-categories">
                            <h4>Kategorie</h4>
                            <ul>
                                <?php foreach ($kidsSubcategories as $subcat): ?>
                                    <li><a href="category.php?id=<?php echo $subcat['id']; ?>"><?php echo htmlspecialchars($subcat['name']); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="megamenu-products">
                            <?php foreach ($kidsProducts as $product): ?>
                                <?php include __DIR__ . '/product-card-mini.php'; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </li>

            <!-- MEGAMENU: AKCESORIA -->
            <li class="nav-item has-megamenu">
                <a href="#" class="nav-link">AKCESORIA</a>
                <div class="megamenu">
                    <div class="megamenu-container">
                        <div class="megamenu-categories">
                            <h4>Kategorie</h4>
                            <ul>
                                <?php foreach ($accessoriesSubcategories as $subcat): ?>
                                    <li><a href="category.php?id=<?php echo $subcat['id']; ?>"><?php echo htmlspecialchars($subcat['name']); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="megamenu-products">
                            <?php foreach ($accessoriesProducts as $product): ?>
                                <?php include __DIR__ . '/product-card-mini.php'; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">PROMOCJE</a>
            </li>
        </ul>

        <!-- Search Bar + Ikony -->
        <div class="navbar-right">
            <form class="search-form">
                <input 
                    type="text" 
                    class="search-input" 
                    placeholder="Szukaj..."
                    id="searchInput"
                    aria-label="Szukaj"
                >
                <button type="submit" class="search-btn" aria-label="Szukaj">
                    <i class="fas fa-search"></i>
                </button>
            </form>

            <div class="navbar-icons">
                <a href="login.php" class="icon-link" title="Moje konto">
                    <i class="far fa-user"></i>
                </a>
                <a href="cart.php" class="icon-link cart-icon" title="Koszyk">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="badge cart-badge">0</span>
                </a>
            </div>
        </div>

        <!-- Hamburger Menu (Mobile) -->
        <button type="button" class="hamburger" aria-label="Otwórz menu" aria-controls="nav-menu" aria-expanded="false">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>
    </div>
</nav>
