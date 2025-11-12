CREATE TABLE mouse (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    price DECIMAL(10,2),
    image_url VARCHAR(255),
    specifications TEXT
);

INSERT INTO mouse (name, price, image_url, specifications) VALUES
('Logitech MX Master 3S', 100.00, 'mouse.png',
 'Sensor: Darkfield High Precision\nDPI: 4000\nButtons: 7\nBattery Life: Up to 70 days\nConnectivity: Bluetooth/USB Receiver\nWeight: 141g\nCompat: Windows, macOS'),
('Razer Pro Click V2', 100.00, 'razer.png',
 'Sensor: Razer 5G Advanced\nDPI: 16000\nButtons: 8\nBattery Life: Up to 400 hours\nConnectivity: Bluetooth/2.4GHz Wireless\nWeight: 88g\nCompat: Windows, macOS'),
('Microsoft Modern Mobile Mouse', 100.00, 'microsoft.png',
 'Sensor: BlueTrack Technology\nDPI: 1000\nButtons: 3\nBattery Life: Up to 12 months\nConnectivity: Bluetooth\nWeight: 78g\nCompat: Windows, macOS');
