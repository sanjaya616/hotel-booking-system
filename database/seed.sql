USE granbell_db;

-- ROOM TYPES
INSERT INTO room_type (type_name, description, base_price_usd, max_guests)
VALUES
('Deluxe Sea View', 'Deluxe room with sea view and terrace', 180, 2),
('Superior Terrace', 'Superior room with terrace', 155, 2),
('Superior View Bath', 'Superior room with ocean bath', 195, 2),
('Junior Suite Ocean', 'Large junior suite with ocean view', 260, 3);

-- ROOMS
INSERT INTO room (room_type_id, room_number, floor_number, view_type)
VALUES
(1, '301', 3, 'SEA'),
(1, '302', 3, 'SEA'),
(2, '201', 2, 'CITY'),
(3, '401', 4, 'SEA'),
(4, '501', 5, 'SEA');

-- SERVICES
INSERT INTO service (service_name, category, base_price)
VALUES
('Airport Transfer', 'TRANSFER', 45),
('Couples Spa Package', 'SPA', 120),
('Romantic Dinner Setup', 'DINING', 80);

-- ADMIN USER
INSERT INTO admin_user (username, email, password_hash, role)
VALUES
('admin', 'admin@granbell.lk',
'$2y$12$wHnE8rG1kK3QkYV9uFh0Uu6ZkZ1zWnE6u5kHj5xHkPq6fYjQeZr8C', 
'ADMIN');