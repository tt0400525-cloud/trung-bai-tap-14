<?php
require_once '../config/config.php';

// Kiểm tra đăng nhập và vai trò
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: dashboard.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';

// Lấy thông tin sản phẩm hiện tại
$sql_get = "SELECT * FROM products WHERE id = $id";
$result_get = mysqli_query($conn, $sql_get);
$product = mysqli_fetch_assoc($result_get);

if (!$product) {
    header("Location: products.php");
    exit();
}

// Lấy danh sách danh mục cho dropdown
$sql_categories = "SELECT id, name FROM categories ORDER BY name ASC";
$result_categories = mysqli_query($conn, $sql_categories);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category_id = intval($_POST['category_id']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $image = $product['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = time() . '_' . uniqid() . '.' . $ext;
            $upload_dir = '../uploads/products/';
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_filename)) {
                // Xóa ảnh cũ nếu có
                if (!empty($product['image']) && file_exists($upload_dir . $product['image'])) {
                    unlink($upload_dir . $product['image']);
                }
                $image = $new_filename;
            } else {
                $error = "Lỗi khi tải ảnh lên!";
            }
        } else {
            $error = "Định dạng file không hợp lệ!";
        }
    }

    if (empty($name) || $category_id == 0 || $price < 0) {
        $error = "Vui lòng điền đầy đủ thông tin hợp lệ!";
    }

    if (empty($error)) {
        $sql_update = "UPDATE products SET 
                        category_id = $category_id, 
                        name = '$name', 
                        price = $price, 
                        quantity = $quantity, 
                        image = '$image', 
                        description = '$description' 
                      WHERE id = $id";
        if (mysqli_query($conn, $sql_update)) {
            $_SESSION['message'] = "Cập nhật sản phẩm thành công!";
            header("Location: products.php");
            exit();
        } else {
            $error = "Lỗi: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Sản Phẩm - Hệ Thống</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="auth-wrapper" style="padding: 50px 20px;">
    <div class="auth-card" style="max-width: 600px;">
        <h2 class="gradient-text"><i class="fas fa-edit"></i> Sửa Sản Phẩm</h2>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="name" class="form-label">Tên sản phẩm</label>
                    <input type="text" class="form-control" id="name" name="name" required value="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label">Danh mục</label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        <?php while($cat = mysqli_fetch_assoc($result_categories)): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $product['category_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label">Giá bán (VNĐ)</label>
                    <input type="number" class="form-control" id="price" name="price" required min="0" value="<?php echo $product['price']; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="quantity" class="form-label">Số lượng</label>
                    <input type="number" class="form-control" id="quantity" name="quantity" required min="0" value="<?php echo $product['quantity']; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label">Hình ảnh (Để trống nếu giữ nguyên)</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                </div>
                <?php if(!empty($product['image'])): ?>
                    <div class="col-md-12 mb-3 text-center">
                        <p class="form-label">Ảnh hiện tại:</p>
                        <img src="../uploads/products/<?php echo $product['image']; ?>" alt="Current Product" style="max-width: 150px; border-radius: 12px; border: 2px solid var(--primary);">
                    </div>
                <?php endif; ?>
                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label">Mô tả sản phẩm</label>
                    <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>
            </div>
            
            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                <a href="products.php" class="btn btn-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
