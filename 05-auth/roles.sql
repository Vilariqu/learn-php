CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE
    );
ALTER TABLE users ADD role_id INT NOT NULL DEFAULT 1;
INSERT INTO roles (name) VALUES ('user'), ('admin');
ALTER TABLE users ADD FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT;


UPDATE users SET role_id = 2 WHERE login = 'test11';