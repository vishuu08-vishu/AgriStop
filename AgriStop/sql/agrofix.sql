-- AgriStop Database Schema
-- Version: 1.0
-- Created: 2023

-- Drop database if exists and create new one
DROP DATABASE IF EXISTS agristop;
CREATE DATABASE agristop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE agristop;

-- Farmers table
CREATE TABLE farmers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Admins table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Products table (Updated with tools category)
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('seeds', 'fertilizers', 'pesticides', 'tools') NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Orders table (Updated with Indian address fields and payment method)
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    farmer_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'approved', 'shipped', 'delivered') DEFAULT 'pending',
    payment_method ENUM('upi', 'cod') DEFAULT 'cod',
    tracking_info TEXT,
    delivery_name VARCHAR(100) NOT NULL,
    delivery_address TEXT NOT NULL,
    delivery_phone VARCHAR(20) NOT NULL,
    delivery_pincode VARCHAR(10),
    delivery_city VARCHAR(100),
    delivery_state VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (farmer_id) REFERENCES farmers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Order items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Crop sell requests table
CREATE TABLE crop_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    farmer_id INT NOT NULL,
    crop_name VARCHAR(100) NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    price DECIMAL(10,2),
    image VARCHAR(255),
    description TEXT,
    status ENUM('pending', 'contacted', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (farmer_id) REFERENCES farmers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Contact messages table
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Activity log table for tracking changes
CREATE TABLE activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    activity_type VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    reference_id INT,
    reference_table VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert sample admin (password: admin123)
INSERT INTO admins (username, password) VALUES 
('admin', 'admin@123');

-- Insert sample farmers (password: password123 for all)
INSERT INTO farmers (name, email, password, phone, address) VALUES 
('Nagaraj', 'nagarajhsiriyappa@gmail.com', 'Nagaraj', '9876543210', 'k Narayanapura, Bangalore, Karnataka'),
('Ramesh Kumar', 'ramesh@example.com', 'password123', '9876543211', 'MG Road, Mumbai, Maharashtra'),
('Priya Sharma', 'priya@example.com', 'password123', '9876543212', 'Civil Lines, Delhi, Delhi');

-- Insert sample products with Indian prices and tools category
INSERT INTO products (name, category, description, price, image, stock) VALUES
-- Seeds
('Wheat Seeds', 'seeds', 'High quality wheat seeds for optimal yield. Suitable for various soil types.', 250.00, 'wheat_seeds.jpg', 100),
('Basmati Rice Seeds', 'seeds', 'Premium basmati rice seeds for aromatic rice production.', 180.00, 'basmati_seeds.jpg', 80),

-- Fertilizers
('Organic Fertilizer', 'fertilizers', '100% natural plant nutrition made from composted organic matter. Improves soil health.', 150.50, 'organic_fertilizer.jpg', 50),
('NPK Fertilizer', 'fertilizers', 'Balanced NPK fertilizer (10-10-10) for overall plant growth. Suitable for most crops.', 120.75, 'npk_fertilizer.jpg', 75),

-- Pesticides
('Neem Pesticide', 'pesticides', 'Eco-friendly pest control made from neem extract. Safe for beneficial insects.', 127.50, 'neem_pesticide.jpg', 30),
('Bio Pesticide', 'pesticides', 'Natural insect repellent made from herbal extracts. Safe for organic farming.', 95.00, 'bio_pesticide.jpg', 45),

-- Tools
('Hand Trowel', 'tools', 'Sturdy hand trowel for gardening and planting work.', 45.00, 'hand_trowel.jpg', 25),
('Watering Can', 'tools', '2L plastic watering can for gentle plant watering.', 65.00, 'watering_can.jpg', 30),
('Garden Hoe', 'tools', 'Durable garden hoe for soil cultivation and weeding.', 120.00, 'garden_hoe.jpg', 15),
('Pruning Shears', 'tools', 'Sharp pruning shears for trimming plants and shrubs.', 85.00, 'pruning_shears.jpg', 20);

-- Insert sample orders with Indian addresses
INSERT INTO orders (farmer_id, total_amount, status, payment_method, delivery_name, delivery_address, delivery_phone, delivery_pincode, delivery_city, delivery_state) VALUES
(1, 527.50, 'delivered', 'cod', 'Nagaraj', 'k Narayanapura, Bangalore', '9876543210', '560036', 'Bangalore', 'Karnataka'),
(2, 275.00, 'shipped', 'upi', 'Ramesh Kumar', 'MG Road, Mumbai', '9876543211', '400001', 'Mumbai', 'Maharashtra'),
(3, 230.00, 'approved', 'cod', 'Priya Sharma', 'Civil Lines, Delhi', '9876543212', '110054', 'Delhi', 'Delhi');

-- Insert sample order items
INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(1, 1, 2, 250.00),  -- 2 x Wheat Seeds
(1, 3, 1, 150.50),  -- 1 x Organic Fertilizer
(1, 5, 1, 127.50),  -- 1 x Neem Pesticide

(2, 2, 1, 180.00),  -- 1 x Basmati Rice Seeds
(2, 6, 1, 95.00),   -- 1 x Bio Pesticide

(3, 7, 2, 45.00),   -- 2 x Hand Trowel
(3, 9, 1, 120.00), -- 1 x Garden Hoe
(3, 8, 1, 65.00);   -- 1 x Watering Can

-- Insert sample crop requests
INSERT INTO crop_requests (farmer_id, crop_name, quantity, price, description, status) VALUES
(1, 'Tomatoes', 100.00, 25.00, 'Fresh organic tomatoes from my farm', 'pending'),
(2, 'Potatoes', 200.00, 18.00, 'High quality potatoes, freshly harvested', 'contacted'),
(3, 'Onions', 150.00, 22.00, 'Red onions, good for storage', 'completed');

-- Insert sample contact messages
INSERT INTO contact_messages (name, email, subject, message) VALUES
('Rajesh Kumar', 'rajesh@example.com', 'Bulk Order Inquiry', 'I would like to inquire about bulk pricing for wheat seeds. We need approximately 500kg for our farm.'),
('Sunita Singh', 'sunita@example.com', 'Product Availability', 'Do you have organic tomato seeds in stock? I need them for my kitchen garden.');

-- Create indexes for better performance
CREATE INDEX idx_farmers_email ON farmers(email);
CREATE INDEX idx_products_category ON products(category);
CREATE INDEX idx_orders_farmer_id ON orders(farmer_id);
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_order_items_order_id ON order_items(order_id);
CREATE INDEX idx_crop_requests_farmer_id ON crop_requests(farmer_id);
CREATE INDEX idx_crop_requests_status ON crop_requests(status);

-- Create views for common queries
CREATE VIEW order_details AS
SELECT 
    o.id as order_id,
    o.farmer_id,
    f.name as farmer_name,
    f.email as farmer_email,
    o.total_amount,
    o.status as order_status,
    o.payment_method,
    o.delivery_name,
    o.delivery_address,
    o.delivery_phone,
    o.delivery_pincode,
    o.delivery_city,
    o.delivery_state,
    o.created_at as order_date,
    COUNT(oi.id) as item_count
FROM orders o
JOIN farmers f ON o.farmer_id = f.id
LEFT JOIN order_items oi ON o.id = oi.order_id
GROUP BY o.id;

CREATE VIEW product_sales AS
SELECT 
    p.id as product_id,
    p.name as product_name,
    p.category,
    SUM(oi.quantity) as total_sold,
    SUM(oi.quantity * oi.price) as total_revenue
FROM products p
LEFT JOIN order_items oi ON p.id = oi.product_id
GROUP BY p.id;

CREATE VIEW farmer_orders_summary AS
SELECT 
    f.id as farmer_id,
    f.name as farmer_name,
    COUNT(o.id) as total_orders,
    SUM(o.total_amount) as total_spent,
    MAX(o.created_at) as last_order_date
FROM farmers f
LEFT JOIN orders o ON f.id = o.farmer_id
GROUP BY f.id;

-- Create stored procedures
DELIMITER //

CREATE PROCEDURE GetFarmerOrders(IN farmer_id INT)
BEGIN
    SELECT 
        o.*,
        COUNT(oi.id) as item_count
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    WHERE o.farmer_id = farmer_id
    GROUP BY o.id
    ORDER BY o.created_at DESC;
END //

CREATE PROCEDURE GetProductsByCategory(IN category_name VARCHAR(20))
BEGIN
    SELECT * FROM products 
    WHERE category = category_name 
    ORDER BY name;
END //

CREATE PROCEDURE UpdateProductStock(IN product_id INT, IN quantity_change INT)
BEGIN
    UPDATE products 
    SET stock = stock + quantity_change 
    WHERE id = product_id;
END //

CREATE PROCEDURE GetMonthlySales()
BEGIN
    SELECT 
        YEAR(created_at) as year,
        MONTH(created_at) as month,
        COUNT(*) as order_count,
        SUM(total_amount) as total_revenue
    FROM orders
    GROUP BY YEAR(created_at), MONTH(created_at)
    ORDER BY year DESC, month DESC;
END //

DELIMITER ;

-- Create triggers
DELIMITER //

CREATE TRIGGER after_order_insert
AFTER INSERT ON orders
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (activity_type, description, reference_id, reference_table)
    VALUES ('order_created', CONCAT('New order #', NEW.id, ' created'), NEW.id, 'orders');
END //

CREATE TRIGGER after_order_update
AFTER UPDATE ON orders
FOR EACH ROW
BEGIN
    IF OLD.status != NEW.status THEN
        INSERT INTO activity_log (activity_type, description, reference_id, reference_table)
        VALUES ('order_status_changed', CONCAT('Order #', NEW.id, ' status changed from ', OLD.status, ' to ', NEW.status), NEW.id, 'orders');
    END IF;
END //

CREATE TRIGGER after_order_item_insert
AFTER INSERT ON order_items
FOR EACH ROW
BEGIN
    -- Update product stock
    UPDATE products SET stock = stock - NEW.quantity WHERE id = NEW.product_id;
END //

DELIMITER ;

-- Insert sample activity logs
INSERT INTO activity_log (activity_type, description, reference_id, reference_table) VALUES
('system', 'Database initialized successfully', NULL, 'system'),
('order_created', 'New order #1 created by farmer Nagaraj', 1, 'orders'),
('order_created', 'New order #2 created by farmer Ramesh Kumar', 2, 'orders'),
('order_created', 'New order #3 created by farmer Priya Sharma', 3, 'orders'),
('order_status_changed', 'Order #1 status changed from pending to delivered', 1, 'orders'),
('order_status_changed', 'Order #2 status changed from pending to shipped', 2, 'orders'),
('crop_request', 'New crop request submitted for Tomatoes', 1, 'crop_requests');

-- Display completion message
SELECT 'AgriStop database setup completed successfully!' as status;