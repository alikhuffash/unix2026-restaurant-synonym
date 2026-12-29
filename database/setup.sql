CREATE DATABASE IF NOT EXISTS restaurant_db;

CREATE USER IF NOT EXISTS 'restaurant_user'@'%' IDENTIFIED BY 'restaurant123';
GRANT ALL PRIVILEGES ON restaurant_db.* TO 'restaurant_user'@'%';
FLUSH PRIVILEGES;

USE restaurant_db;

CREATE TABLE IF NOT EXISTS words (
    id INT AUTO_INCREMENT PRIMARY KEY,
    word VARCHAR(100) NOT NULL UNIQUE,
    synonym VARCHAR(100) NOT NULL
);

INSERT IGNORE INTO words (word, synonym) VALUES
('tasty', 'delicious'),
('delicious', 'tasty'),
('cheap', 'affordable'),
('expensive', 'costly'),
('fresh', 'new'),
('good', 'excellent'),
('bad', 'poor'),
('friendly', 'welcoming'),
('clean', 'tidy'),
('fast', 'quick'),
('slow', 'unhurried'),
('large', 'big'),
('small', 'little'),
('hot', 'warm'),
('cold', 'chilly'),
('beautiful', 'attractive'),
('delightful', 'pleasant'),
('popular', 'famous'),
('quiet', 'peaceful'),
('busy', 'crowded');
