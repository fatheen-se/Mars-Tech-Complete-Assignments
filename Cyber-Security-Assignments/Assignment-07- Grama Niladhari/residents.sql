-- Grama Niladhari Residents Module
-- Database setup script

CREATE DATABASE IF NOT EXISTS resident_database
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE resident_database;

DROP TABLE IF EXISTS residents;

CREATE TABLE residents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  dob DATE NOT NULL,
  nic VARCHAR(12) NOT NULL UNIQUE,
  address TEXT NOT NULL,
  phone VARCHAR(15) NOT NULL,
  email VARCHAR(100) NOT NULL,
  occupation VARCHAR(50) NULL,
  gender ENUM('Male', 'Female', 'Other') NOT NULL,
  registered_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO residents (full_name, dob, nic, address, phone, email, occupation, gender, registered_date) VALUES
('Kamal Perera', '1985-03-12', '850721234V1', 'No 12, Temple Road, Kandy', '0771234567', 'kamal.perera@example.com', 'Teacher', 'Male', '2024-01-10 09:00:00'),
('Nimali Silva', '1990-07-25', '907062345V2', 'No 45, Main Street, Mawanella', '0712345678', 'nimali.silva@example.com', 'Nurse', 'Female', '2024-02-15 10:30:00'),
('Sunil Fernando', '1978-11-02', '781152456V3', 'No 8, Station Road, Kegalle', '0763456789', 'sunil.fernando@example.com', 'Farmer', 'Male', '2024-03-20 11:15:00'),
('Chathuri Jayawardena', '1995-05-18', '957182567V4', 'No 23, Lake View, Kandy', '0704567890', 'chathuri.j@example.com', 'Engineer', 'Female', '2024-04-05 08:45:00'),
('Ruwan Bandara', '1982-09-30', '822302678V5', 'No 67, Hospital Road, Peradeniya', '0755678901', 'ruwan.bandara@example.com', 'Driver', 'Male', '2024-05-12 14:00:00'),
('Dilini Wijesinghe', '1998-01-14', '981142789V6', 'No 15, School Lane, Gampola', '0776789012', 'dilini.w@example.com', 'Accountant', 'Female', '2024-06-18 09:30:00'),
('Ajith Kumara', '1975-06-08', '752082890V7', 'No 90, Market Street, Mawanella', '0717890123', 'ajith.kumara@example.com', 'Shop Owner', 'Male', '2024-07-22 13:20:00'),
('Sachini Herath', '2000-12-03', '003042901V8', 'No 3, Garden Road, Kandy', '0788901234', 'sachini.herath@example.com', 'Student', 'Female', '2024-08-30 10:00:00'),
('Tharindu Senanayake', '1988-04-21', '884212012V9', 'No 56, Hill Street, Kegalle', '0729012345', 'tharindu.s@example.com', 'Clerk', 'Male', '2024-09-14 15:45:00'),
('Ishara Dissanayake', '1993-08-17', '938172123V0', 'No 31, New Town, Kandy', '0740123456', 'ishara.d@example.com', 'Designer', 'Other', '2024-10-25 12:00:00');
