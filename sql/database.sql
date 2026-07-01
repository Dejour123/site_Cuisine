CREATE DATABASE IF NOT EXISTS les_gouts_delicieux CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE les_gouts_delicieux;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role VARCHAR(50) NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS menu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  category VARCHAR(100) NOT NULL,
  image_url VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  client_name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  reservation_date DATE NOT NULL,
  reservation_time TIME NOT NULL,
  guests INT NOT NULL,
  status VARCHAR(50) DEFAULT 'en_attente',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS commandes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(150) NOT NULL,
  customer_email VARCHAR(150) NOT NULL,
  customer_phone VARCHAR(30) NOT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  status VARCHAR(50) DEFAULT 'en_attente',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS details_commandes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  menu_item_id INT NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES commandes(id) ON DELETE CASCADE,
  FOREIGN KEY (menu_item_id) REFERENCES menu(id) ON DELETE CASCADE
);

INSERT INTO menu (name, description, price, category, image_url, is_active) VALUES
('Brie caramélisé', 'Brie fondant, miel de lavande et noix torréfiées.', 12.50, 'Entrées', 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?q=80&w=900&auto=format&fit=crop', 1),
('Burrata grillée', 'Burrata, tomates confites et pesto de basilic.', 14.00, 'Entrées', 'https://images.unsplash.com/photo-1547592180-85f173990554?q=80&w=900&auto=format&fit=crop', 1),
('Filet de saumon', 'Saumon rôti, purée de pommes de terre et légumes glacés.', 24.00, 'Plats principaux', 'https://images.unsplash.com/photo-1467003909585-2f8a72700288?q=80&w=900&auto=format&fit=crop', 1),
('Risotto aux champignons', 'Risotto crémeux, champignons sauvages et parmesan.', 21.50, 'Plats principaux', 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?q=80&w=900&auto=format&fit=crop', 1),
('Tarte aux pommes', 'Tarte maison, crème vanille et glace caramel.', 8.50, 'Desserts', 'https://images.unsplash.com/photo-1488477181946-6428a0291777?q=80&w=900&auto=format&fit=crop', 1),
('Panna cotta', 'Panna cotta vanille, coulis de fruits rouges.', 9.00, 'Desserts', 'https://images.unsplash.com/photo-1488900128323-21503983a07e?q=80&w=900&auto=format&fit=crop', 1),
('Limonade artisanale', 'Limonade fraîche maison et zestes d’orange.', 5.50, 'Boissons', 'https://images.unsplash.com/photo-1523371210434-271e8be1f52b?q=80&w=900&auto=format&fit=crop', 1),
('Mocktail basilic', 'Mocktail frais, basilic, citron vert et soda.', 6.50, 'Boissons', 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?q=80&w=900&auto=format&fit=crop', 1);
