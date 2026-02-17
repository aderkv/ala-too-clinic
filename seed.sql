-- ============================================
-- Начальные данные (seed) для поликлиники
-- Пароли хранятся в виде bcrypt-хэша
-- ============================================

USE polyclinic;

-- Администратор: admin@mail.com / Admin12345!
INSERT INTO users (full_name, username, email, phone, password_hash, role)
VALUES ('Администратор', 'admin', 'admin@mail.com', '+996-555-000-001',
        '$2y$10$Lf1lcgle.b4wf5IuOSb/BODkmqW56Eep935pGcFo6fNjIw4eIrh7S', 'admin');

-- Врач: doctor@mail.com / Doctor123!
INSERT INTO users (full_name, username, email, phone, password_hash, role)
VALUES ('Иванов Сергей Петрович', 'doctor1', 'doctor@mail.com', '+996-555-000-002',
        '$2y$10$kmbWfkZl/V3wT72jrLyD6.6RI4O0pqd1ME29ytsb8ScKrzcZ4HLsW', 'doctor');

-- Пациент: patient@mail.com / Patient123!
INSERT INTO users (full_name, username, email, phone, password_hash, role)
VALUES ('Петрова Анна Ивановна', 'patient1', 'patient@mail.com', '+996-555-000-003',
        '$2y$10$5hA0nz2lgniDkPHVcQzZoOhD6B9fYBchE.q3d2LO37/t.5Xb7enKK', 'patient');

-- ============================================
-- Врачи (кыргызские имена)
-- ============================================

-- Врач 1 (связан с user id=2)
INSERT INTO doctors (user_id, name, specialty, email, phone)
VALUES (2, 'Иванов Сергей Петрович', 'Терапевт', 'doctor@mail.com', '+996-555-000-002');

INSERT INTO doctors (user_id, name, specialty, email, phone)
VALUES (NULL, 'Асанов Бакыт Турдалиевич', 'Кардиолог', 'asanov.bakyt@mail.com', '+996-770-112-233');

INSERT INTO doctors (user_id, name, specialty, email, phone)
VALUES (NULL, 'Жумабекова Айгуль Сапаровна', 'Невролог', 'jumabekova.a@mail.com', '+996-555-334-455');

INSERT INTO doctors (user_id, name, specialty, email, phone)
VALUES (NULL, 'Токтосунов Эрлан Маратович', 'Хирург', 'toktosunov.e@mail.com', '+996-700-556-677');

INSERT INTO doctors (user_id, name, specialty, email, phone)
VALUES (NULL, 'Кулбаева Нуржан Кыдыровна', 'Педиатр', 'kulbaeva.n@mail.com', '+996-559-778-899');

INSERT INTO doctors (user_id, name, specialty, email, phone)
VALUES (NULL, 'Мамытов Айбек Жолдошевич', 'Офтальмолог', 'mamytov.a@mail.com', '+996-502-990-011');

INSERT INTO doctors (user_id, name, specialty, email, phone)
VALUES (NULL, 'Сатыбалдиева Бегимай Алмазовна', 'Дерматолог', 'satybaldieva.b@mail.com', '+996-707-223-344');

INSERT INTO doctors (user_id, name, specialty, email, phone)
VALUES (NULL, 'Абдиев Тимур Эркинович', 'Ортопед', 'abdiev.t@mail.com', '+996-550-445-566');

-- ============================================
-- Пациенты (кыргызские имена)
-- ============================================

-- Пациент 1 (связан с user id=3)
INSERT INTO patients (user_id, name, email, phone, gender, dob, address)
VALUES (3, 'Петрова Анна Ивановна', 'patient@mail.com', '+996-555-000-003',
        'female', '1990-05-15', 'г. Бишкек, ул. Абдрахманова, 120');

INSERT INTO patients (user_id, name, email, phone, gender, dob, address)
VALUES (NULL, 'Алымбеков Нурлан Бакытович', 'alymbekov.n@mail.com', '+996-770-101-202',
        'male', '1985-03-22', 'г. Бишкек, ул. Токтогула, 45');

INSERT INTO patients (user_id, name, email, phone, gender, dob, address)
VALUES (NULL, 'Сагынбаева Жаркынай Талантовна', 'sagynbaeva.zh@mail.com', '+996-555-303-404',
        'female', '1998-11-10', 'г. Бишкек, мкр. Джал, д. 8, кв. 15');

INSERT INTO patients (user_id, name, email, phone, gender, dob, address)
VALUES (NULL, 'Турдубаев Азамат Кубанычбекович', 'turdubaev.a@mail.com', '+996-700-505-606',
        'male', '1976-07-03', 'г. Бишкек, ул. Киевская, 200');

INSERT INTO patients (user_id, name, email, phone, gender, dob, address)
VALUES (NULL, 'Калыкова Мээрим Арслановна', 'kalykova.m@mail.com', '+996-559-707-808',
        'female', '2001-01-25', 'г. Бишкек, бул. Эркиндик, 30');

INSERT INTO patients (user_id, name, email, phone, gender, dob, address)
VALUES (NULL, 'Осмонов Бекжан Суйунбекович', 'osmonov.b@mail.com', '+996-502-909-010',
        'male', '1992-09-17', 'г. Бишкек, ул. Манаса, 75');

INSERT INTO patients (user_id, name, email, phone, gender, dob, address)
VALUES (NULL, 'Эшматова Айдана Эшматовна', 'eshmatova.a@mail.com', '+996-707-111-222',
        'female', '1988-04-30', 'г. Бишкек, ул. Исанова, 55');

-- ============================================
-- Записи на приём (тестовые)
-- ============================================

INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status)
VALUES (1, 1, CURDATE() + INTERVAL 3 DAY, '10:00:00', 'Pending');

INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status)
VALUES (2, 2, CURDATE() + INTERVAL 1 DAY, '09:30:00', 'Confirmed');

INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status)
VALUES (3, 3, CURDATE() + INTERVAL 5 DAY, '14:00:00', 'Pending');

INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status)
VALUES (4, 4, CURDATE() + INTERVAL 2 DAY, '11:00:00', 'Cancelled');

INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status)
VALUES (5, 5, CURDATE() + INTERVAL 7 DAY, '16:00:00', 'Pending');

INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status)
VALUES (6, 6, CURDATE() + INTERVAL 4 DAY, '08:30:00', 'Confirmed');

INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status)
VALUES (7, 7, CURDATE() + INTERVAL 6 DAY, '15:30:00', 'Pending');
