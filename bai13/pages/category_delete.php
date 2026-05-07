<?php
require_once '../config/config.php';

// Kiểm tra đăng nhập và vai trò
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: dashboard.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Lấy danh sách ảnh sản phẩm thuộc danh mục này để xóa file trước khi record bị xóa (CASCADE)
    $sql_images = "SELECT image FROM products WHERE category_id = $id";
    $result_images = mysqli_query($conn, $sql_images);
    while ($row = mysqli_fetch_assoc($result_images)) {
        if (!empty($row['image'])) {
            $image_path = '../uploads/products/' . $row['image'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
    }

    // Xóa danh mục
    $sql = "DELETE FROM categories WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = "Đã xóa danh mục và các sản phẩm liên quan thành công!";
    } else {
        $_SESSION['error'] = "Lỗi khi xóa danh mục: " . mysqli_error($conn);
    }
}

header("Location: categories.php");
exit();
?>
