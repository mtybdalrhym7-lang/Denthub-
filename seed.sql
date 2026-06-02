-- Seed data for DentHub

USE denthub_db;

-- Insert Universities
INSERT INTO universities (name, city) VALUES 
('جامعة إب', 'إب'),
('جامعة صنعاء', 'صنعاء'),
('جامعة تعز', 'تعز');

-- Insert Levels
INSERT INTO levels (name) VALUES 
('المستوى الأول'),
('المستوى الثاني'),
('المستوى الثالث'),
('المستوى الرابع'),
('المستوى الخامس');

-- Insert Subjects for Ibb University, Level 3
INSERT INTO subjects (university_id, level_id, name) VALUES 
(1, 3, 'Operative'),
(1, 3, 'Prosthodontics'),
(1, 3, 'Endodontics');

-- Insert Categories
INSERT INTO categories (name, slug) VALUES 
('أدوات حفر', 'drilling-tools'),
('مواد حشو', 'filling-materials'),
('أدوات جراحية', 'surgical-tools');

-- Insert Products
INSERT INTO products (category_id, name, description, price, stock, is_original) VALUES 
(1, 'High Speed Handpiece', 'أصلية - جودة عالية', 150.00, 50, 1),
(1, 'Low Speed Handpiece', 'تجاري - أداء جيد', 80.00, 30, 0),
(2, 'Composite Kit', 'مجموعة حشو تجميلي', 200.00, 20, 1),
(2, 'Bonding Agent', 'مادة لاصقة', 45.00, 100, 1);

-- Insert a Kit for Operative, Level 3, Ibb University
INSERT INTO kits (subject_id, name, description, price_package, is_approved_by_students) VALUES 
(1, 'Full Operative Kit - Level 3', 'حقيبة متكاملة لمادة Operative تحتوي على جميع الأدوات المطلوبة.', 450.00, 1);

-- Insert items into the Kit
-- Insert Group Orders
INSERT INTO group_orders (creator_id, product_id, target_count, current_count, discount_percentage, end_date) VALUES 
(NULL, 1, 5, 2, 10.00, DATE_ADD(NOW(), INTERVAL 7 DAY)),
(NULL, 3, 10, 8, 15.00, DATE_ADD(NOW(), INTERVAL 3 DAY));
