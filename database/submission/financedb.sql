SET NAMES utf8mb4;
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

-- Chỉ thêm mẫu nếu bảng đang trống. Không ghi đè dữ liệu đã có.
SET @empty_table = NOT EXISTS (SELECT 1 FROM transactions);
SET @today = DATE(UTC_TIMESTAMP() + INTERVAL 7 HOUR);
SET @m0 = DATE_SUB(@today, INTERVAL (DAYOFMONTH(@today) - 1) DAY);
SET @m1 = DATE_SUB(@m0, INTERVAL 1 MONTH);
SET @m2 = DATE_SUB(@m0, INTERVAL 2 MONTH);

INSERT INTO transactions (date, type, category, amount, description)
SELECT * FROM (
    SELECT @m2 AS txn_date, 'income' AS txn_type, 'Lương' AS category, 14000000 AS amount, 'Lương tháng' AS description
    UNION ALL
    SELECT @m2 + INTERVAL 3 DAY, 'expense', 'Nhà ở', 3500000, 'Tiền thuê nhà'
    UNION ALL
    SELECT @m2 + INTERVAL 6 DAY, 'expense', 'Giáo dục', 650000, 'Khóa học lập trình'
    UNION ALL
    SELECT @m2 + INTERVAL 11 DAY, 'expense', 'Sức khỏe', 230000, 'Khám mắt'
    UNION ALL
    SELECT @m2 + INTERVAL 18 DAY, 'income', 'Đầu tư', 420000, 'Lãi tiết kiệm'
    UNION ALL
    SELECT LAST_DAY(@m2), 'expense', 'Giải trí', 120000, 'Vé xem phim'
    UNION ALL
    SELECT @m1, 'income', 'Lương', 14500000, 'Lương tháng'
    UNION ALL
    SELECT @m1 + INTERVAL 2 DAY, 'expense', 'Nhà ở', 3500000, 'Tiền thuê nhà'
    UNION ALL
    SELECT @m1 + INTERVAL 8 DAY, 'expense', 'Di chuyển', 180000, 'Vé xe buýt tháng'
    UNION ALL
    SELECT @m1 + INTERVAL 12 DAY, 'expense', 'Mua sắm', 480000, 'Bàn phím'
    UNION ALL
    SELECT @m1 + INTERVAL 16 DAY, 'income', 'Thưởng', 1200000, 'Thưởng dự án'
    UNION ALL
    SELECT LAST_DAY(@m1), 'expense', 'Khác', 99000.50, 'Phí dịch vụ'
    UNION ALL
    SELECT @m0, 'income', 'Lương', 15000000, 'Lương tháng'
    UNION ALL
    SELECT @m0, 'expense', 'Nhà ở', 3500000, 'Tiền thuê nhà'
    UNION ALL
    SELECT LEAST(@today, @m0 + INTERVAL 2 DAY), 'expense', 'Di chuyển', 150000, 'Tiền xăng'
    UNION ALL
    SELECT LEAST(@today, @m0 + INTERVAL 4 DAY), 'income', 'Thưởng', 1500000, 'Thưởng hiệu suất'
    UNION ALL
    SELECT LEAST(@today, @m0 + INTERVAL 6 DAY), 'expense', 'Mua sắm', 600000, 'Đồ dùng gia đình'
    UNION ALL
    SELECT @today, 'expense', 'Ăn uống', 250000, 'Đi chợ và ăn trưa'
) AS samples
WHERE @empty_table = 1;
