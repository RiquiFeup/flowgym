PRAGMA foreign_keys = ON;

-- Password de todos os utilizadores: password123

INSERT INTO users (name, username, email, password_hash, role, date_of_birth, phone) VALUES
('Carlos Admin',    'carlos.admin',  'admin@flowgym.com',      '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'admin',   '1985-03-12', '+351910000001'),
('Ana Silva',       'ana.silva',     'ana@flowgym.com',        '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'trainer', '1990-07-22', '+351910000002'),
('João Mota',       'joao.mota',     'joao@flowgym.com',       '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'trainer', '1988-11-05', '+351910000003'),
('Rita Costa',      'rita.costa',    'rita@flowgym.com',       '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'trainer', '1993-02-18', '+351910000004'),
('Miguel Ferreira', 'miguel.f',      'miguel@email.com',       '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'member',  '1995-06-30', '+351920000001'),
('Sofia Martins',   'sofia.m',       'sofia@email.com',        '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'member',  '1998-09-14', '+351920000002'),
('Tiago Lopes',     'tiago.l',       'tiago@email.com',        '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'member',  '1992-04-25', '+351920000003'),
('Beatriz Sousa',   'beatriz.s',     'beatriz@email.com',      '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'member',  '2000-01-08', '+351920000004'),
('Pedro Monteiro',  'monteiro',      'pjpmonteir00@gmail.com', '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'admin',   '2001-06-15', '+351920000009');


INSERT INTO trainers (user_id, bio, specializations, certifications, years_experience) VALUES
(2, 'Ana is a certified yoga and pilates instructor with a passion for mindful movement.',    'yoga,pilates,flexibility', 'ACE Certified, Yoga Alliance RYT-200', 8),
(3, 'João specialises in high-intensity training and functional fitness.',                    'hiit,functional,strength', 'NASM-CPT, CrossFit Level 2',           6),
(4, 'Rita brings energy and expertise to every spinning and cardio session.',                 'spinning,cardio,endurance','Spinning Certified, Les Mills RPM',     5);


INSERT INTO physical_stats (user_id, weight_kg, height_cm, body_fat_pct) VALUES
(5, 78.5, 181.0, 14.2),
(6, 62.0, 165.0, 22.1),
(7, 85.0, 178.0, 18.5),
(8, 57.5, 162.0, 20.0);


INSERT INTO membership_plans (name, description, price, access_level, duration_months) VALUES
('Basic Monthly',   'Acesso ao ginásio e aulas de grupo (máx. 8/mês)',     29.99, 'basic',   1),
('Premium Monthly', 'Aulas ilimitadas + 1 sessão de PT por mês',           59.99, 'premium', 1),
('Yearly Basic',    'Plano Basic anual — 40% desconto',                    17.99, 'basic',   12),
('Yearly Premium',  'Plano Premium anual — 40% desconto',                  35.99, 'premium', 12);


INSERT INTO subscriptions (member_id, membership_plan_id, start_date, end_date, status) VALUES
(5, 4, '2026-01-01', '2026-12-31', 'active'),   -- Miguel   — Yearly Premium
(6, 2, '2026-05-01', '2026-05-31', 'active'),   -- Sofia    — Premium Monthly
(7, 1, '2026-05-01', '2026-05-31', 'active'),   -- Tiago    — Basic Monthly
(8, 3, '2026-04-01', '2027-03-31', 'active');   -- Beatriz  — Yearly Basic


INSERT INTO class_types (name, description, category, difficulty_level, default_duration_minutes) VALUES
('Morning Yoga',      'Gentle yoga flow to start the day',                          'flexibility', 'beginner',     60),
('HIIT Blast',        'High-intensity interval training for maximum calorie burn',  'cardio',      'advanced',     45),
('Spinning Pro',      'Indoor cycling at various intensities for all levels',       'cardio',      'intermediate', 50),
('Pilates Flow',      'Core strength and posture improvement',                      'strength',    'intermediate', 60),
('Strength Circuit',  'Full-body resistance training with weights and bodyweight',  'strength',    'intermediate', 60),
('Stretch & Recover', 'Post-workout recovery, mobility and flexibility session',    'flexibility', 'beginner',     45);


INSERT INTO rooms (name, location, capacity, status) VALUES
('Studio A',       'Ground floor, east wing',  20, 'active'),
('Studio B',       'Ground floor, west wing',  15, 'active'),
('Cycling Studio', 'First floor',              18, 'active'),
('Main Gym Floor', 'Ground floor, centre',     40, 'active');


INSERT INTO equipment (name, type, description, status) VALUES
('Treadmill',       'cardio',     'Commercial treadmill, max 20 km/h',      'available'),
('Stationary Bike', 'cardio',     'Upright bike with 20 resistance levels', 'available'),
('Barbell',         'strength',   'Olympic barbell 20 kg',                  'available'),
('Dumbbell Set',    'strength',   'Pairs from 2 kg to 30 kg',               'available'),
('Yoga Mat',        'flexibility','Non-slip 6 mm mat',                       'available'),
('Kettlebell',      'strength',   'Available in 8, 12, 16 and 24 kg',       'available'),
('Pull-up Bar',     'strength',   'Wall-mounted, multiple grip positions',   'available'),
('Rowing Machine',  'cardio',     'Concept2 RowErg',                        'maintenance');


INSERT INTO room_equipment (room_id, equipment_id, quantity) VALUES
(1, 5, 20),   
(1, 6, 10),   
(2, 5, 15),   
(2, 4,  8),   
(3, 2, 18),  
(4, 1,  8),   
(4, 3,  6),   
(4, 4, 12),  
(4, 7,  2),   
(4, 8,  3);   


INSERT INTO class_sessions (class_type_id, trainer_id, room_id, start_time, end_time, capacity, status) VALUES
(1, 2, 1, '2026-05-13 07:00', '2026-05-13 08:00', 20, 'scheduled'),
(2, 3, 2, '2026-05-13 18:30', '2026-05-13 19:15', 15, 'scheduled'),
(3, 4, 3, '2026-05-14 07:30', '2026-05-14 08:20', 18, 'scheduled'),
(4, 2, 1, '2026-05-14 10:00', '2026-05-14 11:00', 20, 'scheduled'),
(1, 2, 1, '2026-05-15 07:00', '2026-05-15 08:00', 20, 'scheduled'),
(5, 3, 2, '2026-05-15 19:00', '2026-05-15 20:00', 15, 'scheduled'),
(2, 3, 2, '2026-05-16 18:30', '2026-05-16 19:15', 15, 'scheduled'),
(3, 4, 3, '2026-05-16 20:00', '2026-05-16 20:50', 18, 'scheduled'),
(4, 2, 1, '2026-05-17 10:00', '2026-05-17 11:00', 20, 'scheduled'),
(6, 4, 1, '2026-05-17 19:00', '2026-05-17 19:45', 20, 'scheduled'),
(5, 3, 2, '2026-05-18 10:00', '2026-05-18 11:00', 15, 'scheduled'),
(1, 2, 1, '2026-05-18 09:00', '2026-05-18 10:00', 20, 'scheduled');


INSERT INTO class_sessions (class_type_id, trainer_id, room_id, start_time, end_time, capacity, status) VALUES
(1, 2, 1, '2026-05-06 07:00', '2026-05-06 08:00', 20, 'completed'),
(2, 3, 2, '2026-05-06 18:30', '2026-05-06 19:15', 15, 'completed'),
(3, 4, 3, '2026-05-07 07:30', '2026-05-07 08:20', 18, 'completed');

INSERT INTO class_enrollments (member_id, class_session_id, status, waitlist_position) VALUES
(5, 1,  'enrolled', NULL),
(6, 1,  'enrolled', NULL),
(7, 1,  'enrolled', NULL),
(8, 1,  'enrolled', NULL),
(5, 2,  'enrolled', NULL),
(6, 2,  'enrolled', NULL),
(7, 3,  'enrolled', NULL),
(8, 3,  'enrolled', NULL),
(5, 4,  'enrolled', NULL),
(6, 4,  'enrolled', NULL),
(5, 6,  'enrolled', NULL),
(6, 6,  'enrolled', NULL),
(7, 6,  'enrolled', NULL),
(8, 6,  'waitlist', 1),
(5, 13, 'enrolled', NULL),
(6, 13, 'enrolled', NULL),
(7, 13, 'enrolled', NULL),
(5, 14, 'enrolled', NULL),
(7, 14, 'enrolled', NULL),
(6, 15, 'enrolled', NULL),
(8, 15, 'enrolled', NULL);


INSERT INTO reviews (member_id, class_session_id, rating, comment) VALUES
(5, 13, 5, 'Fantastic session! Ana is incredibly calming and professional.'),
(6, 13, 4, 'Very relaxing and well-paced. Will definitely come back.'),
(7, 13, 5, 'Best yoga class I have ever attended. Highly recommend.'),
(5, 14, 4, 'Intense but worth every second. João pushes you just right.'),
(7, 14, 5, 'Loved the variety of exercises. Great energy in the room.'),
(6, 15, 4, 'Rita is so motivating. The spinning session flew by.'),
(8, 15, 3, 'Good class but a bit too fast for my level. Will try again.');

INSERT INTO trainer_availability_slots (trainer_id, start_time, end_time, is_active) VALUES
(2, '2026-06-02 09:00', '2026-06-02 10:00', 1),
(2, '2026-06-04 11:00', '2026-06-04 12:00', 1),
(2, '2026-06-06 09:00', '2026-06-06 10:00', 1),
(2, '2026-06-09 14:00', '2026-06-09 15:00', 1),
(2, '2026-06-11 10:00', '2026-06-11 11:00', 1),
(2, '2026-06-13 12:00', '2026-06-13 13:00', 1),
(3, '2026-06-03 17:00', '2026-06-03 18:00', 1),
(3, '2026-06-05 18:00', '2026-06-05 19:00', 1),
(3, '2026-06-08 08:00', '2026-06-08 09:00', 1),
(3, '2026-06-10 17:00', '2026-06-10 18:00', 1),
(3, '2026-06-12 18:00', '2026-06-12 19:00', 1),
(3, '2026-06-15 09:00', '2026-06-15 10:00', 1),
(4, '2026-06-04 08:00', '2026-06-04 09:00', 1),
(4, '2026-06-06 10:00', '2026-06-06 11:00', 1),
(4, '2026-06-09 08:00', '2026-06-09 09:00', 1),
(4, '2026-06-11 17:00', '2026-06-11 18:00', 1),
(4, '2026-06-13 10:00', '2026-06-13 11:00', 1),
(4, '2026-06-16 08:00', '2026-06-16 09:00', 1);

INSERT INTO personal_training_bookings (member_id, trainer_id, start_time, end_time, status, notes) VALUES
(5, 2, '2026-05-14 09:00', '2026-05-14 10:00', 'confirmed', 'Focus on flexibility and lower back mobility'),
(6, 3, '2026-05-15 17:00', '2026-05-15 18:00', 'confirmed', 'Strength assessment and goal setting session'),
(7, 4, '2026-05-16 08:00', '2026-05-16 09:00', 'pending',   'Introduction to proper spinning technique'),
(8, 2, '2026-05-10 11:00', '2026-05-10 12:00', 'completed', NULL),
(5, 3, '2026-05-08 17:00', '2026-05-08 18:00', 'completed', 'Initial fitness assessment');
