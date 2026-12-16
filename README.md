# Finance — Quản lý thu chi cá nhân

PHP thuần (PHP 7.4 trở lên), PDO MySQL và MySQL 8.0.16+ hoặc MariaDB 10.4 trở lên. Không cần Composer, Node.js hoặc Internet khi sử dụng ứng dụng.

## Chạy trên Windows

1. Cài XAMPP có PHP và MariaDB. Mở **XAMPP Control Panel**, Start **Apache** và **MySQL**.
2. Chép thư mục project vào `C:\xampp\htdocs\BTL_Nhom7_PTUDTNW` (điều chỉnh nếu XAMPP cài ở nơi khác).
3. Mở `http://localhost/BTL_Nhom7_PTUDTNW/hello.php`. Trang phải hiện **Hello Finance**.
4. Mở `http://localhost/phpmyadmin`, chọn **Import**, chọn `database/financedb.sql`, thực hiện import. File tự tạo và chọn CSDL `financedb`.
5. Sao chép `config/database.example.php` thành `config/database.php`. Điền host, port, user và password đúng với MySQL của máy. XAMPP mặc định thường là user `root`, password rỗng; hãy dùng giá trị thực tế của bạn.
6. Có thể import thêm `database/seed.sql` một lần để có dữ liệu mẫu trong tháng hiện tại. Import lại sẽ thêm dữ liệu trùng.
7. Mở `http://localhost/BTL_Nhom7_PTUDTNW/`.

Nếu dùng WAMP: đặt project trong thư mục `www` của WAMP, bật dịch vụ và thực hiện các bước import/cấu hình tương tự.

## Chạy trên macOS

1. Cài XAMPP bản phù hợp với máy. Mở trình quản lý XAMPP, vào **Manage Servers**, Start **Apache Web Server** và **MySQL Database**.
2. Đặt project vào thư mục `htdocs` của bản cài. Với bản cài native thông thường, đường dẫn là `/Applications/XAMPP/xamppfiles/htdocs/BTL_Nhom7_PTUDTNW`. Nếu bản cài có nút **Open Application Folder**, dùng nút đó để xác định vị trí thực tế.
3. Mở `http://localhost/BTL_Nhom7_PTUDTNW/hello.php`, kiểm tra **Hello Finance**.
4. Mở `http://localhost/phpmyadmin`, import `database/financedb.sql`.
5. Sao chép `config/database.example.php` thành `config/database.php`, sửa thông tin kết nối theo MySQL đang chạy.
6. Import `database/seed.sql` nếu cần dữ liệu mẫu, sau đó mở `http://localhost/BTL_Nhom7_PTUDTNW/`.

## Cấu trúc và chức năng

- `index.php`: đọc và validate bộ lọc, lấy dữ liệu, gọi giao diện.
- `views/`: các phần HTML/PHP cho form, danh sách, bộ lọc, thống kê và bố cục.
- `includes/transaction_repository.php`: truy vấn CRUD và thống kê MySQL.
- `includes/validation.php`: quy tắc kiểm tra giao dịch và bộ lọc.
- `transaction.php`: nhận POST để thêm/sửa/xóa, validate phía PHP, chuyển hướng sau xử lý.
- `includes/functions.php`: kết nối PDO, danh mục, CSRF, định dạng và escape HTML.
- `config/database.example.php`: mẫu cấu hình; `database.php` là cấu hình riêng, được ưu tiên nếu tồn tại.
- `assets/`: CSS và JavaScript xác nhận xóa/kiểm tra khoảng ngày. Biểu đồ dùng thanh HTML/CSS nên không cần thư viện ngoài.
- `database/financedb.sql`: cấu trúc MySQL; `seed.sql`: dữ liệu mẫu tùy chọn.
- `hello.php`: kiểm tra PHP.

Thống kê tháng độc lập với bộ lọc danh sách. Số dư là thu trừ chi của tháng, không phải số dư tích lũy. Dữ liệu tiền lưu `DECIMAL(15,2)`; giao diện giữ phần thập phân khi khác 00, không làm tròn mất dữ liệu. Đây là ứng dụng localhost một người dùng, chưa có đăng nhập.

## Xử lý lỗi thường gặp

- **Apache không chạy**: kiểm tra cổng 80/443 có bị ứng dụng khác dùng. Nếu đổi Apache sang 8080, dùng `http://localhost:8080/...`, kể cả phpMyAdmin.
- **Không kết nối CSDL**: bật MySQL, import SQL và kiểm tra cấu hình. Cổng MySQL (thường 3306) khác cổng Apache.
- **could not find driver** trong log PHP: bật extension `pdo_mysql` trong `php.ini` của PHP đang chạy, khởi động lại Apache.
- **404**: kiểm tra project nằm đúng `htdocs`/`www` và tên thư mục trong URL.
- **Trình duyệt hiện mã PHP**: truy cập bằng URL localhost qua Apache, không mở file trực tiếp.
- **Không import được CREATE DATABASE**: dùng tài khoản có quyền tạo CSDL hoặc nhờ quản trị tạo `financedb` trước và import phần bảng.

## Kiểm tra sau cài đặt

1. Thêm thu 1.000.000 và chi 250.000 cùng tháng: tổng thu 1.000.000, tổng chi 250.000, số dư 750.000.
2. Sửa khoản chi thành 300.000: số dư còn 700.000. Tải lại trang không tạo giao dịch mới.
3. Thử số tiền 0, âm, ngày sai hoặc bỏ danh mục: yêu cầu phải bị từ chối; phía PHP vẫn kiểm tra khi bỏ qua kiểm tra trình duyệt.
4. Thử nội dung `<script>alert(1)</script>` trong mô tả: được hiển thị như văn bản.
5. Kết hợp bộ lọc ngày, loại, danh mục, tìm kiếm; đặt lại để thấy toàn bộ.
6. Chọn tháng chưa có dữ liệu: tổng thu/chi và số dư đều 0. Giao dịch ngày cuối tháng chỉ thuộc tháng đó.
7. Hủy xác nhận xóa: giao dịch còn nguyên. Xác nhận: giao dịch và tổng tháng cập nhật.
8. Kiểm tra trên màn hình điện thoại; bảng được cuộn ngang khi cần.

## Tài liệu nộp và chuẩn bị báo cáo

- [Báo cáo mô tả](docs/BAO_CAO.md): cấu trúc, chức năng, CSDL, luồng xử lý và đối chiếu yêu cầu.
- [Câu hỏi bảo vệ](docs/CAU_HOI_BAO_VE.md): nội dung cần hiểu để trình bày.
- Nộp toàn bộ project kèm `database/financedb.sql`; `seed.sql` là dữ liệu mẫu riêng.
- Không đưa mật khẩu riêng của máy vào bản nộp; dùng `database.example.php` làm mẫu.

## Chạy kiểm tra bằng PHP CLI

Chỉ chạy trong môi trường đã được phép cài và sử dụng PHP/MySQL. Không cần cài thêm package.

```sh
php tests/unit.php
php tests/database.php
```

Bài unit kiểm tra validate và định dạng, không cần CSDL. Bài database cần import SQL và cấu hình kết nối trước; tự tạo dữ liệu trong transaction và rollback sau kiểm tra, không tạo/xóa bảng. Chỉ chạy trên CSDL phát triển.

Với XAMPP, nếu lệnh `php` chưa có trong PATH:

Windows PowerShell (điều chỉnh đường dẫn theo bản cài):

```powershell
& 'C:\xampp\php\php.exe' tests/unit.php
& 'C:\xampp\php\php.exe' tests/database.php
```

macOS bản XAMPP native:

```sh
/Applications/XAMPP/xamppfiles/bin/php tests/unit.php
/Applications/XAMPP/xamppfiles/bin/php tests/database.php
```

Chạy lệnh tại thư mục gốc project. Kiểm tra cú pháp file bằng `php -l ten_file.php`.

### Trạng thái xác minh

Chưa chạy PHP/MySQL hoặc kiểm thử trình duyệt trên Windows/macOS tại máy phát triển này. Máy chưa có PHP; không tự cài thêm môi trường trên máy công ty. Có thể hoàn thành xác minh bằng các lệnh và checklist ở trên trên thiết bị được phép. Không xem việc có file test là bằng chứng test đã đạt.
