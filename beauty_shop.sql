-- beauty_shop.sql

-- Drop existing tables to start fresh
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS products;

-- Products Table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    image_url VARCHAR(255)
);

-- Appointments Table
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    service VARCHAR(255) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Reviews Table
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data into products table
INSERT INTO products (name, price, description, image_url) VALUES
('Velvet Matte Lipstick', 24.99, 'A long-lasting matte lipstick with a smooth, velvety finish.', 'assets/images/product_1.jpg'),
('Radiant Glow Foundation', 39.50, 'A lightweight foundation that provides a natural, radiant glow.', 'assets/images/product_2.jpg'),
('Ethereal Eyeshadow Palette', 45.00, 'A collection of 12 highly pigmented, blendable eyeshadows in soft tones.', 'assets/images/product_3.jpg');

-- Insert sample data into reviews table
INSERT INTO reviews (name, rating, comment) VALUES
('Jane Doe', 5, 'Absolutely love the quality of their products. Highly recommend!'),
('Emily White', 4, 'Great service and the appointment was easy to book. The lipstick is amazing.');

-- Optional: Create a user and grant privileges
-- CREATE USER 'beauty_user'@'localhost' IDENTIFIED BY 'your_secure_password';
-- GRANT ALL PRIVILEGES ON beauty_shop.* TO 'beauty_user'@'localhost';
-- FLUSH PRIVILEGES;