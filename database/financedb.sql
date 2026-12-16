CREATE DATABASE IF NOT EXISTS financedb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE financedb;

CREATE TABLE IF NOT EXISTS transactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    type ENUM('income', 'expense') NOT NULL,
    category VARCHAR(100) NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    description VARCHAR(500) NOT NULL DEFAULT '',
    CONSTRAINT chk_positive_amount CHECK (amount > 0),
    INDEX idx_date_type (date, type),
    INDEX idx_category (category)
) ENGINE=InnoDB;
