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
('Pedro Monteiro',  'monteiro',      'pjpmonteir00@gmail.com', '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'admin',   '2001-06-15', '+351920000009'),
('Marta Costa',     'marta.c',       'marta.c@email.com',      '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'member',  '1994-08-12', '+351930000001'),
('Bruno Gomes',     'bruno.g',       'bruno.g@email.com',      '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'member',  '1991-03-22', '+351930000002'),
('Catarina Dias',   'catarina.d',    'catarina.d@email.com',   '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'member',  '1989-12-05', '+351930000003'),
('Hugo Almeida',    'hugo.a',        'hugo.a@email.com',       '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'member',  '1996-05-14', '+351930000004'),
('Inês Castro',     'ines.c',        'ines.c@email.com',       '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'member',  '1997-11-20', '+351930000005'),
('Ricardo Neves',   'ricardo.n',     'ricardo.n@email.com',    '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'member',  '1985-02-28', '+351930000006'),
('Laura Rocha',     'laura.r',       'laura.r@email.com',      '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'member',  '1993-07-09', '+351930000007'),
('Tomás Mendes',    'tomas.m',       'tomas.m@email.com',      '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'member',  '1998-10-18', '+351930000008'),
('Diana Pinto',     'diana.p',       'diana.p@email.com',      '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'member',  '2001-04-03', '+351930000009'),
('Filipe Cruz',     'filipe.c',      'filipe.c@email.com',     '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'member',  '1990-09-25', '+351930000010'),
('David Carvalho',  'david.c',       'david.c@flowgym.com',    '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'trainer', '1987-12-15', '+351930000011'),
('Mariana Lima',    'mariana.l',     'mariana.l@flowgym.com',  '$2y$10$ZZQXh4RZy0ZnvHI831wcNukTONj/A6Nu2sstZoFurriPwgXS3wDR6', 'trainer', '1995-03-30', '+351930000012');


INSERT INTO trainers (user_id, bio, specializations, certifications, years_experience) VALUES
(2, 'Ana is a certified yoga and pilates instructor with a passion for mindful movement.',    'yoga,pilates,flexibility', 'ACE Certified, Yoga Alliance RYT-200', 8),
(3, 'João specialises in high-intensity training and functional fitness.',                    'hiit,functional,strength', 'NASM-CPT, CrossFit Level 2',           6),
(4, 'Rita brings energy and expertise to every spinning and cardio session.',                 'spinning,cardio,endurance','Spinning Certified, Les Mills RPM',     5),
(20, 'David is a former athlete specializing in strength and conditioning.',                  'strength,conditioning,powerlifting', 'CSCS, NASM-PES', 10),
(21, 'Mariana is a passionate dancer turned Zumba and aerobics instructor.',                  'aerobics,zumba,dance', 'Zumba Basic, Group Fitness Certified', 4);


INSERT INTO physical_stats (user_id, weight_kg, height_cm, body_fat_pct) VALUES
(5, 78.5, 181.0, 14.2),
(6, 62.0, 165.0, 22.1),
(7, 85.0, 178.0, 18.5),
(8, 57.5, 162.0, 20.0),
(10, 65.2, 168.0, 24.5),
(11, 82.0, 185.0, 16.0),
(12, 58.5, 160.0, 21.0),
(13, 90.0, 175.0, 25.5),
(14, 55.0, 163.0, 19.5),
(15, 75.0, 180.0, 15.0),
(16, 68.0, 170.0, 22.5),
(17, 72.0, 176.0, 14.8),
(18, 60.0, 165.0, 20.0),
(19, 88.0, 188.0, 17.5);


INSERT INTO membership_plans (name, description, price, access_level, duration_months, monthly_class_limit) VALUES
('Normal',  'Gym access and group classes — up to 8 per month.',                      29.99, 'basic',   1, 8),
('Premium', 'Unlimited group classes plus one personal training session per month.',  59.99, 'premium', 1, NULL);


INSERT INTO subscriptions (member_id, membership_plan_id, start_date, end_date, status) VALUES
(5, 2, '2026-01-01', '2026-12-31', 'active'),   -- Miguel   — Premium
(6, 2, '2026-05-01', '2026-05-31', 'active'),   -- Sofia    — Premium
(7, 1, '2026-05-01', '2026-05-31', 'active'),   -- Tiago    — Normal
(8, 1, '2026-04-01', '2027-03-31', 'active'),   -- Beatriz  — Normal
(10, 1, '2026-03-15', '2026-06-15', 'active'),
(11, 2, '2026-01-10', '2026-12-31', 'active'),
(12, 1, '2026-04-01', '2026-07-01', 'active'),
(13, 1, '2025-11-01', '2026-05-01', 'expired'),
(14, 2, '2026-05-10', '2026-06-10', 'active'),
(15, 1, '2026-02-20', '2026-08-20', 'active'),
(16, 2, '2026-05-01', '2026-05-31', 'active'),
(17, 1, '2026-01-01', '2026-12-31', 'active'),
(18, 1, '2025-12-01', '2026-03-01', 'expired'),
(19, 2, '2026-04-15', '2026-10-15', 'active');


INSERT INTO class_types (name, description, category, difficulty_level, default_duration_minutes) VALUES
('Morning Yoga',      'Gentle yoga flow to start the day',                          'flexibility', 'beginner',     60),
('HIIT Blast',        'High-intensity interval training for maximum calorie burn',  'cardio',      'advanced',     45),
('Spinning Pro',      'Indoor cycling at various intensities for all levels',       'cardio',      'intermediate', 50),
('Pilates Flow',      'Core strength and posture improvement',                      'strength',    'intermediate', 60),
('Strength Circuit',  'Full-body resistance training with weights and bodyweight',  'strength',    'intermediate', 60),
('Stretch & Recover', 'Post-workout recovery, mobility and flexibility session',    'flexibility', 'beginner',     45),
('Zumba Dance',       'High energy dance workout',                                  'cardio',      'beginner',     60),
('Powerlifting 101',  'Introduction to bench, squat, and deadlift',                 'strength',    'beginner',     90),
('Core Crusher',      '30 minutes of intense abdominal and core work',              'strength',    'advanced',     30);


INSERT INTO rooms (name, location, capacity, status) VALUES
('Studio A',       'Ground floor, east wing',  20, 'active'),
('Studio B',       'Ground floor, west wing',  15, 'active'),
('Cycling Studio', 'First floor',              18, 'active'),
('Main Gym Floor', 'Ground floor, centre',     40, 'active'),
('Dance Studio',   'Second floor, north wing', 30, 'active'),
('Outdoor Area',   'Gym backyard',             50, 'active');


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
(1, 2, 1, '2026-05-30 10:00', '2026-05-30 11:00', 20, 'scheduled'),
(2, 3, 2, '2026-05-31 11:00', '2026-05-31 12:00', 15, 'scheduled'),
(3, 4, 3, '2026-05-31 16:00', '2026-05-31 17:00', 18, 'scheduled'),
(4, 2, 1, '2026-06-01 08:00', '2026-06-01 09:00', 20, 'scheduled'),
(1, 2, 1, '2026-06-01 12:00', '2026-06-01 13:00', 20, 'scheduled'),
(5, 3, 2, '2026-06-01 18:00', '2026-06-01 19:00', 15, 'scheduled'),
(2, 3, 2, '2026-06-02 08:00', '2026-06-02 09:00', 15, 'scheduled'),
(3, 4, 3, '2026-06-02 12:00', '2026-06-02 13:00', 18, 'scheduled'),
(4, 2, 1, '2026-06-02 18:00', '2026-06-02 19:00', 20, 'scheduled'),
(6, 4, 1, '2026-06-03 08:00', '2026-06-03 09:00', 20, 'scheduled'),
(5, 3, 2, '2026-06-03 12:00', '2026-06-03 13:00', 15, 'scheduled'),
(1, 2, 1, '2026-06-03 18:00', '2026-06-03 19:00', 20, 'scheduled');


INSERT INTO class_sessions (class_type_id, trainer_id, room_id, start_time, end_time, capacity, status) VALUES
(1, 2, 1, '2026-05-30 08:00', '2026-05-30 09:00', 20, 'completed'),
(2, 3, 2, '2026-05-30 13:00', '2026-05-30 14:00', 15, 'completed'),
(3, 4, 3, '2026-05-30 18:00', '2026-05-30 19:00', 18, 'completed'),
(7, 21, 5, '2026-06-04 08:00', '2026-06-04 09:00', 30, 'scheduled'),
(8, 20, 4, '2026-06-04 12:00', '2026-06-04 13:00', 10, 'scheduled'),
(9, 3,  1, '2026-06-04 18:00', '2026-06-04 19:00', 20, 'scheduled'),
(2, 3,  2, '2026-06-05 08:00', '2026-06-05 09:00', 15, 'scheduled'),
(1, 2,  1, '2026-06-05 12:00', '2026-06-05 13:00', 20, 'scheduled'),
(7, 21, 5, '2026-06-05 18:00', '2026-06-05 19:00', 30, 'scheduled'),
(8, 20, 4, '2026-06-06 08:00', '2026-06-06 09:00', 10, 'scheduled'),
(7, 21, 5, '2026-05-31 09:00', '2026-05-31 10:00', 30, 'completed'),
(8, 20, 4, '2026-05-31 14:00', '2026-05-31 15:00', 10, 'completed');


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
(8, 15, 'enrolled', NULL),
(10, 16, 'enrolled', NULL),
(11, 16, 'enrolled', NULL),
(12, 16, 'enrolled', NULL),
(14, 16, 'enrolled', NULL),
(15, 17, 'enrolled', NULL),
(16, 17, 'enrolled', NULL),
(17, 17, 'enrolled', NULL),
(10, 18, 'enrolled', NULL),
(13, 18, 'enrolled', NULL),
(18, 18, 'enrolled', NULL),
(19, 18, 'enrolled', NULL),
(10, 15, 'enrolled', NULL),
(11, 15, 'enrolled', NULL),
(14, 15, 'enrolled', NULL),
(15, 14, 'enrolled', NULL),
(10, 23, 'enrolled', NULL),
(11, 23, 'enrolled', NULL),
(12, 24, 'enrolled', NULL),
(13, 24, 'enrolled', NULL);


INSERT INTO reviews (member_id, class_session_id, rating, comment) VALUES
(5, 13, 5, 'Fantastic session! Ana is incredibly calming and professional.'),
(6, 13, 4, 'Very relaxing and well-paced. Will definitely come back.'),
(7, 13, 5, 'Best yoga class I have ever attended. Highly recommend.'),
(5, 14, 4, 'Intense but worth every second. João pushes you just right.'),
(7, 14, 5, 'Loved the variety of exercises. Great energy in the room.'),
(6, 15, 4, 'Rita is so motivating. The spinning session flew by.'),
(8, 15, 3, 'Good class but a bit too fast for my level. Will try again.'),
(10, 13, 5, 'Great energy!'),
(11, 13, 4, 'Really enjoyed it.'),
(12, 14, 5, 'Perfect workout.'),
(13, 14, 3, 'A bit too hard for me.'),
(14, 15, 5, 'Amazing class!'),
(15, 15, 4, 'Will come back again.'),
(10, 23, 5, 'Super fun!'),
(12, 24, 4, 'Good instruction but very heavy.');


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
(4, '2026-06-16 08:00', '2026-06-16 09:00', 1),
(20, '2026-06-02 14:00', '2026-06-02 16:00', 1),
(20, '2026-06-04 14:00', '2026-06-04 16:00', 1),
(20, '2026-06-06 14:00', '2026-06-06 16:00', 1),
(21, '2026-06-03 10:00', '2026-06-03 12:00', 1),
(21, '2026-06-05 10:00', '2026-06-05 12:00', 1),
(21, '2026-06-07 10:00', '2026-06-07 12:00', 1);


INSERT INTO personal_training_bookings (member_id, trainer_id, start_time, end_time, status, notes) VALUES
(5, 2, '2026-05-14 09:00', '2026-05-14 10:00', 'confirmed', 'Focus on flexibility and lower back mobility'),
(6, 3, '2026-05-15 17:00', '2026-05-15 18:00', 'confirmed', 'Strength assessment and goal setting session'),
(7, 4, '2026-05-16 08:00', '2026-05-16 09:00', 'pending',   'Introduction to proper spinning technique'),
(8, 2, '2026-05-10 11:00', '2026-05-10 12:00', 'completed', NULL),
(5, 3, '2026-05-08 17:00', '2026-05-08 18:00', 'completed', 'Initial fitness assessment'),
(10, 20, '2026-05-20 14:00', '2026-05-20 15:00', 'confirmed', 'Powerlifting basics'),
(11, 21, '2026-05-21 10:00', '2026-05-21 11:00', 'confirmed', 'Zumba private session'),
(16, 20, '2026-05-22 15:00', '2026-05-22 16:00', 'pending',   'General strength assessment');
