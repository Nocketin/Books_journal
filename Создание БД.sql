DROP DATABASE IF EXISTS books_journal;
CREATE DATABASE books_journal;
USE books_journal;

CREATE TABLE books (
id INT PRIMARY KEY AUTO_INCREMENT,
title VARCHAR(255) NOT NULL,
author VARCHAR(255) NOT NULL,
description TEXT,
rating INT CHECK (rating >= 1 AND rating <= 10),
status ENUM('не прочитана', 'прочитана') DEFAULT 'не прочитана',
created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO books (title, author, description, rating, status) VALUES 
('Война и мир', 'Лев Толстой', 'Роман-эпопея о русском обществе в эпоху войн против Наполеона', 10, 'прочитана');

INSERT INTO books (title, author, description, rating, status) VALUES 
('1984', 'Джордж Оруэлл', 'Антиутопический роман о тоталитарном обществе', 9, 'прочитана');

INSERT INTO books (title, author, description, rating, status) VALUES 
('Мастер и Маргарита', 'Михаил Булгаков', 'Мистический роман о добре и зле', 8, 'не прочитана');