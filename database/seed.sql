USE financedb;
-- Import một lần nếu muốn có dữ liệu minh họa trong tháng hiện tại.
INSERT INTO transactions (date, type, category, amount, description) VALUES
(DATE_FORMAT(CURDATE(), '%Y-%m-01'), 'income', 'Lương', 15000000, 'Lương tháng'),
(CURDATE(), 'income', 'Thưởng', 1500000, 'Thưởng dự án'),
(CURDATE(), 'expense', 'Ăn uống', 250000, 'Đi chợ và ăn uống'),
(CURDATE(), 'expense', 'Nhà ở', 3500000, 'Tiền thuê nhà'),
(CURDATE(), 'expense', 'Di chuyển', 150000, 'Xăng xe');
