-- Pastry Shop demo database (MySQL 8+)
-- Manual IDs (string PKs)

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id VARCHAR(20) PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  role VARCHAR(20) NOT NULL DEFAULT 'customer',
  email_verified_at TIMESTAMP NULL,
  password VARCHAR(255) NOT NULL,
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
  id VARCHAR(20) PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE products (
  id VARCHAR(20) PRIMARY KEY,
  category_id VARCHAR(20) NOT NULL,
  name VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  stock_qty INT UNSIGNED NOT NULL DEFAULT 0,
  description TEXT NULL,
  image_url VARCHAR(255) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE orders (
  id VARCHAR(32) PRIMARY KEY,
  user_id VARCHAR(20) NULL,
  customer_name VARCHAR(255) NOT NULL,
  customer_phone VARCHAR(60) NULL,
  customer_address VARCHAR(255) NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'pending',
  subtotal DECIMAL(10,2) NOT NULL,
  grand_total DECIMAL(10,2) NOT NULL,
  notes TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE order_items (
  id VARCHAR(32) PRIMARY KEY,
  order_id VARCHAR(32) NOT NULL,
  product_id VARCHAR(20) NOT NULL,
  product_name VARCHAR(255) NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  qty INT UNSIGNED NOT NULL,
  line_total DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- NOTE: This bcrypt hash is for Password!234 (demo only)
SET @pw = '$2y$12$3gZQ2uDL9w8f2T6o0S5V0.3XqMxk0WcL1gFJ6m9k2q4cQwXMTV6eG';

INSERT INTO users (id,name,email,role,password,created_at,updated_at) VALUES
('USR-0001','Admin','admin@pastry.test','admin',@pw,NOW(),NOW()),
('USR-0002','Customer','customer@pastry.test','customer',@pw,NOW(),NOW());

INSERT INTO categories (id,name,is_active,created_at,updated_at) VALUES
('CAT-0001','Cakes',1,NOW(),NOW()),
('CAT-0002','Cookies',1,NOW(),NOW()),
('CAT-0003','Bread',1,NOW(),NOW());

INSERT INTO products (id,category_id,name,price,stock_qty,description,image_url,is_active,created_at,updated_at) VALUES
('PRD-0001','CAT-0001','Strawberry Shortcake',699.00,25,'Soft sponge, whipped cream, strawberry kisses.','https://images.unsplash.com/photo-1542826438-8b2c1b7a38b3?auto=format&fit=crop&w=1200&q=80',1,NOW(),NOW()),
('PRD-0002','CAT-0001','Chocolate Fudge Slice',149.00,60,'Rich cocoa, silky ganache, zero regrets.','https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1200&q=80',1,NOW(),NOW()),
('PRD-0003','CAT-0002','Brown Butter Cookies',79.00,120,'Crispy edges, chewy center, cozy aroma.','https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=1200&q=80',1,NOW(),NOW()),
('PRD-0004','CAT-0002','Macaron Trio',199.00,80,'Pastel crunch with dreamy fillings.','https://images.unsplash.com/photo-1548946526-f69e2424cf45?auto=format&fit=crop&w=1200&q=80',1,NOW(),NOW()),
('PRD-0005','CAT-0003','Milk Bread Loaf',129.00,35,'Fluffy, pillowy, perfect for mornings.','https://images.unsplash.com/photo-1546549039-49c8bde9f0c1?auto=format&fit=crop&w=1200&q=80',1,NOW(),NOW()),
('PRD-0006','CAT-0003','Cinnamon Rolls',159.00,45,'Swirls of cinnamon sugar + glaze.','https://images.unsplash.com/photo-1509365465985-25d11c17e812?auto=format&fit=crop&w=1200&q=80',1,NOW(),NOW());

SET FOREIGN_KEY_CHECKS=1;
