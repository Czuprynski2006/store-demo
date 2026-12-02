-- ============================================
-- BAZA DANYCH: EXCELLENT STORE
-- ============================================

CREATE DATABASE IF NOT EXISTS excellent_store;
USE excellent_store;

-- ============================================
-- TABELA: CATEGORIES (Kategorie)
-- ============================================

CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (name, slug, description, image_url) VALUES
('Damskie', 'damskie', 'Kolekcja ubrań damskich', '/img/category-damskie.jpg'),
('Męskie', 'meskie', 'Kolekcja ubrań męskich', '/img/category-meskie.jpg'),
('Dziecięce', 'dzieciece', 'Kolekcja ubrań dziecięcych', '/img/category-dzieciece.jpg'),
('Akcesoria', 'akcesoria', 'Akcesoria treningowe i gadżety', '/img/category-akcesoria.jpg'),
('Promocje', 'promocje', 'Specjalne oferty i rabaty', '/img/category-promocje.jpg');

-- ============================================
-- TABELA: SUBCATEGORIES (Podkategorie)
-- ============================================

CREATE TABLE subcategories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO subcategories (category_id, name, slug) VALUES
(1, 'Koszulki', 'damskie-koszulki'),
(1, 'Tank Topy', 'damskie-tank-topy'),
(1, 'Bluzy', 'damskie-bluzy'),
(1, 'Spodnie', 'damskie-spodnie'),
(1, 'Spodenki', 'damskie-spodenki'),
(1, 'Kurtki', 'damskie-kurtki'),
(2, 'Koszulki', 'meskie-koszulki'),
(2, 'Tank Topy', 'meskie-tank-topy'),
(2, 'Bluzy', 'meskie-bluzy'),
(2, 'Spodnie', 'meskie-spodnie'),
(2, 'Spodenki', 'meskie-spodenki'),
(2, 'Kurtki', 'meskie-kurtki'),
(3, 'Koszulki', 'dzieciece-koszulki'),
(3, 'Bluzy', 'dzieciece-bluzy'),
(3, 'Spodnie', 'dzieciece-spodnie'),
(4, 'Akcesoria treningowe', 'akcesoria-treningowe'),
(4, 'Torby i plecaki', 'akcesoria-torby'),
(4, 'Shakery i kubki', 'akcesoria-shakery'),
(4, 'Gadżety', 'akcesoria-gadżety'),
(4, 'Książki', 'akcesoria-książki');

-- ============================================
-- TABELA: PRODUCTS (Produkty)
-- ============================================

CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    subcategory_id INT,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    old_price DECIMAL(10, 2),
    stock INT DEFAULT 100,
    image_url VARCHAR(255),
    is_featured BOOLEAN DEFAULT FALSE,
    is_new BOOLEAN DEFAULT FALSE,
    is_sale BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (subcategory_id) REFERENCES subcategories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DAMSKIE
INSERT INTO products (category_id, subcategory_id, name, slug, description, price, old_price, stock, is_featured, is_new) VALUES
(1, 1, 'Core T-Shirt Black', 'core-tshirt-black', 'Klasyczna czarna koszulka treningowa', 150.00, NULL, 50, 1, 1),
(1, 2, 'Core Hoodie Navy', 'core-hoodie-navy', 'Wygodna bluza z kapturem w kolorze granatowym', 380.00, NULL, 30, 1, 1),
(1, 4, 'Core Joggers Heather Gray', 'core-joggers-gray', 'Spodnie treningowe z komfortowym krojem', 350.00, NULL, 40, 1, 0),
(1, 6, 'Core Jacket Oversize Black', 'core-jacket-black', 'Kurtka treningowa oversizowa', 580.00, 650.00, 25, 0, 0),
(1, 1, 'Pro T-Shirt White', 'pro-tshirt-white', 'Profesjonalna koszulka treningowa', 180.00, NULL, 45, 0, 1),
(1, 3, 'Elite Hoodie Blue', 'elite-hoodie-blue', 'Premium bluza do treningu', 420.00, NULL, 20, 0, 1);

-- MĘSKIE
INSERT INTO products (category_id, subcategory_id, name, slug, description, price, old_price, stock, is_featured, is_new) VALUES
(2, 7, 'Core T-Shirt White', 'core-tshirt-white-m', 'Klasyczna biała koszulka treningowa', 150.00, NULL, 60, 1, 1),
(2, 8, 'Core Tank Top Gray', 'core-tank-gray', 'TankTop do intensywnych treningów', 120.00, NULL, 40, 0, 1),
(2, 9, 'Core Hoodie Blue', 'core-hoodie-blue-m', 'Bluza treningowa w kolorze niebieskim', 380.00, NULL, 35, 1, 1),
(2, 10, 'Core Pants Black', 'core-pants-black', 'Wygodne spodnie treningowe', 320.00, NULL, 50, 0, 0),
(2, 11, 'Pro Shorts Navy', 'pro-shorts-navy', 'Spodenki do treningu z wbudowanymi kieszeniami', 180.00, NULL, 55, 0, 1),
(2, 12, 'Elite Jacket Navy', 'elite-jacket-navy', 'Premium kurtka treningowa', 620.00, 700.00, 20, 0, 0);

-- DZIECIĘCE
INSERT INTO products (category_id, subcategory_id, name, slug, description, price, old_price, stock, is_featured, is_new) VALUES
(3, 13, 'Kids T-Shirt Colorful', 'kids-tshirt-colorful', 'Kolorowa koszulka dla dzieci', 99.00, NULL, 70, 1, 1),
(3, 14, 'Kids Hoodie Pink', 'kids-hoodie-pink', 'Różowa bluza dla dziewczynek', 199.00, NULL, 40, 0, 1),
(3, 15, 'Kids Pants Blue', 'kids-pants-blue', 'Niebieskie spodnie dla dzieci', 149.00, NULL, 55, 0, 0),
(3, 13, 'Kids T-Shirt Dino', 'kids-tshirt-dino', 'Koszulka z dinozaurem', 109.00, NULL, 45, 0, 1),
(3, 14, 'Kids Hoodie Blue', 'kids-hoodie-blue', 'Niebieska bluza dla chłopców', 199.00, NULL, 50, 1, 1);

-- AKCESORIA
INSERT INTO products (category_id, subcategory_id, name, slug, description, price, old_price, stock, is_featured, is_new) VALUES
(4, 16, 'Training Backpack Black', 'training-backpack-black', 'Profesjonalny plecak treningowy', 199.00, NULL, 30, 1, 1),
(4, 18, 'Protein Shaker Blue', 'protein-shaker-blue', 'Shakker do koktajli proteinowych', 49.00, NULL, 100, 0, 1),
(4, 19, 'Training Guide Book', 'training-guide-book', 'Poradnik treningowy dla początkujących', 79.00, NULL, 25, 0, 1),
(4, 19, 'Nutrition Bible', 'nutrition-bible', 'Przewodnik dietetyczny', 89.00, NULL, 20, 0, 1),
(4, 20, 'Gym Gadget Set', 'gym-gadget-set', 'Zestaw gadżetów treningowych', 129.00, NULL, 15, 0, 0),
(4, 17, 'Sports Water Bottle', 'sports-water-bottle', 'Butelka do wody 1L', 59.00, NULL, 80, 1, 0);

-- ============================================
-- TABELA: USERS (Użytkownicy)
-- ============================================

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    phone VARCHAR(20),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABELA: ORDERS (Zamówienia)
-- ============================================

CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    total_amount DECIMAL(10, 2) NOT NULL,
    shipping_address TEXT,
    billing_address TEXT,
    shipping_method VARCHAR(100),
    payment_method VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX (order_number),
    INDEX (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABELA: ORDER_ITEMS (Pozycje zamówień)
-- ============================================

CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price_at_purchase DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABELA: REVIEWS (Opinie)
-- ============================================

CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    user_id INT,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    title VARCHAR(255),
    comment TEXT,
    is_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABELA: FAVORITES (Ulubione)
-- ============================================

CREATE TABLE favorites (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_favorite (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABELA: CART (Koszyk - sesyjny)
-- ============================================

CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    session_id VARCHAR(255) UNIQUE NOT NULL,
    user_id INT,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INDEKSY DLA OPTYMALIZACJI
-- ============================================

CREATE INDEX idx_product_category ON products(category_id);
CREATE INDEX idx_product_subcategory ON products(subcategory_id);
CREATE INDEX idx_product_featured ON products(is_featured);
CREATE INDEX idx_product_sale ON products(is_sale);
CREATE INDEX idx_order_user ON orders(user_id);
CREATE INDEX idx_order_status ON orders(status);

-- ============================================
-- WIDOK: FEATURED_PRODUCTS (Polecane produkty)
-- ============================================

CREATE VIEW featured_products AS
SELECT 
    p.id,
    p.name,
    p.slug,
    p.price,
    p.old_price,
    p.image_url,
    c.name as category_name,
    c.slug as category_slug,
    p.is_new,
    p.is_sale
FROM products p
JOIN categories c ON p.category_id = c.id
WHERE p.is_featured = TRUE
ORDER BY p.created_at DESC
LIMIT 12;

-- ============================================
-- WIDOK: NEW_PRODUCTS (Nowe produkty)
-- ============================================

CREATE VIEW new_products AS
SELECT 
    p.id,
    p.name,
    p.slug,
    p.price,
    p.old_price,
    p.image_url,
    c.name as category_name,
    p.created_at
FROM products p
JOIN categories c ON p.category_id = c.id
WHERE p.is_new = TRUE
ORDER BY p.created_at DESC
LIMIT 12;

-- ============================================
-- INFORMACJE O BAZIE
-- ============================================

-- Liczba produktów: 16
-- Liczba kategorii: 5
-- Liczba podkategorii: 20
-- Charset: utf8mb4 (pełna obsługa polskich znaków)

-- Gotowe do użytku! ✅
