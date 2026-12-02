<?php
session_start();
require_once 'config.php';
require_once 'api/auth.php';

// Jeśli już zalogowany, przejdź na stronę główną
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';
$tab = $_GET['tab'] ?? 'login'; // 'login' lub 'register'

// Obsłuż formularz
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tab === 'login') {
        // LOGOWANIE
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $error = 'Podaj email i hasło';
        } else {
            $result = loginUser($email, $password);
            if ($result['success']) {
                header('Location: index.php');
                exit;
            } else {
                $error = $result['error'];
            }
        }
    } else {
        // REJESTRACJA
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        
        // Validacja
        if (empty($email) || empty($password) || empty($firstName)) {
            $error = 'Uzupełnij wymagane pola';
        } elseif (strlen($password) < 6) {
            $error = 'Hasło musi mieć co najmniej 6 znaków';
        } elseif ($password !== $confirmPassword) {
            $error = 'Hasła się nie zgadzają';
        } else {
            $result = registerUser($email, $password, $firstName, $lastName, $phone);
            if ($result['success']) {
                $success = $result['message'];
                $tab = 'login'; // Przełącz na login
            } else {
                $error = $result['error'];
            }
        }
    }
}

$pageTitle = 'Logowanie - Excellent Store';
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
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-logo">
                <a href="index.php">
                    <img src="img/logo.png" alt="Excellent Logo" class="logo-img">
                </a>
            </div>

            <ul class="nav-menu" id="nav-menu">
                <li class="nav-item">
                    <a href="index.php" class="nav-link">NOWOŚCI</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">DAMSKIE</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">MĘSKIE</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">DZIECIĘCE</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">AKCESORIA</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">PROMOCJE</a>
                </li>
            </ul>

            <div class="navbar-right">
                <form class="search-form">
                    <input type="text" class="search-input" placeholder="Szukaj..." id="searchInput" aria-label="Szukaj">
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

            <button type="button" class="hamburger" aria-label="Otwórz menu" aria-controls="nav-menu" aria-expanded="false">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
        </div>
    </nav>

    <!-- LOGIN PAGE -->
    <main class="main-content login-page">
        <div class="login-container">
            <!-- Tabs -->
            <div class="auth-tabs">
                <button class="auth-tab-btn <?php echo $tab === 'login' ? 'active' : ''; ?>" data-tab="login">
                    <i class="fas fa-sign-in-alt"></i> Logowanie
                </button>
                <button class="auth-tab-btn <?php echo $tab === 'register' ? 'active' : ''; ?>" data-tab="register">
                    <i class="fas fa-user-plus"></i> Rejestracja
                </button>
            </div>

            <!-- Error / Success Messages -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <!-- LOGIN FORM -->
            <form class="auth-form <?php echo $tab === 'login' ? 'active' : ''; ?>" id="loginForm" method="POST">
                <div class="form-group">
                    <label for="login-email">Email</label>
                    <input type="email" id="login-email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="login-password">Hasło</label>
                    <input type="password" id="login-password" name="password" required>
                </div>

                <button type="submit" class="btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Zaloguj się
                </button>

                <p class="form-footer">
                    Nie masz konta? <a href="#" class="switch-tab" data-tab="register">Zarejestruj się</a>
                </p>
            </form>

            <!-- REGISTER FORM -->
            <form class="auth-form <?php echo $tab === 'register' ? 'active' : ''; ?>" id="registerForm" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="register-first-name">Imię *</label>
                        <input type="text" id="register-first-name" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label for="register-last-name">Nazwisko</label>
                        <input type="text" id="register-last-name" name="last_name">
                    </div>
                </div>

                <div class="form-group">
                    <label for="register-email">Email *</label>
                    <input type="email" id="register-email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="register-phone">Telefon</label>
                    <input type="tel" id="register-phone" name="phone">
                </div>

                <div class="form-group">
                    <label for="register-password">Hasło *</label>
                    <input type="password" id="register-password" name="password" required minlength="6">
                </div>

                <div class="form-group">
                    <label for="register-confirm-password">Potwierdź hasło *</label>
                    <input type="password" id="register-confirm-password" name="confirm_password" required minlength="6">
                </div>

                <button type="submit" class="btn-primary">
                    <i class="fas fa-user-plus"></i> Utwórz konto
                </button>

                <p class="form-footer">
                    Masz już konto? <a href="#" class="switch-tab" data-tab="login">Zaloguj się</a>
                </p>
            </form>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="js/cart.js"></script>
    <script src="script.js"></script>
    <script>
        // Przełączanie między formularzami
        document.querySelectorAll('.auth-tab-btn, .switch-tab').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const tab = btn.dataset.tab;
                
                // Ukryj wszystkie formularze i przyciski
                document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
                document.querySelectorAll('.auth-tab-btn').forEach(b => b.classList.remove('active'));
                
                // Pokaż wybrany formularz i przycisk
                document.getElementById(tab === 'login' ? 'loginForm' : 'registerForm').classList.add('active');
                document.querySelector(`[data-tab="${tab}"]`).classList.add('active');
                
                // Zmień URL
                window.history.replaceState({}, '', `login.php?tab=${tab}`);
            });
        });
    </script>
</body>
</html>
