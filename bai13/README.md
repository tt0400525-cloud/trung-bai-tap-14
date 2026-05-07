# Hệ Thống Quản Lý Cửa Hàng (CRUD Users, Categories, Products)

Dự án môn học áp dụng Bài học 15 - CRUD để quản lý Danh mục sản phẩm và Sản phẩm.

## Tính năng chính

- **Quản lý Người dùng (Users CRUD):**
  - Đăng ký, Đăng nhập, Đăng xuất.
  - Phân quyền: Admin (toàn quyền) và User (chỉ xem).
  - Quản lý hồ sơ cá nhân (Avatar, thông tin).
- **Quản lý Danh mục (Categories CRUD):**
  - Thêm, Sửa, Xóa danh mục sản phẩm.
  - Hiển thị danh sách danh mục với mô tả và ngày tạo.
- **Quản lý Sản phẩm (Products CRUD):**
  - Thêm sản phẩm mới với hình ảnh.
  - Sửa thông tin sản phẩm và cập nhật hình ảnh.
  - Xóa sản phẩm.
  - Liên kết với danh mục sản phẩm.
- **Giao diện (UI/UX):**
  - Thiết kế hiện đại với phong cách "Sunset" (Glassmorphism).
  - Hiệu ứng animation mượt mà.
  - Responsive (tương thích mọi thiết bị).

## Hướng dẫn cài đặt

1.  **Cài đặt XAMPP:** Đảm bảo bạn đã cài đặt XAMPP và khởi động Apache & MySQL.
2.  **Copy dự án:** Copy thư mục dự án vào `C:\xampp\htdocs\`.
3.  **Tạo Cơ sở dữ liệu:**
    - Truy cập `localhost/phpmyadmin`.
    - Tạo database mới tên là `bai12_crud`.
    - Import file `sql/database.sql` trong thư mục dự án vào database vừa tạo.
4.  **Cấu hình:** Kiểm tra file `config/config.php` để đảm bảo thông tin kết nối CSDL chính xác.
5.  **Truy cập:** Mở trình duyệt và truy cập `localhost/[tên_thư_mục_dự_án]/index.php`.

## Tài khoản mẫu (Mặc định)

- **Admin:** `admin` / `123456`
- **User:** `user1` / `123456`

## Cấu trúc thư mục

- `config/`: Chứa file cấu hình kết nối CSDL.
- `css/`: Chứa các file style (CSS).
- `pages/`: Chứa các file chức năng (Login, Register, Dashboard, CRUD...).
- `sql/`: Chứa file database.sql.
- `uploads/`: Thư mục lưu trữ hình ảnh (avatars, products).
- `index.php`: Trang chuyển hướng mặc định.
