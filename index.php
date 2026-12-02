<?php
// Połączenie z bazą i ładowanie funkcji
require_once 'config.php';
require_once 'api/products.php';

// Pobierz kategorie i produkty
$categories = getCategories();
$featuredProducts = getFeaturedProducts(4);

// ID kategorii dla megamenu
$womensId = 1;      // Damskie
$mensId = 2;        // Męskie
$kidsId = 3;        // Dziecięce
$accessoriesId = 4; // Akcesoria

// Pobierz produkty dla każdej kategorii w megamenu
$womensProducts = getProductsByCategory($womensId, 4);
$mensProducts = getProductsByCategory($mensId, 4);
$kidsProducts = getProductsByCategory($kidsId, 4);
$accessoriesProducts = getProductsByCategory($accessoriesId, 4);

// Pobierz podkategorie
$womensSubcategories = getSubcategoriesByCategory($womensId);
$mensSubcategories = getSubcategoriesByCategory($mensId);
$kidsSubcategories = getSubcategoriesByCategory($kidsId);
$accessoriesSubcategories = getSubcategoriesByCategory($accessoriesId);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excellent - Sklep Odzieżowy Online</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="home-page">
    <!-- NAVBAR -->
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
                    <a href="#" class="nav-link">NOWOŚCI</a>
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
                                    <?php include 'includes/product-card-mini.php'; ?>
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
                                    <?php include 'includes/product-card-mini.php'; ?>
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
                                    <?php include 'includes/product-card-mini.php'; ?>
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
                                    <?php include 'includes/product-card-mini.php'; ?>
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

    <main class="main-content home-content">
        <section class="hero-banner">
            <a href="#featured-products">
                <img src="img/baner.png" alt="Odśwież swoją szafę — nowa kolekcja Excellent. Sprawdź polecane produkty.">
            </a>
        </section>

        <!-- POLECANE PRODUKTY (Z BAZY DANYCH) -->
        <section class="featured-products" id="featured-products">
            <div class="section-header">
                <h2>Polecane Produkty</h2>
                <p>Sprawdź nasze bestsellery</p>
            </div>
            <div class="products-grid">
                <?php foreach ($featuredProducts as $product): ?>
                    <?php include 'includes/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="js/cart.js"></script>
    <script src="script.js"></script>
</body>
</html>
