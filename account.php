<?php
session_start();
require_once 'config.php';
require_once 'api/auth.php';
require_once 'api/account.php';
require_once 'api/products.php';

// Jeśli nie zalogowany, przejdź do logowania
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$userInfo = getUserInfo($userId);
$orders = getUserOrders($userId);

$pageTitle = 'Moje Konto - Excellent Store';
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

    <!-- ACCOUNT PAGE -->
    <main class="main-content account-page">
        <div class="account-container">
            <!-- Sidebar -->
            <aside class="account-sidebar">
                <div class="account-user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h2><?php echo htmlspecialchars($userInfo['first_name']); ?></h2>
                    <p><?php echo htmlspecialchars($userInfo['email']); ?></p>
                </div>

                <nav class="account-menu">
                    <a href="#" class="account-menu-item active" data-section="profile">
                        <i class="fas fa-user"></i>
                        <span>Profil</span>
                    </a>
                    <a href="#" class="account-menu-item" data-section="orders">
                        <i class="fas fa-box"></i>
                        <span>Historia zamówień</span>
                        <?php if (!empty($orders)): ?>
                            <span class="badge"><?php echo count($orders); ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="#" class="account-menu-item" data-section="password">
                        <i class="fas fa-lock"></i>
                        <span>Zmień hasło</span>
                    </a>
                    <a href="api/logout.php" class="account-menu-item logout">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Wyloguj się</span>
                    </a>
                </nav>
            </aside>

            <!-- Content -->
            <div class="account-content">
                <!-- PROFILE SECTION -->
                <section class="account-section active" id="profile">
                    <h1>Mój Profil</h1>
                    
                    <form class="profile-form" id="profileForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first-name">Imię</label>
                                <input type="text" id="first-name" name="first_name" value="<?php echo htmlspecialchars($userInfo['first_name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="last-name">Nazwisko</label>
                                <input type="text" id="last-name" name="last_name" value="<?php echo htmlspecialchars($userInfo['last_name'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($userInfo['email']); ?>" disabled>
                            <small>Email nie może być zmieniony</small>
                        </div>

                        <div class="form-group">
                            <label for="phone">Telefon</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($userInfo['phone'] ?? ''); ?>">
                        </div>

                        <div class="form-group">
                            <label for="created-at">Konto utworzone</label>
                            <input type="text" id="created-at" value="<?php echo date('d.m.Y', strtotime($userInfo['created_at'])); ?>" disabled>
                        </div>

                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i> Zapisz zmiany
                        </button>
                    </form>
                </section>

                <!-- ORDERS SECTION -->
                <section class="account-section" id="orders">
                    <h1>Historia Zamówień</h1>

                    <?php if (empty($orders)): ?>
                        <div class="empty-state">
                            <i class="fas fa-box"></i>
                            <h2>Brak zamówień</h2>
                            <p>Nie masz żadnych zamówień. Zacznij robić zakupy!</p>
                            <a href="index.php" class="btn-primary">
                                <i class="fas fa-shopping-bag"></i> Przejdź do sklepu
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="orders-list">
                            <?php foreach ($orders as $order): ?>
                                <div class="order-card">
                                    <div class="order-header">
                                        <div class="order-number">
                                            <strong>Zamówienie <?php echo htmlspecialchars($order['order_number']); ?></strong>
                                            <span class="order-date"><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></span>
                                        </div>
                                        <div class="order-status">
                                            <span class="status-badge" style="background-color: <?php echo getOrderStatusColor($order['status']); ?>">
                                                <?php echo getOrderStatusLabel($order['status']); ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="order-details">
                                        <div class="order-items">
                                            <?php echo $order['items_count']; ?> produktów
                                        </div>
                                        <div class="order-amount">
                                            Razem: <strong><?php echo formatPrice($order['total_amount']); ?></strong>
                                        </div>
                                    </div>

                                    <button class="btn-secondary view-order" data-order-id="<?php echo $order['id']; ?>">
                                        <i class="fas fa-eye"></i> Szczegóły
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- PASSWORD SECTION -->
                <section class="account-section" id="password">
                    <h1>Zmień Hasło</h1>

                    <form class="profile-form" id="passwordForm">
                        <div class="form-group">
                            <label for="old-password">Stare hasło</label>
                            <input type="password" id="old-password" name="old_password" required>
                        </div>

                        <div class="form-group">
                            <label for="new-password">Nowe hasło</label>
                            <input type="password" id="new-password" name="new_password" required minlength="6">
                        </div>

                        <div class="form-group">
                            <label for="confirm-new-password">Potwierdź nowe hasło</label>
                            <input type="password" id="confirm-new-password" name="confirm_new_password" required minlength="6">
                        </div>

                        <button type="submit" class="btn-primary">
                            <i class="fas fa-key"></i> Zmień hasło
                        </button>
                    </form>
                </section>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="js/cart.js"></script>
    <script src="script.js"></script>
    <script>
        // Przełączanie sekcji
        document.querySelectorAll('.account-menu-item').forEach(item => {
            item.addEventListener('click', (e) => {
                if (item.classList.contains('logout')) return;
                
                e.preventDefault();
                const section = item.dataset.section;
                
                // Ukryj wszystkie sekcje
                document.querySelectorAll('.account-section').forEach(s => s.classList.remove('active'));
                document.querySelectorAll('.account-menu-item').forEach(m => m.classList.remove('active'));
                
                // Pokaż wybraną sekcję
                document.getElementById(section).classList.add('active');
                item.classList.add('active');
            });
        });

        // Obsłuż formularz profilu
        document.getElementById('profileForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('api/update-profile.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert(result.message);
                    location.reload();
                } else {
                    alert('Błąd: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Błąd podczas aktualizacji profilu');
            }
        });

        // Obsłuż formularz hasła
        document.getElementById('passwordForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const newPassword = document.getElementById('new-password').value;
            const confirmPassword = document.getElementById('confirm-new-password').value;
            
            if (newPassword !== confirmPassword) {
                alert('Hasła się nie zgadzają');
                return;
            }
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('api/change-password.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert(result.message);
                    this.reset();
                } else {
                    alert('Błąd: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Błąd podczas zmiany hasła');
            }
        });

        // Obsłuż kliknięcie na szczegóły zamówienia
        document.querySelectorAll('.view-order').forEach(btn => {
            btn.addEventListener('click', () => {
                const orderId = btn.dataset.orderId;
                window.location.href = `order-details.php?id=${orderId}`;
            });
        });
    </script>
</body>
</html>
