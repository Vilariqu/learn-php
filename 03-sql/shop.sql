DROP DATABASE IF EXISTS shop;
CREATE DATABASE shop;
use shop;
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  login VARCHAR(50) UNIQUE NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOt NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  in_stock BOOLEAN DEFAULT TRUE
);

INSERT INTO products (name, description, price, in_stock) VALUES
('Клавиатура', 'крутая для тайпинга', 2500, true),
('Монитор', '120 герц', 3560, true),
('Компьютер', 'дешёвый и качественный', 5200, false),
('Игровая мышь', 'без проводов и задержки', 1300, true);

SELECT * FROM products;
SELECT * FROM products WHERE in_stock = true;
SELECT * FROM products WHERE price < 1500 ORDER BY price ASC;
SELECT name, price FROM products ORDER BY price DESC LIMIT 1;

UPDATE products 
SET price = 3500 
WHERE id = 1;

UPDATE products 
SET in_stock = false 
WHERE price < 2000;

CREATE TABLE orders (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

INSERT INTO users (login, email, password) VALUES
('nikitazxc', 'mail@mail.ru', 'sdaasddsa'),
('shadowkrut', 'ordermy@mail.ru', 'fsavxz12'),
('viperghoul', 'mdsaz@gmail.com', 'scabgs212');

INSERT INTO orders (user_id, product_id, quantity) VALUES
(1, 3, 5),
(1, 4, 2),
(2, 1, 1),
(2, 2, 10);

-- DELETE FROM products WHERE id = 3;


SELECT users.login, products.name, orders.quantity
FROM orders
INNER JOIN users ON orders.user_id = users.id 
INNER JOIN products ON orders.product_id = products.id;

SELECT users.login, products.name, orders.quantity
FROM users
LEFT JOIN orders ON users.id = orders.user_id 
LEFT JOIN products ON products.id = orders.product_id;