<?php
require_once '../config/config.php';

// Kiểm tra đăng nhập và vai trò
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: dashboard.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Lấy thông tin ảnh để xóa file
    $sql_get = "SELECT image FROM products WHERE id = $id";
    $result_get = mysqli_query($conn, $sql_get);
    $product = mysqli_fetch_assoc($result_get);

    if ($product) {
        // Xóa file ảnh
        if (!empty($product['image'])) {
            $image_path = '../uploads/products/' . $product['image'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }

        // Xóa record trong DB
        $sql = "DELETE FROM products WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Đã xóa sản phẩm thành công!";
        } else {
            $_SESSION['error'] = "Lỗi khi xóa sản phẩm: " . mysqli_error($conn);
        }
    }
}

header("Location: products.php");
exit();
?>
