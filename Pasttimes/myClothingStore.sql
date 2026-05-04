-

-- =========================================
-- DROP EXISTING TABLES
-- =========================================
DROP TABLE IF EXISTS tblAorder;
DROP TABLE IF EXISTS tblClothes;
DROP TABLE IF EXISTS tblAdmin;
DROP TABLE IF EXISTS tblUser;

-- =========================================
-- CREATE tblUser TABLE
-- =========================================
CREATE TABLE tblUser (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    username VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    is_verified TINYINT DEFAULT 0,
    is_admin TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- CREATE tblAdmin TABLE
-- =========================================
CREATE TABLE tblAdmin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    admin_level INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES tblUser(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- CREATE tblClothes TABLE
-- =========================================
CREATE TABLE tblClothes (
    clothing_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    price DECIMAL(10, 2) NOT NULL,
    size VARCHAR(50),
    color VARCHAR(100),
    quantity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- CREATE tblAorder TABLE (Orders)
-- =========================================
CREATE TABLE tblAorder (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    clothing_id INT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    quantity INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES tblUser(id) ON DELETE CASCADE,
    FOREIGN KEY (clothing_id) REFERENCES tblClothes(clothing_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- INSERT SAMPLE DATA INTO tblUser
-- =========================================
INSERT INTO tblUser (name, email, username, password, is_verified, is_admin) VALUES
('John Doe', 'john.doe@abc.co.za', 'johndoe', '29ef52e7563626a96cea7f4b4085c124', 1, 0),
('Jane Smith', 'jane.smith@example.com', 'janesmith', '5f4dcc3b5aa765d61d8327deb882cf99', 1, 0),
('Admin User', 'admin@clothing.store', 'admin', '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8', 1, 1),
('Michael Johnson', 'm.johnson@email.com', 'mjohnson', 'c20ad4d76fe97759aa27a0c99bff6710', 1, 0),
('Sarah Williams', 'sarah.w@mail.com', 'sarahw', 'd41d8cd98f00b204e9800998ecf8427e', 0, 0),
('David Brown', 'david.brown@mail.com', 'dbrown', 'e4d909c290d0fb1ca068ffaddf22cbd0', 1, 0),
('Emma Wilson', 'emma.w@example.com', 'emmaw', '5d93ceb70e2bf5daa242b5b2d5e5f7b6', 1, 0),
('Robert Taylor', 'robert.taylor@mail.com', 'rtaylor', '6512bd43d9caa6e02c990b0a82652dca', 1, 0),
('Lisa Anderson', 'lisa.anderson@mail.com', 'landerson', 'c9f0f895fb98ab9159f51fd0297e236d', 1, 0),
('James Thomas', 'james.thomas@email.com', 'jthomas', '92cc227532d17e56e07902b8f844eaed', 0, 0),
('Amanda Martinez', 'amanda.m@mail.com', 'amartinez', 'e807f1fcf82d132f9bb018ca6738a19f', 1, 0),
('Christopher Lee', 'chris.lee@example.com', 'clee', '5c58d3d76ff2d4797cf8e7a70db61000', 1, 0),
('Rachel Garcia', 'rachel.g@mail.com', 'rgarcia', '9b0f28f3e88e3c5f7f3e6f6d5b8a8c1b', 1, 0),
('Daniel White', 'daniel.white@email.com', 'dwhite', 'c6e12b11e80b9b4e3b5a1f6e8b0c7f2d', 1, 0),
('Olivia Harris', 'olivia.harris@mail.com', 'oharris', 'f7e6f5f4f3f2f1f0e9e8e7e6e5e4e3e2', 0, 0),
('William Clark', 'william.c@example.com', 'wclark', 'a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6', 1, 0),
('Sophia Lewis', 'sophia.lewis@mail.com', 'slewis', 'b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7', 1, 0),
('Matthew Walker', 'matthew.w@email.com', 'mwalker', 'c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8', 1, 0),
('Isabella Hall', 'isabella.hall@mail.com', 'ihall', 'd4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9', 1, 0),
('Joseph Young', 'joseph.young@email.com', 'jyoung', 'e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0', 1, 0),
('Ava Hernandez', 'ava.h@mail.com', 'ahernandez', 'f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1', 0, 0),
('Lucas King', 'lucas.king@example.com', 'lking', 'g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2', 1, 0),
('Mia Wright', 'mia.wright@mail.com', 'mwright', 'h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3', 1, 0),
('Benjamin Lopez', 'benjamin.l@email.com', 'blopez', 'i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4', 1, 0),
('Charlotte Scott', 'charlotte.s@mail.com', 'cscott', 'j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5', 1, 0),
('Elijah Green', 'elijah.green@example.com', 'egreen', 'k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6', 1, 0),
('Amelia Adams', 'amelia.adams@mail.com', 'aadams', 'l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6a7', 1, 0),
('Mason Nelson', 'mason.nelson@email.com', 'mnelson', 'm3n4o5p6q7r8s9t0u1v2w3x4y5z6a7b8', 1, 0),
('Harper Carter', 'harper.carter@mail.com', 'hcarter', 'n4o5p6q7r8s9t0u1v2w3x4y5z6a7b8c9', 0, 0),
('Logan Mitchell', 'logan.m@example.com', 'lmitchell', 'o5p6q7r8s9t0u1v2w3x4y5z6a7b8c9d0', 1, 0);

-- =========================================
-- INSERT SAMPLE DATA INTO tblClothes
-- =========================================
INSERT INTO tblClothes (name, description, category, price, size, color, quantity) VALUES
('Classic Cotton T-Shirt', 'Comfortable everyday t-shirt made of 100% cotton', 'Men', 19.99, 'M', 'Navy Blue', 50),
('Denim Jeans', 'High-quality denim jeans with perfect fit', 'Men', 49.99, '32', 'Dark Blue', 35),
('Summer Dress', 'Light and breezy summer dress for warm weather', 'Women', 39.99, 'S', 'Floral', 28),
('Casual Hoodie', 'Warm and cozy hoodie for casual outings', 'Unisex', 59.99, 'L', 'Grey', 42),
('Wool Sweater', 'Premium wool sweater for winter', 'Women', 79.99, 'M', 'Cream', 15),
('Cargo Shorts', 'Durable cargo shorts with multiple pockets', 'Men', 34.99, '34', 'Khaki', 40),
('Yoga Pants', 'Flexible and comfortable yoga pants', 'Women', 64.99, 'M', 'Black', 55),
('Leather Jacket', 'Stylish leather jacket for all seasons', 'Unisex', 149.99, 'L', 'Brown', 20),
('Polo Shirt', 'Classic polo shirt for casual or business', 'Men', 29.99, 'M', 'White', 60),
('Maxi Skirt', 'Elegant maxi skirt for formal occasions', 'Women', 69.99, 'S', 'Black', 12),
('Chino Pants', 'Comfortable chino pants for everyday wear', 'Men', 44.99, '32', 'Beige', 38),
('Crop Top', 'Trendy crop top for summer', 'Women', 24.99, 'S', 'Pink', 45),
('Windbreaker Jacket', 'Lightweight windbreaker for outdoor activities', 'Unisex', 54.99, 'M', 'Blue', 25),
('Formal Dress Shirt', 'Professional dress shirt for formal wear', 'Men', 54.99, 'M', 'White', 30),
('Denim Skirt', 'Classic denim skirt for casual style', 'Women', 44.99, 'M', 'Blue', 35),
('Tank Top', 'Basic tank top for layering', 'Unisex', 14.99, 'M', 'White', 80),
('Leather Boots', 'Premium leather boots for winter', 'Women', 119.99, '7', 'Black', 18),
('Linen Shirt', 'Breathable linen shirt for hot weather', 'Men', 39.99, 'L', 'Cream', 22),
('Athletic Leggings', 'Moisture-wicking leggings for workouts', 'Women', 49.99, 'M', 'Black', 65),
('Blazer Jacket', 'Professional blazer for business meetings', 'Unisex', 99.99, 'M', 'Navy', 14),
('Denim Jacket', 'Classic denim jacket for all seasons', 'Unisex', 69.99, 'M', 'Blue', 28),
('Gym Shorts', 'Comfortable gym shorts for training', 'Men', 24.99, 'M', 'Black', 72),
('Evening Gown', 'Elegant gown for formal events', 'Women', 189.99, 'S', 'Red', 8),
('Oxford Shoes', 'Classic oxford shoes for formal occasions', 'Men', 79.99, '10', 'Black', 16),
('Sweater Vest', 'Layerable sweater vest for varied looks', 'Unisex', 44.99, 'M', 'Navy', 24),
('Shorts', 'Casual shorts for everyday wear', 'Unisex', 29.99, 'M', 'Khaki', 50),
('Turtleneck Sweater', 'Warm turtleneck for cold weather', 'Women', 59.99, 'M', 'Black', 19),
('Swim Trunks', 'Quick-dry swim trunks for beach', 'Men', 34.99, 'M', 'Blue', 32),
('Cardigan', 'Versatile cardigan for layering', 'Women', 54.99, 'M', 'Beige', 26),
('Parka Coat', 'Insulated parka coat for extreme cold', 'Unisex', 129.99, 'M', 'Black', 11);

-- =========================================
-- INSERT SAMPLE DATA INTO tblAdmin
-- =========================================
INSERT INTO tblAdmin (user_id, admin_level) VALUES
(3, 2),
(1, 1);

-- =========================================
-- INSERT SAMPLE DATA INTO tblAorder
-- =========================================
INSERT INTO tblAorder (user_id, clothing_id, quantity, total_price, status) VALUES
(1, 1, 2, 39.98, 'completed'),
(2, 3, 1, 39.99, 'completed'),
(4, 2, 1, 49.99, 'pending'),
(5, 4, 1, 59.99, 'pending'),
(6, 5, 1, 79.99, 'completed'),
(7, 7, 2, 129.98, 'completed'),
(8, 9, 1, 29.99, 'pending'),
(9, 10, 1, 69.99, 'completed'),
(10, 12, 3, 74.97, 'pending'),
(11, 6, 2, 69.98, 'completed'),
(12, 8, 1, 149.99, 'pending'),
(13, 14, 1, 54.99, 'completed'),
(14, 15, 1, 44.99, 'pending'),
(15, 16, 5, 74.95, 'completed'),
(16, 17, 1, 119.99, 'pending'),
(17, 18, 2, 79.98, 'completed'),
(18, 19, 1, 49.99, 'pending'),
(19, 20, 1, 99.99, 'completed'),
(20, 21, 1, 69.99, 'pending'),
(21, 22, 3, 74.97, 'completed'),
(22, 23, 1, 189.99, 'pending'),
(23, 24, 1, 79.99, 'completed'),
(24, 25, 2, 89.98, 'pending'),
(25, 26, 4, 119.96, 'completed'),
(26, 27, 1, 59.99, 'pending'),
(27, 28, 2, 69.98, 'completed'),
(28, 29, 1, 54.99, 'pending'),
(29, 30, 1, 129.99, 'completed'),
(30, 1, 2, 39.98, 'pending'),
(1, 3, 1, 39.99, 'completed');
