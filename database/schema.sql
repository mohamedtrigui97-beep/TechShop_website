CREATE DATABASE IF NOT EXISTS ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('client','admin') NOT NULL DEFAULT 'client',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  image_url VARCHAR(255) NULL,
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  status ENUM('en_attente','payee','expediee','livree','annulee') NOT NULL DEFAULT 'en_attente',
  address TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

INSERT INTO categories (name) VALUES ('PC'), ('Téléphones'), ('Tablettes'), ('Accessoires de téléphone');
INSERT INTO products (category_id, name, description, image_url, price, stock) VALUES
(1, 'PC portable professionnel', 'Ordinateur portable performant pour le travail et les études.', 'assets/products/laptops-1.webp', 1999.99, 24),
(1, 'PC portable créatif', 'Ordinateur portable hautes performances pour la création et le multimédia.', 'assets/products/laptops-2.webp', 1799.99, 45),
(1, 'Ultrabook premium', 'PC léger et élégant avec écran haute résolution.', 'assets/products/laptops-3.webp', 1399.99, 75),
(1, 'PC portable polyvalent', 'Ordinateur adapté aux usages professionnels et personnels.', 'assets/products/laptops-4.webp', 1299.99, 30),
(1, 'PC portable gaming', 'Ordinateur puissant pour jeux et applications exigeantes.', 'assets/products/laptops-5.webp', 1499.99, 20),
(2, 'iPhone 14', 'Écran Retina, puce A15 Bionic, appareil photo double avancé et excellente autonomie.', 'assets/products/iphone-14.webp', 2999.00, 20),
(2, 'iPhone 15 Pro', 'Châssis en titane, puce A17 Pro, caméra Pro et port USB-C pour performances et création.', 'assets/products/iphone-15-pro.webp', 4399.00, 18),
(2, 'iPhone 17 Pro Max', 'Smartphone haut de gamme avec grand écran ProMotion, puce nouvelle génération et caméra professionnelle.', 'assets/products/iphone-17-pro-max.webp', 5599.00, 12),
(2, 'Samsung Galaxy S26 Ultra', 'Ultra haut de gamme avec grand écran AMOLED, puissance IA, téléobjectif avancé et stylet S Pen.', 'assets/products/samsung-s26-ultra.jpg', 4899.00, 15),
(2, 'Samsung Galaxy S25 Ultra', 'Écran AMOLED fluide, appareil photo 200 MP, intelligence Galaxy AI et autonomie longue durée.', 'assets/products/samsung-s25-ultra.jpg', 3999.00, 25),
(3, 'iPad Mini 2021', 'Tablette compacte avec écran Retina et puce performante.', 'assets/products/tablets-1.webp', 499.99, 47),
(3, 'Samsung Galaxy Tab S8 Plus', 'Tablette AMOLED avec processeur puissant et stylet S Pen.', 'assets/products/tablets-2.webp', 599.99, 62),
(3, 'Samsung Galaxy Tab', 'Tablette Android polyvalente avec écran lumineux.', 'assets/products/tablets-3.webp', 349.99, 92),
(3, 'Lenovo Tab P11 Pro', 'Tablette OLED pour le travail, les études et le divertissement.', 'assets/products/tablets-4.webp', 449.99, 18),
(3, 'Xiaomi Pad 6', 'Tablette performante avec écran haute résolution et grande autonomie.', 'assets/products/tablets-5.webp', 399.99, 22),
(4, 'Enceinte connectée', 'Enceinte intelligente avec assistant vocal et contrôle domotique.', 'assets/products/mobile-accessories-1.webp', 99.99, 61),
(4, 'Écouteurs sans fil', 'Écouteurs sans fil avec appairage rapide et son de qualité.', 'assets/products/mobile-accessories-2.webp', 129.99, 67),
(4, 'Casque audio premium', 'Casque supra-auriculaire avec réduction active du bruit.', 'assets/products/mobile-accessories-3.webp', 549.99, 59),
(4, 'Chargeur sans fil', 'Chargeur sans fil pratique pour appareils compatibles.', 'assets/products/mobile-accessories-4.webp', 129.99, 40),
(4, 'Support de téléphone', 'Support stable et ajustable pour bureau ou voiture.', 'assets/products/mobile-accessories-5.webp', 19.99, 85);
