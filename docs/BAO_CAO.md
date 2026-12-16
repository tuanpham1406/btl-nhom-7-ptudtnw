# Báo cáo bài 19 — Hệ thống quản lý thu chi cá nhân

## 1. Mục tiêu và phạm vi

Ứng dụng web giúp một người dùng ghi lại thu nhập, chi tiêu, tìm lại giao dịch và theo dõi tổng thu/chi theo tháng. Triển khai bằng PHP thuần, PDO MySQL, HTML, CSS và JavaScript. Dữ liệu lưu trong MySQL/MariaDB. Ứng dụng chạy localhost, không có đăng nhập hay phân quyền nhiều người dùng.

## 2. Đối chiếu yêu cầu

| Tiêu chí | Thành phần đáp ứng |
| --- | --- |
| YC1 (2 điểm) | Danh sách, form thêm/sửa, bộ lọc, bảng thống kê và biểu đồ thanh; CSS responsive |
| YC2 (1 điểm) | `hello.php` in Hello Finance; README hướng dẫn XAMPP trên macOS/Windows |
| YC3 (2 điểm) | `transaction.php` điều phối CRUD; `index.php` lấy dữ liệu và gọi giao diện HTML |
| YC4 (1 điểm) | `database/financedb.sql` tạo bảng đúng các trường, kiểu và NOT NULL |
| YC5 (2 điểm) | Kết nối PDO, validate phía server, tổng hợp tháng bằng SUM/CASE |
| Trả lời câu hỏi (2 điểm) | Tài liệu `CAU_HOI_BAO_VE.md`; cần tự chạy và hiểu mã nguồn |

Đây là bảng đối chiếu thiết kế, không thay thế kết quả chấm hoặc kiểm thử thực tế.

## 3. Cấu trúc thư mục

```text
index.php                          Điều phối trang danh sách/thống kê
transaction.php                    Nhận POST thêm/sửa/xóa
hello.php                          Kiểm tra PHP
config/
  database.example.php             Cấu hình mẫu
  database.php                     Cấu hình riêng (người chạy tự sao chép)
includes/
  functions.php                    Session, PDO, escape, tiền, ngày, CSRF
  validation.php                   Kiểm tra dữ liệu giao dịch và bộ lọc
  transaction_repository.php       Truy vấn CRUD và thống kê
views/
  layout/header.php                HTML head, thanh đầu trang
  layout/footer.php                Chân trang và đóng HTML
  transactions/index.php           Bố cục trang
  transactions/summary.php         Thẻ tổng quan, biểu đồ, bảng tháng
  transactions/form.php            Form thêm/sửa
  transactions/filters.php         Form lọc GET
  transactions/table.php           Bảng và thao tác
assets/css/style.css               Giao diện và responsive
assets/js/app.js                   Xác nhận xóa, kiểm tra khoảng ngày
database/financedb.sql             SQL tạo CSDL/bảng
database/seed.sql                  SQL dữ liệu mẫu tùy chọn
tests/unit.php                    Kiểm tra validate/định dạng, không cần CSDL
tests/database.php                Kiểm tra tích hợp, rollback dữ liệu thử
docs/                             Báo cáo và câu hỏi bảo vệ
README.md                         Cài đặt, cấu hình và chạy hai hệ điều hành
```

Các file giao diện dùng đuôi `.php` vì cần lặp dữ liệu và chèn giá trị động. Trình duyệt nhận HTML do PHP tạo ra; không cần một bản `.html` tĩnh riêng.

## 4. Chức năng các trang

### Trang chính — index.php

- Hiển thị tổng thu, tổng chi, số dư của tháng được chọn; mặc định tháng hiện tại theo múi giờ Việt Nam.
- Biểu đồ thanh so sánh thu/chi và bảng số liệu tháng. Không phụ thuộc CDN hoặc thư viện biểu đồ.
- Form thêm/sửa gồm ngày, loại, danh mục, số tiền và mô tả. Mô tả có thể để trống.
- Danh mục lấy từ danh sách cố định trong PHP; không có trang quản lý danh mục riêng.
- Danh sách sắp xếp ngày mới nhất trước, cùng ngày thì ID mới nhất trước.
- Lọc kết hợp khoảng ngày (bao gồm hai đầu), loại, danh mục và từ khóa trong mô tả/danh mục.
- Tìm kiếm coi ký tự `%` và `_` là nội dung thông thường, không phải wildcard người dùng nhập.
- Bộ lọc danh sách độc lập với tháng thống kê. Đổi tháng giữ bộ lọc, sửa/xóa giữ bộ lọc và tháng.
- Bộ lọc không hợp lệ hiển thị lỗi, không truy vấn danh sách với điều kiện bị bỏ qua.

### Bộ xử lý — transaction.php

Chỉ nhận POST. Kiểm tra CSRF và action, kiểm tra ID khi sửa/xóa, validate dữ liệu khi thêm/sửa. Gọi các hàm repository rồi redirect 303 về trang chính. Session lưu thông báo và nội dung form lỗi để người dùng sửa lại. Khi xóa, JavaScript yêu cầu xác nhận trên trình duyệt.

### Trang kiểm tra — hello.php

Hiển thị Hello Finance để xác nhận Apache đã thực thi PHP. Trang này không chứng minh kết nối MySQL thành công.

## 5. Mô tả cơ sở dữ liệu

CSDL: `financedb`, charset `utf8mb4`, bảng `transactions`, storage engine InnoDB.

| Trường | Kiểu | Ràng buộc/ý nghĩa |
| --- | --- | --- |
| id | INT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT |
| date | DATE | NOT NULL, ngày giao dịch |
| type | ENUM('income','expense') | NOT NULL, thu/chi |
| category | VARCHAR(100) | NOT NULL, tên danh mục |
| amount | DECIMAL(15,2) | NOT NULL, CHECK amount > 0 |
| description | VARCHAR(500) | NOT NULL DEFAULT '', được phép là chuỗi rỗng |

Chỉ mục `(date, type)` phục vụ truy vấn ngày/tháng, chỉ mục `category` hỗ trợ lọc danh mục. DECIMAL lưu số thập phân chính xác; PDO giữ giá trị tiền dạng chuỗi để định dạng, số dư cũng tính trong SQL. Chỉ tỷ lệ chiều dài thanh biểu đồ sử dụng phép chia số thực. Giao diện hiển thị đến hai số lẻ nếu khác 00.

Một số phiên bản MySQL cũ không thực thi CHECK; do đó dự án yêu cầu MySQL 8.0.16+ hoặc MariaDB 10.4+ và luôn validate ở PHP.

## 6. Luồng xử lý và tính toán

**Thêm:** form POST → kiểm tra token → validate → INSERT có tham số → thông báo session → redirect GET.

**Sửa:** GET có `edit=id` → lấy bản ghi điền form → POST action update → kiểm tra tồn tại → UPDATE theo ID → redirect.

**Xóa:** xác nhận trên trình duyệt → POST action delete và ID/token → kiểm tra tồn tại → DELETE theo ID → redirect.

**Thống kê:** tính ngày đầu tháng và đầu tháng kế tiếp rồi truy vấn:

```sql
SELECT
  COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) AS income,
  COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) AS expense,
  COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END), 0) AS balance
FROM transactions
WHERE date >= ? AND date < ?;
```

Khoảng nửa mở tránh phải tính tháng có 28/29/30/31 ngày và tận dụng chỉ mục ngày. COALESCE chuyển NULL thành 0 khi chưa có dữ liệu. Số dư là chênh lệch trong tháng, không phải số dư tích lũy.

## 7. Validate và xử lý an toàn

- Ngày phải đúng định dạng và là ngày tồn tại, trong phạm vi DATE của MySQL.
- Loại chỉ nhận income/expense, danh mục phải thuộc danh sách cho phép.
- Số tiền phải dương, tối đa 13 chữ số phần nguyên và 2 chữ số phần thập phân. Không nhận dấu phân cách hàng nghìn hoặc dạng số mũ.
- Mô tả tối đa 500 ký tự UTF-8. Không có email vì mô hình bài toán không cần trường này.
- HTML required/min/max hỗ trợ nhập liệu; PHP kiểm tra lại vì request có thể được gửi ngoài trình duyệt.
- Prepared statements tách dữ liệu khỏi cú pháp SQL. Khi xuất HTML, dùng htmlspecialchars để nội dung nhập không được thực thi như mã HTML/JavaScript.
- CSRF token kiểm tra request ghi đến từ form có phiên làm việc phù hợp; không thay thế đăng nhập.
- Lỗi PDO được ghi log, giao diện không in thông tin kết nối hoặc chi tiết SQL.

## 8. Chạy trên localhost

Thực hiện hướng dẫn Windows hoặc macOS trong `README.md`: bật Apache/MySQL, đặt project đúng document root, kiểm tra Hello Finance, import SQL, tạo cấu hình riêng rồi mở trang chính. Không mở file PHP bằng file://.

Chỉ cài môi trường trên thiết bị được phép. Với máy công ty, tuân thủ chính sách IT; không tự mở truy cập mạng, cài dịch vụ hoặc tắt phần mềm bảo vệ.

## 9. Kịch bản trình diễn và giới hạn kiểm thử

1. Mở Hello Finance và giải thích khác biệt giữa PHP hoạt động với MySQL hoạt động.
2. Thêm thu 1.000.000 và chi 250.000 cùng tháng; kiểm tra tổng và số dư 750.000.
3. Sửa chi thành 300.000; số dư 700.000; tải lại không thêm bản ghi.
4. Lọc kết hợp ngày/loại/danh mục/từ khóa; kiểm tra giữ bộ lọc sau sửa/xóa.
5. Thử tiền 0, số âm, ngày không tồn tại và nội dung mô tả chứa thẻ HTML.
6. Tháng rỗng phải hiện 0; dữ liệu ngày cuối tháng không lọt sang tháng sau.
7. Hủy rồi xác nhận xóa; thu nhỏ cửa sổ kiểm tra responsive.

Tại thời điểm soạn tài liệu, chưa thực thi PHP/MySQL trên máy phát triển do chưa có PHP và chưa cài thêm phần mềm trên máy công ty. Các bài kiểm tra trong `tests/` cần chạy tại môi trường được phép; chưa được xem là đã đạt. Có thể dùng checklist trong README để ghi kết quả khi chạy trên Windows và macOS.

## 10. Giới hạn và hướng phát triển

Bản bài tập dành cho localhost một người dùng. Chưa có xác thực, phân quyền, phân trang, ngân sách hay xuất Excel. Không dùng như dịch vụ công khai chứa dữ liệu thật khi chưa bổ sung các phần vận hành và bảo mật cần thiết.
