CREATE DATABASE IF NOT EXISTS crud_simple CHARACTER SET utf8mb4;
USE crud_simple;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
);

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    category_id INT NOT NULL,
    status VARCHAR(20) DEFAULT 'Do zrobienia',
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO categories (name) VALUES ('Szkoła'), ('Praca'), ('Dom');
INSERT INTO tasks (title, category_id, status) VALUES ('Zrobić projekt CRUD', 1, 'W trakcie');
