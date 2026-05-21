USE smart_hrm;

CREATE TABLE IF NOT EXISTS employee_accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

INSERT INTO employee_accounts (employee_id, username, password) VALUES
(1, 'E001', '123456'),
(2, 'E002', '123456'),
(3, 'E003', '123456'),
(4, 'E004', '123456')
ON DUPLICATE KEY UPDATE username=username;
