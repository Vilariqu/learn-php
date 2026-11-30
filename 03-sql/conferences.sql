DROP DATABASE IF EXISTS conferences;
CREATE DATABASE conferences;
use conferences;

-- users, rooms, requests, roles, reviews

CREATE TABLE roles (
  id int PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(50) UNIQUE NOT NULL
);

CREATE TABLE users (
  id int PRIMARY KEY AUTO_INCREMENT,
  login VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  full_name TEXT NOT NULL,
  phone_number VARCHAR(20) UNIQUE NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  role_id int DEFAULT 1,
  FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE SET NULL
);

CREATE TABLE rooms (
  id int PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) UNIQUE NOT NULL 
);

CREATE TABLE requests (
  id int PRIMARY KEY AUTO_INCREMENT,
  user_id int NOT NULL,
  room_id int,
  start_date DATETIME NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  payment_method ENUM('Наличные', 'Карта') NOT NULL DEFAULT 'Карта',
  status ENUM('Новая', 'Мероприятие назначено', 'Мероприятие завершено') NOT NULL DEFAULT 'Новая',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
  FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL
);

CREATE TABLE reviews (
  id int PRIMARY KEY AUTO_INCREMENT,
  request_id int UNIQUE NOT NULL,
  review_text TEXT,
  rating tinyint NOT NULL CHECK (rating BETWEEN 1 AND 5),
  FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE
);

INSERT INTO rooms (name) VALUES 
('Аудитория'),
('Коворкинг'),
('Кинозал');

INSERT INTO roles (name) VALUES
('user'),
('admin');