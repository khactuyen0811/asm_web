-- Tạo database
CREATE DATABASE IF NOT EXISTS shop_pett;
USE shop_pett;

-- Bảng users
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    dob DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Bảng products
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    description TEXT,
    stock INT DEFAULT 0,
    category VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng cart
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart (user_id, product_id)
);

-- Thêm dữ liệu mẫu cho products
INSERT INTO products (name, price, image, description, category, stock) VALUES
('Premium Dog Food', 25.99, 'dog_food.jpg', 'High quality dog food', 'Food', 50),
('Cat Toy Ball', 8.99, 'cat_toy.jpg', 'Interactive ball toy', 'Toys', 100),
('Pet Leash', 15.99, 'leash.jpg', 'Durable nylon leash', 'Accessories', 75),
('Premium Cat Food', 22.50, 'cat_food.jpg', 'Gourmet cat food', 'Food', 40),
('Dog Collar', 12.99, 'collar.jpg', 'Adjustable dog collar', 'Accessories', 60);