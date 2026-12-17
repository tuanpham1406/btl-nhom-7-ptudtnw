# Câu hỏi chuẩn bị báo cáo

## 1. Vì sao không có file index.html?

Trang cần dữ liệu MySQL nên dùng PHP tạo HTML động. `index.php` điều phối dữ liệu, `views/` chứa HTML và các lệnh PHP hiển thị. Trình duyệt không chạy PHP, chỉ nhận kết quả HTML.

## 2. Luồng một request đi qua những thành phần nào?

GET index.php → đọc/validate bộ lọc → kết nối PDO → readTransactionPage() trong transaction.php → repository truy vấn → views tạo HTML. POST transaction.php → kiểm tra token/action/input → repository ghi CSDL → redirect 303 → GET trang chính.

## 3. Tại sao dùng GET để lọc, POST để ghi?

GET diễn tả truy vấn đọc, có thể lưu URL/chia sẻ bộ lọc. POST dùng cho thao tác thay đổi dữ liệu; xóa không được thực hiện chỉ bằng truy cập một liên kết. POST tự nó không mã hóa dữ liệu và không thay thế CSRF.

## 4. PDO kết nối bằng những thông tin nào?

Host, port, database name, charset, username và password. Cấu hình riêng nằm ở config/database.php, sao chép từ file example. Apache và MySQL là hai dịch vụ với hai cổng khác nhau.

## 5. Prepared statements hoạt động thế nào?

Câu SQL có placeholder; execute truyền giá trị riêng. Dữ liệu nhập không được ghép thành cú pháp SQL. Placeholder dành cho giá trị, không thay tên bảng/cột; tên cột động trong project chỉ lấy từ mã cố định.

## 6. Tại sao amount dùng DECIMAL(15,2)?

Lưu chính xác số thập phân, tối đa 15 chữ số gồm 2 chữ số sau dấu chấm. FLOAT có sai số nhị phân. Project tính SUM và số dư trong SQL, định dạng tiền từ chuỗi DECIMAL; chỉ tỷ lệ biểu đồ dùng số thực.

## 7. NOT NULL có cấm chuỗi rỗng không?

Không. NULL biểu thị không có giá trị, chuỗi rỗng vẫn là giá trị. Category còn phải được PHP kiểm tra theo danh sách; description được phép rỗng và có DEFAULT ''.

## 8. Tại sao validate ở cả trình duyệt và PHP?

Trình duyệt giúp phát hiện lỗi sớm, nhưng người dùng có thể bỏ qua hoặc gửi request trực tiếp. PHP là nơi bắt buộc kiểm tra trước INSERT/UPDATE; CSDL thêm ràng buộc bảo vệ dữ liệu.

## 9. Kiểm tra email ở đâu?

Không có trường email trong mô hình giao dịch nên không thêm email chỉ để validate. Nếu mở rộng có email, kiểm tra server bằng filter_var với FILTER_VALIDATE_EMAIL và kiểm tra độ dài/phạm vi theo yêu cầu.

## 10. Thống kê tháng được tính ra sao?

Lọc ngày >= đầu tháng và < đầu tháng sau; SUM(CASE WHEN type...) tính thu/chi, COALESCE trả 0 khi không có giao dịch. Số dư bằng thu trừ chi của tháng. Xem hàm monthlySummary trong repository.

## 11. Vì sao không dùng MONTH(date) = tháng thôi?

Chỉ lọc tháng sẽ gộp nhiều năm. Có thể dùng MONTH và YEAR, nhưng khoảng ngày vừa rõ ràng vừa thuận lợi cho chỉ mục date thông thường.

## 12. Làm thế nào tránh thêm lặp khi refresh?

Sau khi POST, server trả redirect 303 về trang GET. Refresh tải lại GET thay vì gửi lại POST. Đây không phải cơ chế chống mọi lần nhấn gửi trùng đồng thời.

## 13. SQL injection, XSS và CSRF khác nhau thế nào?

SQL injection tác động truy vấn: dùng prepared statements. XSS khiến nội dung nhập trở thành mã chạy trên trình duyệt: escape HTML khi xuất. CSRF lợi dụng phiên trình duyệt để gửi thao tác ghi: dùng token session. Mỗi cơ chế giải quyết vấn đề khác nhau.

## 14. Vì sao dùng session?

Giữ CSRF token và thông báo/nội dung form qua redirect. Session trong project không phải tài khoản đăng nhập. Cookie giúp trình duyệt gắn request với session phía server.

## 15. Xóa một giao dịch có làm ID phía sau đổi không?

Không. ID là định danh, có thể có khoảng trống sau xóa. Không đánh lại ID; thứ tự hiển thị độc lập với tính liên tục của ID.

## 16. Index dùng để làm gì?

Giúp truy vấn tìm dữ liệu theo cột được lập chỉ mục, đổi lại tốn dung lượng và chi phí cập nhật. Project có index date/type và category. Tìm LIKE '%từ khóa%' thường không tận dụng B-tree theo cách tra tiền tố.

## 17. JavaScript tắt thì còn chức năng gì?

PHP vẫn CRUD, validate, lọc, thống kê; biểu đồ HTML/CSS vẫn hiển thị. Hộp xác nhận xóa và kiểm tra khoảng ngày tức thời không hoạt động; server vẫn kiểm tra khoảng ngày.

## 18. XAMPP dùng MySQL hay MariaDB?

Các bản XAMPP phổ biến dùng MariaDB. PDO vẫn dùng driver mysql; SQL project tương thích MySQL/MariaDB theo phiên bản ghi trong README. Nếu giảng viên bắt buộc đúng MySQL, dùng MySQL 8.0.16+ và chỉnh cấu hình kết nối.

## 19. Chứng minh project chạy được như thế nào?

Hello Finance chỉ chứng minh PHP. Cần tiếp tục import SQL, thêm giao dịch, kiểm tra bản ghi trong phpMyAdmin, sửa/xóa và so sánh tổng. Chạy tests/unit.php và tests/database.php tại môi trường được phép; không tuyên bố đã kiểm thử hệ điều hành chưa chạy thực tế.

## 20. Bản này có nhiều người dùng được không?

Chưa. Không có users/user_id, đăng nhập hay phân quyền. Muốn mở rộng phải thiết kế chủ sở hữu giao dịch và kiểm tra quyền ở mọi truy vấn; không chỉ ẩn nút trên giao diện.

## 21. Phân trang được tính như thế nào?

COUNT(*) đếm tổng giao dịch sau lọc. Số trang là ceil(tổng / số dòng). Giới hạn trang từ 1 đến trang cuối; offset = (trang - 1) × số dòng. LIMIT/OFFSET được bind kiểu số nguyên; số dòng chỉ nhận 10/20/50. Sắp date DESC, id DESC để các dòng cùng ngày vẫn có thứ tự xác định.

## 22. Chuyển trang có làm thay đổi tổng thu/chi không?

Không. Truy vấn tổng tháng độc lập với truy vấn danh sách. Bộ đếm và danh sách dùng cùng điều kiện lọc; thống kê tháng chỉ dùng khoảng ngày của tháng.

## 23. Xóa dòng duy nhất ở trang cuối thì sao?

Redirect giữ số trang cũ; khi đọc lại, hệ thống đếm tổng mới và giới hạn về trang cuối hợp lệ. Danh sách không bị kẹt ở trang rỗng. Áp dụng bộ lọc hoặc đổi số dòng chủ động về trang 1.
