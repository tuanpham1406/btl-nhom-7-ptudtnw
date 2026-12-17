# Hướng dẫn cho AI tiếp tục phát triển project

Đọc file này trước khi sửa mã nguồn. Tra cứu thêm `README.md`, `docs/BAO_CAO.md` và mã thực tế; không coi tài liệu là bằng chứng ứng dụng đã chạy thành công.

## 1. Mục đích và yêu cầu bài tập

Bài 19: ứng dụng web quản lý thu–chi cá nhân, dành cho một người dùng trên localhost.

Yêu cầu cần giữ:

- Thêm giao dịch: ngày, loại thu/chi, danh mục, số tiền, mô tả.
- Sửa, xóa giao dịch.
- Tìm kiếm và lọc kết hợp ngày, loại, danh mục.
- Thống kê tổng thu, tổng chi theo tháng; giao diện danh sách, form và bảng thống kê.
- Responsive và biểu đồ đơn giản.
- PHP chạy bằng XAMPP/WAMP; có trang kiểm tra “Hello Finance”.
- `transaction.php` xử lý CRUD; PHP hiển thị dữ liệu ra HTML.
- CSDL `financedb`, bảng `transactions`, đúng kiểu và NOT NULL.
- Kết nối PHP ↔ MySQL, validate server, số tiền > 0. Không có trường email nên không cần thêm email để đáp ứng mục “email đúng định dạng nếu có”.
- Nộp toàn bộ mã nguồn, SQL, báo cáo cấu trúc/chức năng/CSDL và hướng dẫn localhost.
- Người học cần giải thích được mã nguồn khi bảo vệ.

Phần sản phẩm 8 điểm; phần trả lời câu hỏi 2 điểm. Đây không phải hệ thống tài chính production.

## 2. Công nghệ và cách tổ chức

PHP thuần 7.4+, PDO MySQL, MySQL 8.0.16+ hoặc MariaDB 10.4+, HTML/CSS/JavaScript thuần. Không framework, Composer, npm build hoặc CDN. XAMPP thường kèm MariaDB; nếu giảng viên yêu cầu đúng MySQL thì dùng MySQL và chỉnh cấu hình.

```text
index.php                           Điều phối GET, đọc bộ lọc, lấy dữ liệu, gọi view
transaction.php                     Điều phối POST create/update/delete
hello.php                           Kiểm tra PHP: Hello Finance
config/database.example.php         Mẫu kết nối
config/database.php                 Cấu hình riêng, người chạy tạo, Git bỏ qua
includes/functions.php              Session, PDO, escape HTML, ngày, tiền, CSRF, redirect
includes/validation.php             Validate giao dịch, bộ lọc, chuẩn hóa query context
includes/pagination.php             Chuẩn hóa trang, khoảng dòng, URL và dãy số trang
includes/transaction_repository.php Truy vấn CRUD, tìm kiếm và thống kê
views/layout/                       Header/footer
views/transactions/                 Bố cục, form, bộ lọc, bảng, thống kê
assets/css/style.css                Giao diện responsive
assets/js/app.js                    Xác nhận xóa, kiểm tra khoảng ngày trên trình duyệt
database/financedb.sql               Tạo CSDL và bảng, không có dữ liệu mẫu
database/seed.sql                    Dữ liệu mẫu trong tháng hiện tại
tests/unit.php                      Kiểm tra validate, ngày, tiền, escape, context, CSRF
tests/database.php                  Kiểm tra tích hợp CRUD/lọc/thống kê, rollback
docs/BAO_CAO.md                      Báo cáo mô tả hệ thống
docs/CAU_HOI_BAO_VE.md               Câu hỏi và gợi ý trả lời
README.md                           Hướng dẫn Windows/macOS, xử lý lỗi và checklist
```

Các view có đuôi `.php` vì hiển thị dữ liệu động; trình duyệt nhận HTML. Không cần tạo thêm bản HTML tĩnh để thay trang chính. Giữ truy vấn trong repository, validate trong validation, và phần trình bày trong views. `transaction.php` vẫn là điểm xử lý CRUD để bám đề.

## 3. Hợp đồng dữ liệu

Bảng `transactions`:

| Trường | Kiểu/ràng buộc |
| --- | --- |
| id | INT UNSIGNED, khóa chính, tự tăng |
| date | DATE NOT NULL |
| type | ENUM('income','expense') NOT NULL |
| category | VARCHAR(100) NOT NULL |
| amount | DECIMAL(15,2) NOT NULL, CHECK amount > 0 |
| description | VARCHAR(500) NOT NULL DEFAULT '' |

Charset utf8mb4, engine InnoDB; có index `(date, type)` và `category`.

- Giá trị lưu của loại là `income`/`expense`, nhãn giao diện là Thu/Chi.
- Danh mục lấy từ `categories()` trong `includes/functions.php`, dùng chung cho form và validate.
- Ngày hợp lệ phải tồn tại, định dạng Y-m-d, nằm từ 1000-01-01 đến 9999-12-31.
- Tiền là chuỗi thập phân dương: tối đa 13 chữ số nguyên và 2 chữ số lẻ. Không nhận dấu phân cách hàng nghìn, số âm, số mũ hoặc 0.
- Lưu và định dạng tiền bằng giá trị DECIMAL dạng chuỗi, không đổi sang float để tính số dư hoặc làm tròn mất dữ liệu. Float chỉ dùng cho tỷ lệ thanh biểu đồ.
- Mô tả được rỗng, tối đa 500 ký tự UTF-8. NOT NULL không đồng nghĩa cấm chuỗi rỗng.

## 4. Hành vi hiện tại cần bảo toàn

- GET `index.php`: hiển thị trang, bộ lọc và thống kê; `edit=id` nạp giao dịch vào form.
- POST `transaction.php`: nhận action create/update/delete, ID khi cần và CSRF token.
- Ghi thành công hoặc lỗi validate: lưu thông báo/form vào session rồi redirect 303 về GET. Refresh sau redirect không gửi lại POST.
- Lỗi form giữ dữ liệu đã nhập; không để bản ghi từ GET edit ghi đè dữ liệu form vừa bị từ chối.
- Thống kê theo tháng được chọn, mặc định tháng hiện tại với timezone Asia/Ho_Chi_Minh.
- Tổng thu/chi và số dư tính trong SQL. Tháng rỗng trả 0 nhờ COALESCE.
- Khoảng thống kê thường là ngày >= đầu tháng và < đầu tháng sau. Riêng 9999-12 dùng <= 9999-12-31 để tránh năm 10000 ngoài kiểu DATE.
- Số dư là thu trừ chi của tháng, không phải số dư tích lũy.
- Bộ lọc danh sách độc lập với thống kê tháng. Đổi tháng giữ bộ lọc; sửa/xóa giữ bộ lọc và tháng qua return_query đã giới hạn trường.
- Lọc ngày bao gồm cả hai đầu; kết hợp điều kiện bằng AND, tìm từ khóa trong mô tả hoặc danh mục.
- Ký tự %, _ và ! trong từ khóa được escape để tìm theo nghĩa văn bản.
- Bộ lọc không hợp lệ báo lỗi và không lấy danh sách với điều kiện bị bỏ qua.
- Danh sách sắp date DESC, id DESC; phân trang server-side mặc định 10 dòng, cho phép 20/50.
- COUNT(*) và danh sách dùng chung transactionConditions(); LIMIT/OFFSET bind kiểu INT.
- Đổi bộ lọc hoặc số dòng về trang 1; đổi tháng giữ trang. Sửa/xóa giữ page/per_page trong return_query; trang ngoài phạm vi được giới hạn về trang cuối hợp lệ.
- Phân trang không thay đổi tổng tháng; trạng thái rỗng không hiện dãy số trang. View pagination.php có aria-current và không phụ thuộc JavaScript.
- Xác nhận xóa dùng JavaScript. Khi JavaScript tắt, xác nhận không chạy; validate và CRUD phía PHP vẫn hoạt động.
- Bảng giao dịch được cuộn ngang trên màn hình hẹp. Biểu đồ dùng HTML/CSS, không tải thư viện bên ngoài.

## 5. Nguyên tắc khi sửa

- Giữ mã dễ đọc và giải thích được trong bài báo cáo; không tự thêm framework, đăng nhập hay chức năng ngoài phạm vi.
- Không ghép dữ liệu người dùng trực tiếp vào SQL. Dùng prepared statements; tên cột động chỉ từ danh sách cố định trong mã.
- Escape nội dung khi xuất HTML bằng `e()`; giữ CSRF cho thao tác ghi. POST không tự bảo vệ khỏi CSRF hoặc mã hóa dữ liệu.
- Redirect chỉ về index.php, không nhận URL đích tùy ý từ request.
- Không in lỗi PDO, mật khẩu hoặc DSN lên giao diện; ghi lỗi kỹ thuật bằng error_log.
- Không đưa config/database.php hoặc thông tin đăng nhập thật lên Git. Bản example có password rỗng là mẫu, không phải khuyến nghị dùng mật khẩu rỗng.
- Không thêm khoảng trắng/indent bên trong textarea quanh nội dung PHP vì sẽ thay đổi giá trị form.
- Nếu đổi hành vi, cấu trúc hoặc quy tắc dữ liệu, cập nhật README, báo cáo và test liên quan.
- Không tự cài PHP/XAMPP, mở cổng, đổi firewall hoặc chạy dịch vụ trên máy công ty. Người dùng đã nêu máy chịu chính sách bảo mật công ty/SOC2. Chỉ dùng môi trường được cho phép; Docker cũng không mặc nhiên được phép.
- Chỉ commit/push khi người dùng yêu cầu. Remote hiện được cấu hình cho GitHub repository `https://github.com/tuanpham1406/btl-nhom-7-ptudtnw`, nhánh main; kiểm tra lại trạng thái Git và remote trước thao tác.

## 6. Chạy và kiểm tra

Xem hướng dẫn từng bước cho Windows/macOS trong README. Tóm tắt:

1. Trên máy được phép, bật Apache và MySQL/MariaDB.
2. Đặt project trong document root (htdocs của XAMPP hoặc www của WAMP).
3. Mở hello.php qua URL localhost, không dùng file://.
4. Import database/financedb.sql qua phpMyAdmin hoặc MySQL client.
5. Sao chép config/database.example.php thành config/database.php và điền thông tin thực tế.
6. Có thể import seed.sql một lần. Import lại sẽ thêm các dòng mẫu trùng.
7. Mở index.php qua localhost.

Chạy từ gốc project khi có PHP CLI:

```sh
php -l index.php
php -l transaction.php
php tests/unit.php
php tests/database.php
node --check assets/js/app.js
```

Lint cả các file PHP khác nếu đã sửa chúng. Node chỉ phục vụ kiểm tra JS, không phải điều kiện chạy ứng dụng.

Test database chỉ được chạy trên CSDL phát triển đã import schema. Script chỉ chạy qua CLI, tạo dữ liệu trong transaction rồi rollback ở finally, không thực thi DDL. Test tìm một khoảng tháng trống để số liệu thật không làm sai kết quả.

Kiểm tra trình duyệt: thêm/sửa/xóa, hủy xác nhận xóa, refresh sau POST, lỗi input, tìm kiếm tiếng Việt, lọc kết hợp, giữ bộ lọc, tháng rỗng, ranh giới tháng, số tiền lẻ và màn hình điện thoại. Kiểm tra dữ liệu lưu thực sự trong MySQL, không chỉ nhìn giao diện.

## 7. Trạng thái xác minh và phần còn lại

Tại thời điểm tạo hướng dẫn này:

- Đã viết mã nguồn, SQL, README hai hệ điều hành, báo cáo và câu hỏi bảo vệ.
- Đã kiểm tra cú pháp JavaScript bằng node --check.
- Đã kiểm tra tĩnh các đường dẫn include/asset nội bộ và dấu ngoặc CSS.
- Chưa chạy PHP lint, unit test PHP, integration test MySQL hoặc kiểm thử trình duyệt: máy phát triển chưa có PHP; không cài thêm môi trường trên máy công ty.
- Chưa xác nhận chạy thực tế trên cả Windows và macOS. Có hướng dẫn cho hai hệ điều hành không đồng nghĩa đã kiểm thử cả hai.

Ưu tiên tiếp theo là xác minh PHP/MySQL và giao diện trên môi trường được phép, sửa lỗi nếu tìm thấy rồi cập nhật trạng thái kiểm thử. Không tuyên bố test đạt hoặc ứng dụng đã sẵn sàng nộp chỉ vì có sẵn file test/tài liệu. Khi báo cáo kết quả, tách rõ kiểm tra tĩnh, chạy PHP, kiểm thử CSDL và kiểm thử trình duyệt.

### Cập nhật phân trang

Đã bổ sung `includes/pagination.php`, `views/transactions/pagination.php`, kiểm tra đơn vị và tích hợp cho phân trang. Các bài kiểm tra PHP mới chưa chạy trên máy hiện tại do chưa có PHP. README có kết quả kiểm thử Windows trước thay đổi này; không coi đó là kết quả kiểm thử phân trang. Báo cáo PDF đã bỏ hai phần “Giới hạn kiểm thử” và “Kết luận” theo yêu cầu người dùng, thay bằng mô tả phân trang.
