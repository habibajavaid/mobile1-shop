CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE IF NOT EXISTS admins (
    id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    brand       VARCHAR(50)   NOT NULL,
    model       VARCHAR(50)   NOT NULL UNIQUE,
    price       DECIMAL(10,2) NOT NULL,
    ram         VARCHAR(20)   NOT NULL,
    storage     VARCHAR(20)   NOT NULL,
    color       VARCHAR(30)   NOT NULL,
    battery     VARCHAR(20)   NOT NULL,
    stock       INT UNSIGNED  NOT NULL,
    description VARCHAR(255)  NOT NULL,
    image       VARCHAR(255)  NOT NULL
);

-- Login: admin / admin123
INSERT IGNORE INTO admins (username, password) VALUES ('admin', '$2y$10$pb31/b7gp/13T6tkJWkRO.hqCQpSrgdpy179N7UDWfbT.AHHy9gIG');

INSERT IGNORE INTO products (name, brand, model, price, ram, storage, color, battery, stock, description, image) VALUES
('Nova X5','Nova','NX5-128',45999,'6 GB','128 GB','Blue','5000 mAh',10,'Big display and long battery life.','images/phone1.svg'),
('Orbit Lite','Orbit','OL-64',28999,'4 GB','64 GB','Green','4500 mAh',15,'Simple and affordable daily phone.','images/phone2.svg'),
('Zen Pro','Zen','ZP-256',89999,'12 GB','256 GB','Purple','5500 mAh',5,'Fast phone for games and photos.','images/phone3.svg');
