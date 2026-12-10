-- =====================================================================
-- Waste Collection Management System - skema database (MySQL / MariaDB)
-- Cara pakai: phpMyAdmin > Import, atau: mysql -u root -p < database.sql
-- Password akun demo disimpan dalam bentuk hash (bcrypt), bukan teks asli.
--   admin / admin123      john / john123
-- =====================================================================
DROP DATABASE IF EXISTS waste_collection;
CREATE DATABASE waste_collection CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE waste_collection;

CREATE TABLE areas (
  area_id   INT AUTO_INCREMENT PRIMARY KEY,
  area_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE users (
  user_id       INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  address       VARCHAR(255) NULL,
  area_id       INT NULL,
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_area FOREIGN KEY (area_id) REFERENCES areas(area_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE waste_types (
  waste_type_id INT AUTO_INCREMENT PRIMARY KEY,
  type_name     VARCHAR(50) NOT NULL UNIQUE,
  is_recyclable TINYINT(1) NOT NULL DEFAULT 0,  -- 1 = bisa didaur ulang/dikompos (SDG 11.6)
  description   VARCHAR(255) NOT NULL DEFAULT ''   -- penjelasan jenis sampah untuk customer
) ENGINE=InnoDB;

CREATE TABLE pickup_schedules (
  schedule_id INT AUTO_INCREMENT PRIMARY KEY,
  pickup_date DATE NOT NULL UNIQUE               -- tanggal penjemputan yang dibuka admin
) ENGINE=InnoDB;

CREATE TABLE pickup_requests (
  request_id    INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT NOT NULL,
  waste_type_id INT NOT NULL,
  schedule_id   INT NOT NULL,
  est_weight_kg DECIMAL(6,1) NULL,               -- perkiraan berat dari customer (kg)
  est_length_cm SMALLINT UNSIGNED NULL,          -- perkiraan dimensi (cm), opsional
  est_width_cm  SMALLINT UNSIGNED NULL,
  est_height_cm SMALLINT UNSIGNED NULL,
  notes         TEXT NULL,                       -- catatan / permintaan khusus (opsional)
  status        ENUM('Pending','Approved','Rejected','Collected') NOT NULL DEFAULT 'Pending',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_req_user     FOREIGN KEY (user_id)       REFERENCES users(user_id),
  CONSTRAINT fk_req_type     FOREIGN KEY (waste_type_id) REFERENCES waste_types(waste_type_id),
  CONSTRAINT fk_req_schedule FOREIGN KEY (schedule_id)   REFERENCES pickup_schedules(schedule_id)
) ENGINE=InnoDB;

CREATE TABLE collection_records (
  record_id   INT AUTO_INCREMENT PRIMARY KEY,
  request_id  INT NOT NULL UNIQUE,               -- 1 permintaan hanya punya 1 catatan hasil
  weight_kg   DECIMAL(8,2) NOT NULL,
  recorded_by INT NOT NULL,                      -- admin yang mencatat
  recorded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_weight CHECK (weight_kg > 0),
  CONSTRAINT fk_rec_request FOREIGN KEY (request_id)  REFERENCES pickup_requests(request_id),
  CONSTRAINT fk_rec_admin   FOREIGN KEY (recorded_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- ---------------------------- data awal ------------------------------
INSERT INTO areas (area_name) VALUES ('Medan Baru'), ('Medan Selayang');

INSERT INTO users (name, username, password_hash, role, address, area_id) VALUES
 ('Admin',    'admin', '$2y$10$aevTghxIwBhJoe5sk2.3Ge56uNBOfL5WULUEIgKRJ8ge2pMTivx0y', 'admin',    '-',                   NULL),
 ('John Doe', 'john',  '$2y$10$TE35i5Gtm8PoOKfhPH47ZeePdmLbKXOpovBtFoUiqXNIuxXb4kSk.', 'customer', 'Jl. Mawar 12, Medan', 1);

INSERT INTO waste_types (type_name, is_recyclable, description) VALUES
 ('Organic',1,'Food scraps, garden trimmings and other biodegradable material. Examples: vegetable peels, leftover rice, dry leaves. Collected for composting.'),
 ('Recyclable',1,'Clean paper, cardboard, glass, plastic and metal that can be reused. Examples: bottles, cans, newspapers, cardboard boxes. Rinse and keep dry.'),
 ('Hazardous',0,'Items that can harm people or the environment. Examples: batteries, paint, chemicals, light bulbs. Pack separately and mention it in the notes.'),
 ('General',0,'Everyday household waste that cannot be recycled or composted. Examples: used tissues, snack wrappers, broken ceramics.'),
 ('Electronic',1,'Old devices and appliances. Examples: phones, chargers, cables, monitors, small appliances. Remove the batteries if you can.'),
 ('Bulky',0,'Large or heavy items that do not fit in a bag. Examples: furniture, mattresses, large appliances. Please add a size estimate.');

INSERT INTO pickup_schedules (pickup_date) VALUES
 (DATE_ADD(CURDATE(), INTERVAL 2 DAY)), (DATE_ADD(CURDATE(), INTERVAL 5 DAY)), (DATE_ADD(CURDATE(), INTERVAL 9 DAY));

-- ------------- contoh query laporan dampak (Generate Report) ----------
-- Total sampah per jenis dan persentase yang didaur ulang:
--   SELECT t.type_name, SUM(c.weight_kg) AS total_kg
--   FROM collection_records c
--   JOIN pickup_requests r ON r.request_id = c.request_id
--   JOIN waste_types t     ON t.waste_type_id = r.waste_type_id
--   GROUP BY t.type_name;
--   SELECT ROUND(100 * SUM(CASE WHEN t.is_recyclable=1 THEN c.weight_kg ELSE 0 END) / SUM(c.weight_kg), 1) AS recycled_pct
--   FROM collection_records c JOIN pickup_requests r ON r.request_id = c.request_id
--   JOIN waste_types t ON t.waste_type_id = r.waste_type_id;
-- Total per wilayah:
--   SELECT a.area_name, SUM(c.weight_kg) AS total_kg
--   FROM collection_records c JOIN pickup_requests r ON r.request_id = c.request_id
--   JOIN users u ON u.user_id = r.user_id LEFT JOIN areas a ON a.area_id = u.area_id
--   GROUP BY a.area_name;
