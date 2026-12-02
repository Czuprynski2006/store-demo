// ============================================
// CHECK LOGIN STATUS
// ============================================

function checkLoginStatus() {
    // Wysyła request do backendu aby sprawdzić czy zalogowany
    fetch('api/check-login.php')
        .then(response => response.json())
        .then(data => {
            if (data.logged_in) {
                updateNavbarForLoggedUser(data.user_name);
            }
        })
        .catch(error => console.log('Login check error:', error));
}

function updateNavbarForLoggedUser(userName) {
    const accountIcon = document.querySelector('.navbar-icons .icon-link:first-child');
    
    if (accountIcon) {
        // Zmień ikonę i link
        accountIcon.href = 'account.php';
        accountIcon.title = `Zalogowano jako: ${userName}`;
        
        // Opcjonalnie zmień ikonę na bardziej "zalogowaną"
        const icon = accountIcon.querySelector('i');
        if (icon) {
            icon.classList.remove('far');
            icon.classList.add('fas');
        }
    }
}

// ============================================
// MEGAMENU - POSITIONING & HOVER CONTROL
// ============================================

function updateMegamenuPosition() {
    const navbar = document.querySelector('.navbar');
    const megamenus = document.querySelectorAll('.megamenu');
    
    if (navbar) {
        const navHeight = navbar.offsetHeight;
        document.documentElement.style.setProperty('--navbar-height', navHeight + 'px');
        megamenus.forEach(menu => {
            menu.style.top = navHeight + 'px';
        });
    }
}

// Zaktualizuj pozycję na załadowaniu
document.addEventListener('DOMContentLoaded', updateMegamenuPosition);

// Zaktualizuj pozycję na zmianę rozmiaru okna
window.addEventListener('resize', updateMegamenuPosition);

// ============================================
// MEGAMENU - HOVER MANAGEMENT
// ============================================

const megamenuItems = document.querySelectorAll('.nav-item.has-megamenu');
let hoverTimeout;

function closAllMegamenus() {
    megamenuItems.forEach(item => {
        const megamenu = item.querySelector('.megamenu');
        if (megamenu) {
            megamenu.style.opacity = '0';
            megamenu.style.visibility = 'hidden';
            megamenu.style.pointerEvents = 'none';
        }
    });
}

function openMegamenu(megamenu) {
    if (megamenu) {
        megamenu.style.opacity = '1';
        megamenu.style.visibility = 'visible';
        megamenu.style.pointerEvents = 'auto';
    }
}

megamenuItems.forEach(item => {
    const megamenu = item.querySelector('.megamenu');
    
    item.addEventListener('mouseenter', () => {
        clearTimeout(hoverTimeout);
        closAllMegamenus();
        openMegamenu(megamenu);
    });
    
    item.addEventListener('mouseleave', () => {
        hoverTimeout = setTimeout(() => {
            closAllMegamenus();
        }, 100);
    });
    
    // Gdy mysz wejdzie w megamenu, zostaw je otwarte
    if (megamenu) {
        megamenu.addEventListener('mouseenter', () => {
            clearTimeout(hoverTimeout);
            openMegamenu(megamenu);
        });
        
        megamenu.addEventListener('mouseleave', () => {
            hoverTimeout = setTimeout(() => {
                closAllMegamenus();
            }, 100);
        });
    }
});

// ============================================
// HAMBURGER MENU - MOBILE
// ============================================

const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');
const navLinks = document.querySelectorAll('.nav-link');

// Toggle hamburger menu
if (hamburger) {
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('active');
        navMenu.classList.toggle('active');
        const isOpen = navMenu.classList.contains('active');
        hamburger.setAttribute('aria-expanded', String(isOpen));
        hamburger.setAttribute('aria-label', isOpen ? 'Zamknij menu' : 'Otwórz menu');
    });
}

// Zamknij menu po kliknieciu na link
navLinks.forEach(link => {
    link.addEventListener('click', (e) => {
        const hasMenu = link.parentElement.classList.contains('has-megamenu');
        
        // Jeśli to nie jest megamenu, zamknij hamburger
        if (!hasMenu) {
            if (hamburger) {
                hamburger.classList.remove('active');
                hamburger.setAttribute('aria-expanded', 'false');
                hamburger.setAttribute('aria-label', 'Otwórz menu');
            }
            if (navMenu) {
                navMenu.classList.remove('active');
            }
        }
    });
});

// ============================================
// MEGAMENU - MOBILE SUPPORT
// ============================================

megamenuItems.forEach(item => {
    const link = item.querySelector('.nav-link');
    
    link.addEventListener('click', (e) => {
        if (window.innerWidth <= 768) {
            e.preventDefault();
            item.classList.toggle('active');
        }
    });
});

// ============================================
// SEARCH FORM - FUNKCJONALNOŚĆ
// ============================================

const searchForm = document.querySelector('.search-form');
const searchInput = document.getElementById('searchInput');

if (searchForm) {
    searchForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const query = searchInput.value.trim();
        
        if (query === '') {
            alert('Wpisz czego szukasz!');
            return;
        }
        
        console.log('Szukam:', query);
        alert(`Szukasz: "${query}"\n\n(Wyszukiwanie będzie dostępne w następnej fazie)`);
        
        searchInput.value = '';
    });
}

// ============================================
// IKONY - LICZNIKI
// ============================================

function initializeCounters() {
    const cartBadge = document.querySelector('.cart-badge');
    
    const cart = JSON.parse(localStorage.getItem('excellent_cart')) || [];
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    
    if (cartBadge) cartBadge.textContent = count;
}

// Funkcje dla ikon (Konto - już działa!)

// Inicjalizuj przy załadowaniu
document.addEventListener('DOMContentLoaded', () => {
    initializeCounters();
    
    // Sprawdź czy użytkownik jest zalogowany (wysyła request do backendu)
    checkLoginStatus();
    
    // Obsłuż przyciski "Dodaj do koszyka"
    const setupAddToCartButtons = () => {
        const addToCartButtons = document.querySelectorAll('.product-card .add-to-cart-btn');
        addToCartButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                
                // Pobierz dane produktu z karty
                const card = btn.closest('.product-card');
                const name = card.querySelector('h3').textContent;
                const priceText = card.querySelector('.price').textContent;
                const price = parseFloat(priceText.replace(/[^\d,]/g, '').replace(',', '.'));
                const image = card.querySelector('img').src;
                
                // Pobierz ID produktu z data attribute
                const productId = parseInt(card.dataset.productId) || Math.random();
                
                if (window.cart) {
                    window.cart.addProduct({
                        id: productId,
                        name: name,
                        price: price,
                        image_url: image,
                        quantity: 1
                    });
                } else {
                    console.error('Cart manager not initialized');
                }
            });
        });
    };
    
    // Czekaj na załadowanie cart.js
    const waitForCart = () => {
        if (window.cart) {
            setupAddToCartButtons();
        } else {
            setTimeout(waitForCart, 50);
        }
    };
    
    waitForCart();
});

// ============================================
// SMOOTH SCROLL NA MOBILE
// ============================================
// SMOOTH SCROLL NA MOBILE
// ============================================

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        
        if (href === '#' || href === '') return; // Ignoruj puste linki
        
        const target = document.querySelector(href);
        if (target) {
            e.preventDefault();
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

console.log('✅ Navbar z megamenu załadowany!');
