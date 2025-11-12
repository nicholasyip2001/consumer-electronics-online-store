CREATE TABLE laptops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    price DECIMAL(10,2),
    image_url VARCHAR(255),
    specifications TEXT
);

INSERT INTO laptops (name, price, image_url, specifications) VALUES
('Macbook Air M4', 1299.00, 'laptop.png', 'CPU: Apple M4 Chip
RAM: 8GB
Display: 13.6" Retina
Storage: 256GB SSD
Weight: 1.24kg
OS: macOS Sonoma'),
('ASUS Zenbook S16', 2549.00, 'asus.png', 'CPU: AMD Ryzen 9 8945HS
RAM: 32GB
Display: 16" OLED 3.2K
Storage: 1TB SSD
Weight: 1.5kg
OS: Windows 11'),
('HP Omnibook 5 14', 1199.00, 'hp.png', 'CPU: Intel Core i7-1360P
RAM: 16GB
Display: 14" FHD IPS
Storage: 512GB SSD
Weight: 1.35kg
OS: Windows 11');
