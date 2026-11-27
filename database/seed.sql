USE nail_studio;
-- Passwords: admin / Admin@123  and  staff1 / Staff@123  (bcrypt hashes)
INSERT INTO users (username,email,password_hash,role) VALUES
('admin','admin@studio.test','$2y$12$Z1UFyusiV0kDF6W7yfObvuTmyvVKAKsFfL5OFtzsUwqnb80A3or8q','admin'),
('staff1','staff1@studio.test','$2y$12$gpm9kA.CRI6q1kea4F8SpOQZnsULbv7/GwU5FccFTf3c0RuQv/UxG','staff');

INSERT INTO services (name,category,price,duration_minutes) VALUES
('Classic Manicure','nail',8000,45),
('Gel Polish','nail',12000,60),
('Acrylic Full Set','nail',25000,120),
('Nail Art (per hand)','nail',6000,40),
('Everyday Makeup','makeup',15000,45),
('Bridal Makeup','makeup',60000,120),
('Evening Glam','makeup',25000,60);

INSERT INTO staff (full_name,phone,specialization) VALUES
('Aline Uwase','+250788000001','Nail technician'),
('Grace Mukamana','+250788000002','Makeup artist'),
('Diane Ingabire','+250788000003','Nail art and makeup');

INSERT INTO appointments (client_name,client_phone,service_id,staff_id,appointment_time,status) VALUES
('Sandra Keza','+250788111222',2,1,'2027-01-05 10:00:00','confirmed'),
('Peace Uwimana','+250788333444',6,2,'2027-01-06 09:00:00','pending'),
('Joy Mutoni','+250788555666',1,3,'2026-11-20 14:00:00','completed');
