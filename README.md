# Website Quản Lý Thư Viện - Đại học Trà Vinh (TVU)

## Giới thiệu
Đồ án tốt nghiệp "Xây dựng website quản lý thư viện" cho **Trường Đại học Trà Vinh (TVU)**. Hệ thống hỗ trợ quản lý sách, độc giả, mượn/trả sách, thống kê cơ bản.

## Tác giả
- Họ tên: Hà Huỳnh Trấn
- MSSV: 170123094]
- Lớp:  DX23TT9
- Giảng viên hướng dẫn: Nguyễn Hoàng Duy Thiện

## Công nghệ sử dụng
- PHP thuần
- MySQL (PDO)
- Bootstrap 5
- HTML/CSS/JavaScript

## Yêu cầu hệ thống
- XAMPP (Apache, MySQL, PHP >=7.4)
- Trình duyệt Chrome/Firefox/Edge

## Hướng dẫn cài đặt và chạy

1. **Cài XAMPP**: Tải từ https://www.apachefriends.org/, khởi động Apache và MySQL.

2. **Tạo database**:  
   - Truy cập `http://localhost/phpmyadmin`  
   - Tạo database tên `lib_management` (utf8_general_ci)  
   - Import file `setup/lib_management.sql` (có trong thư mục `setup`)

3. **Copy source code**:  
   Đặt toàn bộ thư mục này vào `C:\xampp\htdocs\lib`

4. **Truy cập website**:  
   Mở trình duyệt, vào `http://localhost/lib`

5. **Đăng nhập**:  
   - Tài khoản: `admin`  
   - Mật khẩu: `123456`

## Chức năng chính
- Đăng nhập / Đăng xuất
- Quản lý sách (thêm, xóa, tìm kiếm)
- Quản lý độc giả (thêm, xóa)
- Mượn sách (tự động tạo phiếu, giảm số lượng)
- Trả sách (tăng số lượng, cập nhật trạng thái)
- Thống kê tổng số sách, độc giả, sách đang mượn
## Link GitHub
https://github.com/Hahuynhtran/cn-dx23tt9-hahuynhtran-thuvien-tvu
## Liên hệ
- Email: tranhh300898@sv-onuni.edu.vn
- Điện thoại: 0779010224