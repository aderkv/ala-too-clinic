-- ============================================
-- Схема базы данных: Городская поликлиника
-- Кодировка: utf8mb4, движок: InnoDB
-- ============================================

CREATE DATABASE IF NOT EXISTS polyclinic
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE polyclinic;

-- Таблица пользователей (для авторизации и ролей)
CREATE TABLE IF NOT EXISTS users (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  full_name    VARCHAR(255) NOT NULL,
  username     VARCHAR(100) NOT NULL UNIQUE,
  email        VARCHAR(255) NOT NULL UNIQUE,
  phone        VARCHAR(30)  DEFAULT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role         ENUM('admin','doctor','patient') NOT NULL DEFAULT 'patient',
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_role (role),
  INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица врачей
CREATE TABLE IF NOT EXISTS doctors (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  user_id   INT DEFAULT NULL,
  name      VARCHAR(255) NOT NULL,
  specialty VARCHAR(255) NOT NULL,
  email     VARCHAR(255) DEFAULT NULL,
  phone     VARCHAR(30)  DEFAULT NULL,
  INDEX idx_specialty (specialty),
  CONSTRAINT fk_doctor_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица пациентов
CREATE TABLE IF NOT EXISTS patients (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT DEFAULT NULL,
  name       VARCHAR(255) NOT NULL,
  email      VARCHAR(255) DEFAULT NULL,
  phone      VARCHAR(30)  DEFAULT NULL,
  gender     ENUM('male','female','other') DEFAULT NULL,
  dob        DATE DEFAULT NULL,
  address    TEXT DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_user (user_id),
  CONSTRAINT fk_patient_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица записей на приём
CREATE TABLE IF NOT EXISTS appointments (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  patient_id        INT NOT NULL,
  doctor_id         INT NOT NULL,
  appointment_date  DATE NOT NULL,
  appointment_time  TIME NOT NULL,
  status            ENUM('Pending','Confirmed','Cancelled') NOT NULL DEFAULT 'Pending',
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_date (appointment_date),
  INDEX idx_status (status),
  CONSTRAINT fk_appt_patient FOREIGN KEY (patient_id) REFERENCES patients(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_appt_doctor  FOREIGN KEY (doctor_id)  REFERENCES doctors(id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
