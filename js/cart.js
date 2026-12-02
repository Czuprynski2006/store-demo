/**
 * CART SYSTEM - localStorage
 * Zarządzanie koszykiem
 */

// ============================================
// CART CLASS
// ============================================

class CartManager {
    constructor() {
        this.storageKey = 'excellent_cart';
        this.vatRate = 0.23; // 23% VAT
        this.init();
    }

    init() {
        // Tylko inicjalizuj UI jeśli jesteśmy na stronie koszyka (elementy istnieją)
        const container = document.getElementById('cartItemsContainer');
        
        if (container) {
            this.render();
            this.attachEventListeners();
        }
        
        this.updateBadge();
    }

    // Pobierz koszyk z localStorage
    getCart() {
        const cart = localStorage.getItem(this.storageKey);
        return cart ? JSON.parse(cart) : [];
    }

    // Zapisz koszyk do localStorage
    saveCart(cart) {
        localStorage.setItem(this.storageKey, JSON.stringify(cart));
        this.updateBadge();
    }

    // Dodaj produkt do koszyka
    addProduct(productData) {
        const cart = this.getCart();
        const size = productData.size || null;
        const existingItem = cart.find(item => item.id === productData.id && (item.size || null) === size);

        if (existingItem) {
            existingItem.quantity += (productData.quantity || 1);
        } else {
            cart.push({
                id: productData.id,
                name: productData.name,
                price: productData.price,
                image_url: productData.image_url,
                quantity: productData.quantity || 1,
                size: size
            });
        }

        this.saveCart(cart);
        this.showNotification(`${productData.name} dodany do koszyka!`);
        this.render();
    }

    // Usuń produkt z koszyka
    removeProduct(productId, size) {
        let cart = this.getCart();
        cart = cart.filter(item => item.id !== productId || (item.size || null) !== (size || null));
        this.saveCart(cart);
        this.render();
    }

    // Zmień ilość
    updateQuantity(productId, size, quantity) {
        let cart = this.getCart();
        const item = cart.find(item => item.id === productId && (item.size || null) === (size || null));
        
        if (item) {
            if (quantity <= 0) {
                this.removeProduct(productId, size);
            } else {
                item.quantity = quantity;
                this.saveCart(cart);
                this.render();
            }
        }
    }

    // Wyczyść koszyk
    clearCart() {
        if (confirm('Czy na pewno chcesz wyczyścić koszyk?')) {
            this.saveCart([]);
            this.render();
        }
    }

    // Oblicz sumę
    calculateTotals() {
        const cart = this.getCart();
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const tax = subtotal * this.vatRate;
        const total = subtotal + tax;

        return { subtotal, tax, total };
    }

    // Formatuj cenę
    formatPrice(price) {
        return new Intl.NumberFormat('pl-PL', {
            style: 'currency',
            currency: 'PLN'
        }).format(price);
    }

    // Render koszyka
    render() {
        const container = document.getElementById('cartItemsContainer');
        const emptyMessage = document.getElementById('emptyCartMessage');
        
        if (!container || !emptyMessage) return; // Jeśli nie jesteśmy na stronie koszyka, nie rób nic
        
        const cart = this.getCart();
        const { subtotal, tax, total } = this.calculateTotals();

        if (cart.length === 0) {
            container.style.display = 'none';
            emptyMessage.style.display = 'block';
            const checkoutBtn = document.getElementById('checkoutBtn');
            if (checkoutBtn) checkoutBtn.disabled = true;
        } else {
            container.style.display = 'flex';
            emptyMessage.style.display = 'none';
            const checkoutBtn = document.getElementById('checkoutBtn');
            if (checkoutBtn) checkoutBtn.disabled = false;

            container.innerHTML = cart.map((item, index) => `
                <div class="cart-item" data-cart-index="${index}">
                    <img src="${this.escapeHtml(item.image_url || 'img/logo.png')}" alt="${this.escapeHtml(item.name)}" class="cart-item-image">
                    
                    <div class="cart-item-info">
                        <h3>${this.escapeHtml(item.name)}</h3>
                        ${item.size ? `<p class="cart-item-size">Rozmiar: ${this.escapeHtml(item.size)}</p>` : ''}
                        
                        <div class="cart-item-controls">
                            <div class="quantity-control">
                                <button class="qty-btn decrease-qty">−</button>
                                <input type="number" class="qty-input qty-value" value="${item.quantity}" min="1">
                                <button class="qty-btn increase-qty">+</button>
                            </div>
                            <span>szt.</span>
                            <button class="remove-item-btn">
                                <i class="fas fa-trash"></i> Usuń
                            </button>
                        </div>
                    </div>
                    
                    <div class="cart-item-price">
                        <span class="cart-item-price-label">Cena</span>
                        <div class="cart-item-total">${this.formatPrice(item.price * item.quantity)}</div>
                        <div class="cart-item-vat">w tym 23% VAT</div>
                    </div>
                </div>
            `).join('');
        }

        // Zaktualizuj podsumowanie
        const subtotalEl = document.getElementById('subtotal');
        const taxEl = document.getElementById('tax');
        const totalEl = document.getElementById('total');
        
        if (subtotalEl) subtotalEl.textContent = this.formatPrice(subtotal);
        if (taxEl) taxEl.textContent = this.formatPrice(tax);
        if (totalEl) totalEl.textContent = this.formatPrice(total);
    }

    // Obsłuż zdarzenia
    attachEventListeners() {
        const container = document.getElementById('cartItemsContainer');
        const clearBtn = document.getElementById('clearCartBtn');
        const checkoutBtn = document.getElementById('checkoutBtn');

        if (!container) return; // Jeśli nie jesteśmy na stronie koszyka, nie rób nic

        // Wyczyść koszyk
        if (clearBtn) {
            clearBtn.addEventListener('click', () => this.clearCart());
        }

        // Checkout
        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', () => this.checkout());
        }

        // Delegacja zdarzeń na kontenerze
        container.addEventListener('click', (e) => {
            const row = e.target.closest('.cart-item');
            if (!row) return;
            const item = this.getCart()[Number(row.dataset.cartIndex)];
            if (!item) return;

            if (e.target.closest('.increase-qty')) {
                this.updateQuantity(item.id, item.size, item.quantity + 1);
            }

            if (e.target.closest('.decrease-qty')) {
                this.updateQuantity(item.id, item.size, item.quantity - 1);
            }

            if (e.target.closest('.remove-item-btn')) {
                this.removeProduct(item.id, item.size);
            }
        });

        // Zmiana ilości przez input
        container.addEventListener('change', (e) => {
            if (e.target.classList.contains('qty-value')) {
                const row = e.target.closest('.cart-item');
                const item = this.getCart()[Number(row.dataset.cartIndex)];
                const quantity = Number(e.target.value);
                if (!item) return;
                if (!Number.isInteger(quantity) || quantity < 1) {
                    alert('Podaj poprawną liczbę sztuk.');
                    this.render();
                    return;
                }
                this.updateQuantity(item.id, item.size, quantity);
            }
        });
    }

    // Zaktualizuj badge w navbarze
    updateBadge() {
        const cart = this.getCart();
        const badge = document.querySelector('.cart-badge');
        const count = cart.reduce((sum, item) => sum + item.quantity, 0);
        if (badge) badge.textContent = count;
    }

    // Checkout
    checkout() {
        const cart = this.getCart();
        if (cart.length === 0) {
            alert('Koszyk jest pusty!');
            return;
        }

        alert('Funkcja checkout będzie dostępna w następnym kroku!\n\nProdukt: ' + cart[0].name);
        // TODO: Redirect do checkout.php
    }

    // Pokaż notyfikację
    showNotification(message) {
        // Prosta notyfikacja
        console.log('✅', message);
    }

    // Escape HTML
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML.replace(/"/g, '&quot;');
    }
}

// ============================================
// INICJALIZACJA
// ============================================

document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('cartItemsContainer');
    
    // Inicjalizuj CartManager tylko jeśli jesteśmy na stronie koszyka
    if (container) {
        window.cart = new CartManager();
    } else {
        // Na stronie głównej nie inicjalizujemy, ale tworzymy instancję dla "Dodaj do koszyka"
        window.cart = new CartManager();
    }
});

// ============================================
// GLOBAL ADD TO CART FUNCTION
// ============================================

function addToCart(productData) {
    if (!window.cart) {
        window.cart = new CartManager();
    }
    window.cart.addProduct(productData);
}
