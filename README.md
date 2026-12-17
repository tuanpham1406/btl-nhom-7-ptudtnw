# Finance — Quản lý thu chi cá nhân

**Bài tập lớn môn Phát triển ứng dụng trên nền web**

**Danh sách thành viên Nhóm 7**

| STT | Họ và tên |
| --- | --- |
| 1 | Phạm Anh Tuấn |
| 2 | Trần Thị Lương |
| 3 | Nguyễn Thị Thu Hương |
| 4 | Khổng Minh Sang |
| 5 | Đào Thị Thu Trang |

Bài 19 giúp một người ghi lại từng khoản thu, chi và xem số dư theo tháng trên máy cá nhân. Ứng dụng chạy trên localhost, không có đăng nhập. Chỉ dùng trên máy được phép và không mở truy cập từ Internet.

| Bạn muốn làm gì? | Bắt đầu ở đâu? |
| --- | --- |
| Mở lại trên PC đã có lối tắt | [Chạy nhanh](#chay-nhanh) |
| Cài từ mã nguồn trên Windows hoặc macOS | [Cài lần đầu](#cai-dat) |
| Chạy bản trong htdocs bằng PowerShell | [Lệnh chạy và dừng XAMPP](#lenh-xampp) |
| Thử thêm, sửa, lọc và xóa | [Thực hành](#thuc-hanh) |
| Trang không mở được hoặc không lưu được | [Xử lý lỗi](#xu-ly-loi) |
| Chạy test, kiểm tra trước khi nộp | [Kiểm thử](#kiem-thu) |
| Giải thích mã nguồn và CSDL | [Báo cáo kỹ thuật](docs/BAO_CAO.md) · [Câu hỏi bảo vệ](docs/CAU_HOI_BAO_VE.md) |

<a id="chay-nhanh"></a>
## 1. Mở lại trên PC đã cấu hình

**Chạy bằng một lệnh trên PC của nhóm.** Nhấn **Windows + R**, nhập `powershell`, nhấn **Enter**. Dán lệnh dưới đây rồi nhấn **Enter**. Bạn có thể chạy từ bất kỳ thư mục nào.

```powershell
& 'D:\Apps\xampp\Finance.cmd'
```

Lệnh tự kiểm tra Apache và MariaDB, khởi động thành phần còn thiếu rồi mở ứng dụng. Nếu thấy thông báo `Check XAMPP ports 80 and 3306`, xem [xử lý lỗi](#xu-ly-loi). Nếu PowerShell báo không tìm thấy `Finance.cmd`, kiểm tra xem bạn có đang dùng máy khác hay không.

**Chạy bằng chuột** cũng cho kết quả tương tự.

1. Nhấp đúp **Finance Nhom 7** trên Desktop hoặc chạy `D:\Apps\xampp\Finance.cmd`.
2. Chờ trình duyệt mở [Finance](http://127.0.0.1/finance/). Nếu Apache và MariaDB đã chạy, có thể mở liên kết này trực tiếp.
3. Khi thấy nút **+ Thêm giao dịch** và không có lỗi kết nối, chuyển đến [bài thực hành](#thuc-hanh). Danh sách trống là bình thường khi chưa nhập dữ liệu.

Lối tắt khởi động Apache và MariaDB trên `127.0.0.1` nếu cần. Đóng tab chỉ đóng giao diện. Không bấm **Start** thêm lần nữa trong XAMPP Control Panel khi hai tiến trình này đang chạy.

**Riêng trên PC này**, `D:\Apps\xampp\apache\conf\finance-local.conf` ánh xạ `/finance/` đến thư mục Git hiện tại. Sửa mã nguồn trong thư mục đó rồi tải lại trang. Nếu di chuyển thư mục, cần cập nhật cả `Alias` và `<Directory>` trong cấu hình riêng rồi khởi động lại Apache với cấu hình đó.

Lối tắt, `Finance.cmd` và cấu hình Apache riêng nằm ngoài kho Git. Người nhận mã nguồn làm theo mục 2. Không cần nhập lại SQL sau mỗi lần mở ứng dụng.

<a id="cai-dat"></a>
## 2. Cài lần đầu trên máy khác

### Bước 1. Chuẩn bị môi trường

- **Apache** nhận yêu cầu từ trình duyệt và chạy PHP. Dự án cần PHP 7.4 trở lên với `pdo_mysql`.
- **MySQL 8.0.16+ hoặc MariaDB 10.4+** lưu giao dịch. XAMPP thường ghi **MySQL** trên bảng điều khiển dù bên trong dùng MariaDB.
- **phpMyAdmin** giúp nhập tệp SQL và kiểm tra các dòng đã lưu. Không cần Composer, npm hay CDN.

Tải [XAMPP](https://www.apachefriends.org/download.html) cho hệ điều hành của bạn hoặc dùng WampServer có sẵn trên Windows. Nếu đã có môi trường phù hợp, dùng luôn bản đó.

**Cài XAMPP trên Windows từ đầu**

1. Trên trang tải ở trên, tìm **XAMPP for Windows**, chọn bản 64-bit phù hợp. Máy nhóm dùng XAMPP với PHP 8.4.28.
2. Mở bộ cài. Trong **Select Components**, giữ Apache, MySQL, PHP và phpMyAdmin. Không cần cài thêm PHP riêng.
3. Tại **Installation Folder**, chọn `D:\Apps\xampp`. Nếu chọn `C:\xampp`, thay đường dẫn tương ứng trong các lệnh bên dưới.
4. Chọn **Next** để cài, sau đó **Finish**. Mở **XAMPP Control Panel**. Chưa cần đăng ký Apache hay MySQL làm dịch vụ Windows.
5. Mở PowerShell và kiểm tra PHP. Dấu `&` yêu cầu PowerShell chạy tệp ở đường dẫn trong dấu nháy. Không cần thay đổi PATH.

```powershell
& 'D:\Apps\xampp\php\php.exe' -v
& 'D:\Apps\xampp\php\php.exe' -m | Select-String 'pdo_mysql'
```

Lệnh đầu in phiên bản PHP, lệnh sau cần hiện `pdo_mysql`. Nếu không tìm thấy tệp, kiểm tra lại thư mục cài đặt trước khi tiếp tục.

### Bước 2. Đặt mã nguồn và bật máy chủ

Giải nén bản ZIP của dự án nếu cần. Chọn **một** dòng phù hợp với máy. Các đường dẫn bên dưới là ví dụ, hãy thay phần thư mục cài đặt cho đúng máy.

| Môi trường | Thư mục chứa `index.php` | Cách khởi động |
| --- | --- | --- |
| Windows, XAMPP | `D:\Apps\xampp\htdocs\finance\` hoặc `C:\xampp\htdocs\finance\` | XAMPP Control Panel → **Start** cạnh Apache và MySQL |
| Windows, WampServer | `C:\wamp64\www\finance\` | Mở WampServer, bật Apache và hệ CSDL đã chọn |
| macOS, XAMPP native | `/Applications/XAMPP/xamppfiles/htdocs/finance/` | **Manage Servers** → bật Apache Web Server và MySQL Database |

Đặt `index.php`, `hello.php`, `transaction.php` và các thư mục `assets`, `config`, `database`, `includes`, `views` trực tiếp trong `finance`. Giữ cả `tests` để chạy kiểm thử. Tránh lồng thêm một thư mục sau khi giải nén. Nếu chép từ bản Git, để thư mục ẩn `.git` ngoài thư mục web.

**Ví dụ trên Windows.** Nếu tải từ GitHub, chọn **Code → Download ZIP**, giải nén và mở thư mục con chứa `index.php`. Đổi tên thư mục đó thành `finance` rồi chép vào `D:\Apps\xampp\htdocs`. Tiếp theo, mở PowerShell và chạy lần lượt các dòng sau trong cùng cửa sổ.

```powershell
Set-Location 'D:\Apps\xampp\htdocs\finance'
Test-Path .\index.php
Test-Path .\hello.php
Test-Path .\database\financedb.sql
```

Cả ba kết quả phải là `True`. Nếu dùng Control Panel, bấm **Start** ở Apache và MySQL, đợi cả hai dòng chuyển xanh và có nút **Stop**. Nếu muốn khởi động bằng lệnh, dùng [cách chạy từ PowerShell](#lenh-xampp) bên dưới rồi quay lại bước 3. Chỉ chọn một cách khởi động.

### Bước 3. Kiểm tra Apache và PHP

Mở [Hello Finance](http://localhost/finance/hello.php) bằng trình duyệt. Nếu thấy **Hello Finance**, Apache đã chạy được PHP. Trang này chưa đọc CSDL. Nếu chưa mở được, xem [xử lý lỗi](#xu-ly-loi) trước khi nhập SQL.

Có thể mở trang và kiểm tra phản hồi HTTP ngay trong PowerShell.

```powershell
Start-Process 'http://localhost/finance/hello.php'
(Invoke-WebRequest -UseBasicParsing 'http://localhost/finance/hello.php').StatusCode
```

Kết quả mong đợi là `200` và dòng **Hello Finance** trong trình duyệt.

### Bước 4. Tạo cơ sở dữ liệu

**Bản nộp và trình diễn** dùng duy nhất [database/submission/financedb.sql](database/submission/financedb.sql). Tệp tạo CSDL, bảng và 18 giao dịch minh họa trong tháng hiện tại và hai tháng trước theo giờ Việt Nam. Chỉ thêm mẫu nếu bảng trống. Nếu đã có giao dịch, tệp giữ nguyên dữ liệu và bỏ qua phần mẫu. Trên máy mới, chọn tệp này ở bước nhập bên dưới hoặc đổi đường dẫn sau `source` thành `database/submission/financedb.sql`. Tiếp tục bước 5 và bỏ qua bước 6. Tháng hiện tại có thu 16.500.000, chi 4.500.000 và số dư 12.000.000 đồng khi chỉ có dữ liệu mẫu của bản nộp.

**Bản trống để tự nhập** dùng các bước sau.

1. Mở [phpMyAdmin](http://localhost/phpmyadmin/) và đăng nhập nếu được yêu cầu.
2. Từ trang máy chủ, chọn **Import / Nhập** → **Choose File / Chọn tệp** → chọn [database/financedb.sql](database/financedb.sql) trên máy.
3. Bấm **Import / Thực hiện** ở cuối trang. Trong cột trái, mở `financedb` và kiểm tra có bảng `transactions`. Tệp này tạo cấu trúc, chưa thêm giao dịch.

**Nếu muốn dùng lệnh thay cho phpMyAdmin**, chạy đoạn dưới trong PowerShell sau khi MySQL đã bật. Bỏ qua phần này nếu đã nhập SQL bằng giao diện.

```powershell
Set-Location 'D:\Apps\xampp\htdocs\finance'
$mysql = 'D:\Apps\xampp\mysql\bin\mysql.exe'
& $mysql -h 127.0.0.1 -P 3306 -u root -p --default-character-set=utf8mb4 -e 'source database/financedb.sql'
& $mysql -h 127.0.0.1 -P 3306 -u root -p -e 'SHOW TABLES FROM financedb;'
```

Thay `root` và `3306` nếu tài khoản hoặc cổng khác. Mỗi lệnh sẽ hỏi mật khẩu tại `Enter password:`. Nhập mật khẩu MySQL rồi nhấn **Enter**. Nếu tài khoản thực sự chưa đặt mật khẩu, chỉ nhấn **Enter**. Kết quả lệnh cuối phải có `transactions`.

### Bước 5. Kết nối PHP với CSDL

Trong thư mục `config`, sao chép [database.example.php](config/database.example.php) thành `database.php`. Giữ nguyên tệp mẫu. Mở bản sao bằng trình soạn thảo và chỉnh các giá trị theo máy.

PowerShell có thể tạo bản sao và mở bằng Notepad. Đoạn lệnh giữ nguyên tệp riêng nếu đã có.

```powershell
Set-Location 'D:\Apps\xampp\htdocs\finance'
if (-not (Test-Path .\config\database.php)) {
    Copy-Item .\config\database.example.php .\config\database.php
}
notepad.exe .\config\database.php
```

Đối chiếu các giá trị dưới đây, lưu bằng **Ctrl + S** rồi đóng Notepad.

| Khóa | Giá trị cần điền |
| --- | --- |
| `host` | `127.0.0.1` nếu CSDL chạy trên cùng máy |
| `port` | Cổng MySQL/MariaDB, thường là `3306` |
| `name` | `financedb` |
| `user`, `password` | Tài khoản và mật khẩu có quyền đọc, thêm, sửa, xóa trong `financedb` |

PHP ưu tiên `config/database.php` và dùng tệp mẫu nếu thiếu bản riêng. Mật khẩu rỗng trong mẫu chỉ phù hợp khi tài khoản thực sự được cấu hình như vậy. Không đưa tệp riêng lên Git hoặc vào bản ZIP nộp bài.

Mở [trang chính](http://localhost/finance/). Nếu có thông báo **Chưa kết nối được CSDL**, kiểm tra lại bước 4 và 5.

### Bước 6. Tùy chọn dữ liệu minh họa

Muốn tự nhập từ đầu, bỏ qua bước này. Muốn có sẵn dữ liệu để trình bày, nhập [database/seed.sql](database/seed.sql) bằng phpMyAdmin như bước 4 **một lần**. Mỗi lần nhập thêm 5 dòng, kể cả khi đã có dữ liệu mẫu.

Với bảng ban đầu trống, chọn tháng hiện tại và bấm **Xem**. Kết quả dự kiến là thu **16.500.000**, chi **3.900.000**, số dư **12.600.000**.

<a id="lenh-xampp"></a>
### Bước 7. Chạy và dừng trên Windows sau khi cài

Áp dụng cho bản đặt ở `htdocs\finance`. Nếu PC đã dùng `Finance.cmd`, dùng [mục 1](#chay-nhanh) để nạp đúng cấu hình Apache riêng. Sau lần cài đầu, không cần chép lại mã nguồn, nhập SQL hoặc tạo lại cấu hình.

**Cách A — XAMPP Control Panel**

```powershell
Start-Process 'D:\Apps\xampp\xampp-control.exe'
```

Bấm **Start** cạnh Apache và MySQL nếu chúng chưa chạy. Khi dùng xong, bấm **Stop** cạnh Apache rồi MySQL trước khi thoát Control Panel.

**Cách B — Chạy trực tiếp từ PowerShell**

Khi cả hai thành phần đang tắt, chạy hai dòng sau. Mỗi dòng mở một cửa sổ riêng. Giữ hai cửa sổ đó trong lúc sử dụng ứng dụng.

```powershell
Start-Process 'D:\Apps\xampp\apache_start.bat'
Start-Process 'D:\Apps\xampp\mysql_start.bat'
```

Nếu đang làm bước 2, quay lại bước 3 để hoàn tất cài đặt. Khi đã cấu hình xong, dùng cửa sổ PowerShell ban đầu để mở Finance bằng lệnh sau cho cả cách A và B.

```powershell
Start-Process 'http://localhost/finance/'
```

Apache tự chạy `index.php` khi nhận yêu cầu. Không cần chạy `php index.php` hay `npm run dev`. Thử thêm một giao dịch, tải lại trang và kiểm tra trong [phpMyAdmin](http://localhost/phpmyadmin/) → **financedb → transactions → Browse**.

Nếu khởi động bằng cách B, kết thúc công việc rồi nhấn **Ctrl + C** trong cửa sổ Apache. Dừng MariaDB bằng lệnh dưới đây với tài khoản có quyền tắt máy chủ. Chỉ dừng khi không có ứng dụng khác đang dùng chung CSDL.

```powershell
& 'D:\Apps\xampp\mysql\bin\mysqladmin.exe' -h 127.0.0.1 -P 3306 -u root -p shutdown
```

<a id="thuc-hanh"></a>
## 3. Thực hành từ giao dịch đầu tiên

Chọn một tháng chưa có dữ liệu, bấm **Xem** và đặt ngày giao dịch trong tháng đó. Nếu đã có dữ liệu mẫu, chọn tháng khác để dễ đối chiếu. Bấm **Đặt lại** nếu đang lọc danh sách.

| Thao tác | Kết quả cần thấy |
| --- | --- |
| Chọn **+ Thêm giao dịch**, nhập ngày, **Thu**, **Lương**, `1000000`, mô tả `Lương thử`, bấm **Lưu giao dịch** | Tổng thu và số dư đều là 1.000.000 |
| Thêm **Chi**, **Ăn uống**, `250000`, mô tả `Ăn trưa` | Tổng chi 250.000, số dư 750.000 |
| Chọn **Chi**, **Ăn uống**, khoảng ngày chứa ngày vừa nhập và từ khóa `trưa`, bấm **Lọc giao dịch** | Chỉ thấy khoản ăn trưa trong khoảng thử. Tổng thu tháng vẫn là 1.000.000 |
| Bấm **Sửa** ở khoản chi, nhập `300000`, bấm **Lưu thay đổi** rồi tải lại trang | Số dư còn 700.000, giao dịch không bị nhân đôi |
| Bấm **Xóa**, hủy lần đầu rồi xác nhận lần thứ hai | Lần đầu dữ liệu giữ nguyên. Sau khi xác nhận, số dư trở về 1.000.000 |
| Bấm **Đặt lại**, tìm và xóa khoản `Lương thử` nếu muốn dọn dữ liệu thử | Tháng thử trở về 0 nếu ban đầu trống |

**Hộp thoại giao dịch.** Bấm **+ Thêm giao dịch** hoặc **Sửa** để mở biểu mẫu. Khi bấm ra ngoài, hộp thoại vẫn mở và giữ dữ liệu. Dùng **Hủy**, dấu × hoặc Esc để đóng. Nếu PHP báo lỗi nhập liệu, biểu mẫu tự mở lại kèm thông báo. Trước khi xóa, kiểm tra danh mục, ngày và số tiền rồi chọn **Xóa giao dịch**. Khi tắt JavaScript, biểu mẫu nằm trực tiếp trên trang và nút xóa gửi yêu cầu ngay.

**Cách đọc kết quả.** Số dư bằng tổng thu trừ tổng chi trong tháng được chọn. Bộ lọc chỉ tác động đến danh sách. Chọn tháng khác vẫn giữ bộ lọc. Muốn xem riêng giao dịch của tháng, nhập cả ngày đầu và ngày cuối tháng vào bộ lọc.

**Chọn danh mục.** Chọn **Thu** để thấy Lương, Thưởng, Đầu tư hoặc **Chi** để thấy Ăn uống, Di chuyển, Mua sắm, Nhà ở, Sức khỏe, Giáo dục, Giải trí. **Khác** dùng cho cả hai. Khi đổi loại, hãy chọn lại nếu danh mục cũ bị xóa khỏi ô chọn. Trong bộ lọc, chọn **Tất cả loại** để xem đủ 11 danh mục. Khi sửa giao dịch cũ, lựa chọn đã lưu vẫn hiện dù khác nhóm.

**Chọn ngày và tháng.** Nhập trực tiếp hoặc bấm biểu tượng lịch, chọn tháng, năm rồi chọn ngày. Với tháng thống kê, chọn tháng rồi bấm **Xem**. Trong bộ lọc, dùng **Bỏ chọn** để xóa một mốc ngày. Nhấn Esc để đóng lịch. Khi JavaScript tắt, dùng ô nhập mặc định của trình duyệt.

**Cách nhập tiền.** Nhập số dương, tối đa 13 chữ số phần nguyên và 2 chữ số lẻ, ví dụ `12500.50`. Không nhập dấu phân cách hàng nghìn hay ký hiệu tiền tệ. Mô tả có thể bỏ trống, tối đa 500 ký tự. Hãy bật JavaScript để có hộp thoại xác nhận xóa.

<a id="xu-ly-loi"></a>
## 4. Xử lý lỗi theo dấu hiệu

| Dấu hiệu | Kiểm tra theo thứ tự |
| --- | --- |
| Trình duyệt báo không kết nối được | Kiểm tra Apache. Nếu cổng 80 hoặc 443 đã có tiến trình khác dùng, xem log Apache. Nếu dùng cổng 8080, thêm `:8080` sau `localhost` cho cả ứng dụng và phpMyAdmin. |
| Lỗi 404 ở `hello.php` | Kiểm tra đường dẫn `finance/hello.php`. Trên PC có lối tắt, dùng `Finance.cmd` vì cấu hình Apache mặc định có thể thiếu ánh xạ `/finance/`. |
| Thấy mã PHP | Dùng địa chỉ HTTP thay cho mở tệp trực tiếp. Nếu qua HTTP vẫn hiện mã, dừng truy cập và kiểm tra cấu hình PHP của Apache. |
| Import báo thiếu quyền | Dùng tài khoản được phép tạo CSDL hoặc nhờ quản trị viên tạo `financedb` rồi nhập phần tạo bảng. |
| Hello Finance chạy nhưng nút lưu bị khóa | Kiểm tra MySQL đang chạy, bảng `transactions` tồn tại và 5 khóa trong `config/database.php` đúng. Cổng 3306 dành cho CSDL. |
| Log có `could not find driver` | Bật `pdo_mysql` trong `php.ini` mà Apache đang dùng rồi khởi động lại Apache. |
| Vừa lưu nhưng không thấy dòng mới | Bấm **Đặt lại**, kiểm tra ngày đã nhập và tháng thống kê. Mở `financedb → transactions → Browse` trong phpMyAdmin để đối chiếu dữ liệu đã lưu. |

## Phân trang lịch sử giao dịch

Danh sách được chia trang ở phía MySQL, mặc định **10 giao dịch/trang**. Chọn **20** hoặc **50** rồi bấm **Áp dụng** để đổi số dòng. Thanh dưới bảng hiển thị khoảng dòng và tổng kết quả, ví dụ “Hiển thị 11–20 trên 35 giao dịch”, cùng nút trước/sau và số trang. Trang hiện tại được tô tím, các khoảng trang xa được rút gọn bằng dấu “…”.

- Chuyển trang giữ tháng thống kê, từ khóa và tất cả bộ lọc; tổng thu/chi tháng không đổi theo trang.
- Áp dụng bộ lọc hoặc đổi số dòng sẽ về trang 1. Đổi tháng thống kê giữ trang vì bộ lọc danh sách độc lập với tháng.
- Sửa/xóa giữ trang; nếu trang không còn tồn tại sau khi xóa, hệ thống chuyển về trang cuối hợp lệ.
- Trang ngoài phạm vi được đưa về trang hợp lệ; giá trị số dòng chỉ nhận 10/20/50.
- Không có kết quả thì hiện trạng thái rỗng; chỉ có một trang thì không hiện dãy nút chuyển trang.
- Phân trang là liên kết/form HTML, sử dụng được bằng bàn phím và khi tắt JavaScript.

<a id="kiem-thu"></a>
## 5. Kiểm thử và chuẩn bị nộp

### Chạy kiểm thử tự động

Mở terminal **tại thư mục có `index.php`**. Kiểm thử đơn vị không cần CSDL. Chỉ chạy `tests/database.php` trên CSDL phát triển đã tạo bảng và cấu hình kết nối. Bài kiểm thử tạo giao dịch tạm rồi hoàn tác bằng `ROLLBACK`.

**Windows PowerShell** — thay đường dẫn nếu XAMPP được cài ở nơi khác.

```powershell
$php = 'D:\Apps\xampp\php\php.exe'
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { & $php -l $_.FullName }
& $php tests/unit.php
& $php tests/database.php
```

**macOS với XAMPP native**

```sh
PHP=/Applications/XAMPP/xamppfiles/bin/php
find . -name '*.php' -exec "$PHP" -l {} \;
"$PHP" tests/unit.php
"$PHP" tests/database.php
```

### Kết quả đã xác minh trên PC Windows của nhóm

| Phạm vi | Kết quả |
| --- | --- |
| Cú pháp PHP và JavaScript | Các tệp PHP qua `php -l`. `node --check assets/js/app.js` đã đạt. Node.js chỉ cần khi chạy lệnh kiểm tra này. |
| PHP 8.4.28 | 40 kiểm tra đơn vị đạt ở lần kiểm tra trước khi bổ sung phân trang |
| MariaDB | Đạt kiểm thử thêm, đọc, sửa, xóa, lọc kết hợp, tổng tiền lẻ và ranh giới tháng. Dữ liệu thử đã hoàn tác. |
| HTTP qua Apache | Hello Finance và trang chính phản hồi, CSS và JavaScript trả HTTP 200 |
| Chưa xác minh đầy đủ | Thao tác trực tiếp trên trình duyệt, màn hình điện thoại, môi trường WampServer và macOS |

### Kiểm tra bổ sung cho phân trang

Đã bổ sung kiểm tra đơn vị cho số trang/số dòng không hợp lệ, khoảng dòng, trang rỗng, cửa sổ số trang và URL giữ bộ lọc. Bài database bổ sung 21 giao dịch tạm để kiểm tra ba trang, thứ tự ID cùng ngày, không lặp dòng, tổng tháng không đổi, đổi số dòng và xóa trang cuối. Các bài kiểm tra mới chưa chạy trên máy hiện tại vì chưa có PHP; kết quả Windows trong bảng trên là lần kiểm tra trước khi thêm phân trang.

### Checklist trước khi trình bày

- [ ] Chạy [bài thực hành](#thuc-hanh) và đối chiếu từng thay đổi trong phpMyAdmin.
- [ ] Kiểm tra tiền bằng 0, tiền âm và ngày không tồn tại bị từ chối. Mô tả `<b>thử</b>` phải hiển thị nguyên văn.
- [ ] Thử một khoản tiền lẻ vào ngày cuối tháng. Kiểm tra số tiền không bị làm tròn và không cộng sang tháng sau.
- [ ] Thử chọn ngày 29/02/2028, bỏ chọn ngày lọc và đổi tháng thống kê. Thử bàn phím, Esc và nhập ngày khi tắt JavaScript.
- [ ] Mở form thêm, bấm Lưu khi còn thiếu dữ liệu, đóng rồi mở lại. Các ô phải hết viền đỏ và vẫn báo lỗi khi bấm Lưu lần nữa.
- [ ] Thử bấm bên ngoài từng hộp thoại, đóng bằng Esc, hủy sửa rồi mở form thêm mới. Kiểm tra số tiền dạng 1e3 bị từ chối.
- [ ] Thử hơn 20 giao dịch: chuyển trang, lọc khi đang ở trang cuối, đổi 10/20/50 dòng và xóa dòng cuối trang cuối; xác nhận thống kê tháng không đổi theo trang.
- [ ] Thu hẹp cửa sổ, kiểm tra biểu mẫu và khả năng cuộn ngang bảng giao dịch.
- [ ] Nộp mã nguồn, SQL, README và [báo cáo](docs/BAO_CAO.md). Loại `config/database.php` khỏi bản nộp, giữ tệp mẫu.
- [ ] Dùng [câu hỏi bảo vệ](docs/CAU_HOI_BAO_VE.md) để tập giải thích luồng từ biểu mẫu đến CSDL.
