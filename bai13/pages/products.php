<?php
require_once '../config/config.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Lấy danh sách sản phẩm cùng tên danh mục
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        ORDER BY p.id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Sản phẩm - Hệ Thống</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="dashboard-bg">

<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php"><i class="fas fa-users-cog"></i> Quản Lý Hệ Thống</a>
        <div class="d-flex align-items-center text-white">
            <span class="me-3">Xin chào, <strong><?php echo htmlspecialchars($_SESSION['fullname']); ?></strong></span>
            <a href="profile.php" class="btn btn-outline-light btn-sm me-2"><i class="fas fa-user"></i> Hồ sơ</a>
            <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
        </div>
    </div>
</nav>

<div class="container dashboard-container mt-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-card p-3 mb-0">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="nav-links">
                        <a href="dashboard.php" class="btn btn-outline-primary me-2"><i class="fas fa-users"></i> Người dùng</a>
                        <a href="categories.php" class="btn btn-outline-primary me-2"><i class="fas fa-list"></i> Danh mục</a>
                        <a href="products.php" class="btn btn-primary"><i class="fas fa-box"></i> Sản phẩm</a>
                    </div>
                    <?php if($_SESSION['role'] == 1): ?>
                    <a href="product_add.php" class="btn btn-success"><i class="fas fa-plus"></i> Thêm Sản Phẩm</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <h2 class="gradient-text">Danh sách Sản phẩm</h2>
        </div>
    </div>

    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php 
                echo $_SESSION['message']; 
                unset($_SESSION['message']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="dashboard-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Hình ảnh</th>
                            <th>Tên sản phẩm</th>
                            <th>Danh mục</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <?php if($_SESSION['role'] == 1): ?>
                            <th class="text-center" style="width: 150px;">Thao tác</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php 
                                $stt = 1;
                                while($row = mysqli_fetch_assoc($result)): 
                            ?>
                                <tr>
                                    <td><?php echo $stt++; ?></td>
                                    <td>
                                        <?php if(!empty($row['image']) && file_exists("../uploads/products/" . $row['image'])): ?>
                                            <img src="../uploads/products/<?php echo htmlspecialchars($row['image']); ?>" alt="Product" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color);">
                                        <?php else: ?>
                                            <div style="width: 60px; height: 60px; border-radius: 8px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: var(--text-muted);">
                                                <i class="fas fa-image fa-lg"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['category_name']); ?></span></td>
                                    <td class="text-primary fw-bold"><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</td>
                                    <td><?php echo $row['quantity']; ?></td>
                                    
                                    <?php if($_SESSION['role'] == 1): ?>
                                    <td class="text-center action-btns">
                                        <a href="product_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary" title="Sửa"><i class="fas fa-edit"></i></a>
                                        <a href="product_delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');" title="Xóa"><i class="fas fa-trash"></i></a>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">Không có dữ liệu sản phẩm</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
