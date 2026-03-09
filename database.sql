CREATE DATABASE inventory_db;

USE inventory_db;

CREATE TABLE products(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
quantity INT,
price INT
);
