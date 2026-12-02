<?php
// Połączenie z bazą i ładowanie funkcji
require_once 'config.php';
require_once 'api/products.php';

$pageTitle = 'Koszyk - Excellent Store';
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- NAVBAR -->
    <?php include 'includes/navbar.php'; ?>

    <!-- CART PAGE -->
    <main class="main-content cart-page">
        <div class="cart-container">
            <!-- Cart Items -->
            <div class="cart-items-section">
                <div class="cart-header">
                    <h1>PRODUKTY W KOSZYKU</h1>
                    <button class="clear-cart-btn" id="clearCartBtn">
                        <i class="fas fa-trash"></i> Wyczyść
                    </button>
                </div>

                <div id="cartItemsContainer" class="cart-items-list">
                    <!-- Produkty będą ładowane przez JavaScript -->
                </div>

                <!-- Empty Cart Message -->
                <div id="emptyCartMessage" class="empty-cart" style="display: none;">
                    <i class="fas fa-shopping-cart"></i>
                    <h2>Twój koszyk jest pusty</h2>
                    <p>Dodaj produkty i wróć tutaj</p>
                    <a href="index.php" class="continue-shopping-btn">
                        <i class="fas fa-arrow-left"></i> Kontynuuj zakupy
                    </a>
                </div>
            </div>

            <!-- Cart Summary -->
            <div class="cart-summary-section">
                <div class="cart-summary">
                    <h2>Podsumowanie</h2>

                    <div class="summary-row">
                        <span>Suma</span>
                        <span id="subtotal">0,00 zł</span>
                    </div>

                    <div class="summary-row">
                        <span>VAT (23%)</span>
                        <span id="tax">0,00 zł</span>
                    </div>

                    <div class="summary-divider"></div>

                    <div class="summary-row summary-total">
                        <span>Razem</span>
                        <span id="total">0,00 zł</span>
                    </div>

                    <p class="shipping-info">Koszt dostawy w następnym kroku.</p>

                    <button class="checkout-btn" id="checkoutBtn">
                        <i class="fas fa-truck"></i> Dostawa i płatność
                    </button>

                    <a href="index.php" class="continue-shopping-link">
                        <i class="fas fa-arrow-left"></i> Kontynuuj zakupy
                    </a>
                </div>

                <!-- Payment Methods -->
                <div class="payment-methods">
                    <div class="payment-method">
                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 60'%3E%3Crect width='100' height='60' fill='%23000'/%3E%3Ctext x='50' y='35' font-size='20' fill='white' text-anchor='middle'%3EPAY%3C/text%3E%3C/svg%3E" alt="Przelew">
                        <span>Przelew bankowy</span>
                    </div>
                    <div class="payment-method">
                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 60'%3E%3Crect width='100' height='60' fill='%23000'/%3E%3Ctext x='50' y='35' font-size='20' fill='white' text-anchor='middle'%3ECOD%3C/text%3E%3C/svg%3E" alt="Pobranie">
                        <span>Pobranie</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="js/cart.js"></script>
    <script src="script.js"></script>
</body>
</html>
