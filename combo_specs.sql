CREATE TABLE combo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    laptop_image_url VARCHAR(255),
    laptop_specs TEXT,
    mouse_image_url VARCHAR(255),
    mouse_specs TEXT,
    combo_specs TEXT
);

INSERT INTO combo (
    name, price,
    laptop_image_url, laptop_specs,
    mouse_image_url, mouse_specs,
    combo_specs
) VALUES (
    'Macbook Air M4 + Logitech MX Master 3S',
    1380.00,
    'laptop.png',
    'CPU: Apple M4 Chip
RAM: 8GB
Display: 13.6\" Retina
Storage: 256GB SSD
Weight: 1.24kg
OS: macOS Sonoma',
    'mouse.png',
    'Sensor: Darkfield High Precision
DPI: 4000
Buttons: 7
Battery Life: Up to 70 days
Connectivity: Bluetooth/USB Receiver
Weight: 141g
Compat: Windows, macOS',
    'Macbook Air M4 and Logitech MX Master 3S bundled at a special price!'
);
