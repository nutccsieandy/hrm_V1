CREATE DATABASE IF NOT EXISTS smart_hrm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_hrm;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    role ENUM('admin','hr','manager','employee') DEFAULT 'hr',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_no VARCHAR(30) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    gender ENUM('男','女','其他') DEFAULT '男',
    email VARCHAR(120),
    phone VARCHAR(30),
    department_id INT,
    position VARCHAR(100),
    hire_date DATE,
    status ENUM('在職','離職','留職停薪') DEFAULT '在職',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    work_date DATE NOT NULL,
    check_in TIME,
    check_out TIME,
    status ENUM('正常','遲到','早退','缺勤') DEFAULT '正常',
    note VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS leave_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    leave_type ENUM('事假','病假','特休','公假','喪假','其他') DEFAULT '事假',
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    reason TEXT,
    status ENUM('待審核','已核准','已退回') DEFAULT '待審核',
    reviewer VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

INSERT INTO users (username, password, name, role)
VALUES ('admin', 'admin123', '系統管理員', 'admin')
ON DUPLICATE KEY UPDATE username=username;

INSERT INTO departments (id, name, description) VALUES
(1, '行政部', '行政庶務與總務管理'),
(2, '人資部', '人事資料與制度管理'),
(3, '資訊部', '系統維運與資訊服務'),
(4, '業務部', '客戶開發與銷售管理'),
(5, '財務部', '會計、出納與成本管理')
ON DUPLICATE KEY UPDATE name=VALUES(name), description=VALUES(description);

INSERT INTO employees (employee_no, name, gender, email, phone, department_id, position, hire_date, status) VALUES
('E001', '王小明', '男', 'ming@example.com', '0912000001', 3, '系統工程師', '2024-03-01', '在職'),
('E002', '林雅婷', '女', 'yating@example.com', '0912000002', 2, '人資專員', '2023-09-15', '在職'),
('E003', '張志明', '男', 'chih@example.com', '0912000003', 4, '業務專員', '2024-01-10', '在職'),
('E004', '陳怡君', '女', 'yijun@example.com', '0912000004', 1, '行政助理', '2022-07-20', '在職')
ON DUPLICATE KEY UPDATE name=VALUES(name);

INSERT INTO attendance (employee_id, work_date, check_in, check_out, status, note) VALUES
(1, CURDATE(), '08:56:00', '18:05:00', '正常', ''),
(2, CURDATE(), '09:12:00', '18:00:00', '遲到', '交通延誤'),
(3, CURDATE(), '08:50:00', '19:10:00', '正常', '加班'),
(4, CURDATE(), NULL, NULL, '缺勤', '未打卡');

INSERT INTO leave_requests (employee_id, leave_type, start_date, end_date, reason, status, reviewer) VALUES
(1, '病假', CURDATE(), CURDATE(), '身體不適', '待審核', '人資部'),
(2, '特休', DATE_ADD(CURDATE(), INTERVAL 2 DAY), DATE_ADD(CURDATE(), INTERVAL 3 DAY), '家庭安排', '待審核', '人資部'),
(4, '公假', DATE_ADD(CURDATE(), INTERVAL 1 DAY), DATE_ADD(CURDATE(), INTERVAL 1 DAY), '外部研習', '已核准', '人資部');
