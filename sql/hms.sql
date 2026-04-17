-- HMS demo schema (MySQL)
DROP DATABASE IF EXISTS hms_demo;
CREATE DATABASE hms_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hms_demo;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','doctor','user','receptionist','pharmacist') NOT NULL DEFAULT 'user',
  status ENUM('active','inactive') DEFAULT 'active',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE doctors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  specialization VARCHAR(150) DEFAULT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE patients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  dob DATE DEFAULT NULL,
  phone VARCHAR(50) DEFAULT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  doctor_id INT NOT NULL,
  patient_id INT NOT NULL,
  appointment_date DATE NOT NULL,
  appointment_time TIME NOT NULL,
  status VARCHAR(50) DEFAULT 'Pending',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
  FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE prescriptions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  doctor_id INT NOT NULL,
  patient_id INT NOT NULL,
  medicine VARCHAR(255) NOT NULL,
  dosage VARCHAR(100),
  duration VARCHAR(100),
  diagnosis TEXT,
  notes TEXT,
  issued_status ENUM('pending','issued') DEFAULT 'pending',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  message TEXT,
  type VARCHAR(50),
  is_read BOOLEAN DEFAULT FALSE,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- sample admin / doctor / users (passwords stored as MD5 for demo)
INSERT INTO users (name,email,password,role) VALUES
('Admin','admin@hms.test',MD5('admin123'),'admin'),
('Dr Karthik','karthik@hms.test',MD5('doctor123'),'doctor'),
('Anjan','anjan@hms.test',MD5('user123'),'user');

INSERT INTO doctors (name,specialization) VALUES
('Karthik','Dental Care'),
('Vivek','Cardiology');

-- Link patient record for Anjan (user id = 3 after inserts)
INSERT INTO patients (user_id,dob,phone) VALUES (3,'1990-01-01','+011234567');

-- sample appointment
INSERT INTO appointments (doctor_id,patient_id,appointment_date,appointment_time,status) VALUES
(1,3,'2026-02-20','08:30:00','Pending');
