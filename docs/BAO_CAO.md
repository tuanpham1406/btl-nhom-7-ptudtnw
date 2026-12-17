# Báo cáo bài 19 — Hệ thống quản lý thu chi cá nhân

**Bài tập lớn môn Phát triển ứng dụng trên nền web**

**Danh sách thành viên Nhóm 7**

| STT | Họ và tên |
| --- | --- |
| 1 | Phạm Anh Tuấn |
| 2 | Trần Thị Lương |
| 3 | Nguyễn Thị Thu Hương |
| 4 | Khổng Minh Sang |
| 5 | Đào Thị Thu Trang |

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
transaction.php                    Điều phối đọc, thêm, sửa và xóa giao dịch
hello.php                          Kiểm tra PHP
config/
  database.example.php             Cấu hình mẫu
  database.php                     Cấu hình riêng (người chạy tự sao chép)
includes/
  functions.php                    Session, PDO, escape, tiền, ngày, CSRF
  validation.php                   Kiểm tra dữ liệu giao dịch và bộ lọc
  pagination.php                   Chuẩn hóa trang, khoảng dòng và liên kết
  transaction_repository.php       Truy vấn CRUD và thống kê
views/
  layout/header.php                HTML head, thanh đầu trang
  layout/footer.php                Chân trang và đóng HTML
  transactions/index.php           Bố cục trang
  transactions/summary.php         Thẻ tổng quan, biểu đồ, bảng tháng
  transactions/form.php            Form thêm/sửa
  transactions/filters.php         Form lọc GET
  transactions/table.php           Bảng và thao tác
  transactions/pagination.php      Thanh phân trang và chọn số dòng
assets/css/style.css               Giao diện và responsive
assets/js/app.js                   Lịch chọn ngày/tháng, xác nhận xóa và kiểm tra khoảng ngày
database/financedb.sql             SQL tạo CSDL/bảng
database/submission/financedb.sql  Bản nộp gồm cấu trúc và 18 giao dịch mẫu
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
- Danh sách sắp xếp ngày mới nhất trước, cùng ngày thì ID mới nhất trước; phân trang 10/20/50 dòng.
- Lọc kết hợp khoảng ngày (bao gồm hai đầu), loại, danh mục và từ khóa trong mô tả/danh mục.
- Tìm kiếm coi ký tự `%` và `_` là nội dung thông thường, không phải wildcard người dùng nhập.
- Bộ lọc danh sách độc lập với tháng thống kê. Đổi tháng giữ bộ lọc, sửa/xóa giữ bộ lọc và tháng.
- Bộ lọc không hợp lệ hiển thị lỗi, không truy vấn danh sách với điều kiện bị bỏ qua.

Hàm `categoryDetails()` khai báo tên, nhóm Thu/Chi và biểu tượng. JavaScript lọc các lựa chọn trong biểu mẫu và bộ lọc. Khi tắt JavaScript, cả 11 danh mục đều hiện. PHP kiểm tra tên theo `categories()` và vẫn chấp nhận các cặp loại và danh mục cũ. Cột `transactions.category` chỉ lưu tên. CSS dùng biểu tượng SVG cùng màu với chữ trong bảng và trình đơn được hỗ trợ. Trình duyệt dùng trình đơn mặc định vẫn hiển thị tên danh mục.

Danh sách dùng toàn bộ chiều rộng. JavaScript đưa biểu mẫu PHP vào `<dialog>` khi trình duyệt hỗ trợ. Khi sửa hoặc khi session có dữ liệu nhập lỗi, trang tự mở hộp thoại. Hộp thoại xóa hiển thị danh mục, ngày và số tiền trước khi gửi POST. Bấm bên ngoài giữ nguyên dữ liệu, còn Esc hoặc Hủy đóng hộp thoại. Khi tắt JavaScript, biểu mẫu nằm trên trang và thao tác xóa không có bước xác nhận.

Giao diện dùng CSS thuần. Trình duyệt hỗ trợ `base-select` hiển thị danh sách lựa chọn theo màu của ứng dụng. Trình duyệt khác dùng danh sách mặc định. Lịch JavaScript cập nhật ô ngày hoặc tháng gốc và phát sự kiện `change` để kiểm tra khoảng ngày. PHP vẫn kiểm tra dữ liệu khi gửi.

### Phân trang danh sách

`readTransactionPage()` đếm số giao dịch bằng `COUNT(*)` với cùng điều kiện tìm kiếm/lọc dùng cho truy vấn danh sách. Số trang bằng `ceil(tổng / số dòng)`, tối thiểu là 1. Trang được giới hạn trong phạm vi hợp lệ rồi tính `offset = (trang - 1) × số dòng`. Truy vấn danh sách dùng `ORDER BY date DESC, id DESC LIMIT ? OFFSET ?`; LIMIT/OFFSET được bind bằng `PDO::PARAM_INT`.

Thanh dưới bảng hiển thị khoảng dòng, tổng số giao dịch, lựa chọn 10/20/50 dòng, nút trước/sau và số trang. Trang đang xem được đánh dấu `aria-current="page"`, nút không khả dụng không có liên kết; dãy trang dài dùng dấu ba chấm. Giao diện xuống dòng phù hợp màn hình hẹp và dùng được khi tắt JavaScript.

Chuyển trang giữ từ khóa, bộ lọc và tháng thống kê. Áp dụng bộ lọc hoặc đổi số dòng trở về trang 1; sửa/xóa giữ trang. Khi xóa hết dòng của trang cuối, lần đọc tiếp theo chuyển về trang cuối còn hợp lệ. Thống kê vẫn tính trên toàn tháng, không chỉ các dòng của trang đang xem.

### Bộ xử lý — transaction.php

Khi hiển thị trang, `index.php` gọi `readTransactionPage()` trong `transaction.php` để đọc thống kê, danh sách và giao dịch cần sửa. Các truy vấn SQL nằm trong repository. Khi truy cập trực tiếp, `transaction.php` chỉ nhận POST để thêm, sửa hoặc xóa. Bộ xử lý kiểm tra CSRF và action, kiểm tra ID khi sửa/xóa, validate dữ liệu khi thêm/sửa. Gọi các hàm repository rồi redirect 303 về trang chính. Session lưu thông báo và nội dung form lỗi để người dùng sửa lại. Khi xóa, JavaScript yêu cầu xác nhận trên trình duyệt.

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

## 8. Cài đặt và chạy trên localhost

Xem [hướng dẫn cài đặt trong README](../README.md#cai-dat) cho Windows và macOS. Máy đã có lối tắt của nhóm dùng [hướng dẫn chạy nhanh](../README.md#chay-nhanh).

## 9. Trình diễn và kiểm thử

Khi bảo vệ, mở Hello Finance để kiểm tra PHP, sau đó [thực hiện một chuỗi giao dịch](../README.md#thuc-hanh). Giải thích vì sao khi lọc riêng khoản chi, tổng thu tháng vẫn giữ nguyên. Đối chiếu số dư với truy vấn ở mục 6 và dữ liệu trong bảng `transactions`.

[Lệnh kiểm thử và kết quả đã xác minh](../README.md#kiem-thu) được cập nhật tại README.
