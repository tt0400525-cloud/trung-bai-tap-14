<?php
require_once '../config/config.php';

$error = '';
$success = '';
$step = 1; // 1: Verify Email, 2: Reset Password
$user_id = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['verify_email'])) {
        $email = trim($_POST['email']);
        $username = trim($_POST['username']);

        if (empty($email) || empty($username)) {
            $error = "Vui lòng nhập đầy đủ thông tin.";
        } else {
            $sql = "SELECT id FROM users WHERE email = ? AND username = ?";
            if ($stmt = mysqli_prepare($conn, $sql)) {
                mysqli_stmt_bind_param($stmt, "ss", $email, $username);
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);
                    if (mysqli_stmt_num_rows($stmt) == 1) {
                        mysqli_stmt_bind_result($stmt, $id);
                        mysqli_stmt_fetch($stmt);
                        $_SESSION['reset_user_id'] = $id;
                        $step = 2;
                    } else {
                        $error = "Thông tin không chính xác hoặc không tồn tại.";
                    }
                }
                mysqli_stmt_close($stmt);
            }
        }
    } elseif (isset($_POST['reset_password'])) {
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        $user_id = $_SESSION['reset_user_id'] ?? 0;

        if (empty($new_password) || empty($confirm_password)) {
            $error = "Vui lòng nhập mật khẩu mới.";
            $step = 2;
        } elseif ($new_password !== $confirm_password) {
            $error = "Mật khẩu xác nhận không khớp.";
            $step = 2;
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET password = ? WHERE id = ?";
            if ($stmt = mysqli_prepare($conn, $sql)) {
                mysqli_stmt_bind_param($stmt, "si", $hashed_password, $user_id);
                if (mysqli_stmt_execute($stmt)) {
                    $success = "Mật khẩu đã được đặt lại thành công!";
                    unset($_SESSION['reset_user_id']);
                    $step = 3; // Success state
                } else {
                    $error = "Đã xảy ra lỗi. Thử lại sau.";
                    $step = 2;
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - Hệ Thống</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">
        <h2 class="gradient-text"><i class="fas fa-key"></i> Quên mật khẩu</h2>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
            <div class="d-grid mt-3">
                <a href="login.php" class="btn btn-primary">Quay lại Đăng nhập</a>
            </div>
        <?php endif; ?>

        <?php if($step == 1): ?>
            <p class="text-muted text-center mb-4">Nhập thông tin tài khoản để đặt lại mật khẩu.</p>
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control" required placeholder="Nhập tên đăng nhập">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required placeholder="Nhập email đăng ký">
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" name="verify_email" class="btn btn-primary">Xác minh tài khoản</button>
                    <a href="login.php" class="btn btn-secondary">Hủy bỏ</a>
                </div>
            </form>
        <?php elseif($step == 2): ?>
            <p class="text-muted text-center mb-4">Nhập mật khẩu mới cho tài khoản của bạn.</p>
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Mật khẩu mới</label>
                    <input type="password" name="new_password" class="form-control" required placeholder="Tối thiểu 6 ký tự">
                </div>
                <div class="mb-3">
                    <label class="form-label">Xác nhận mật khẩu mới</label>
                    <input type="password" name="confirm_password" class="form-control" required placeholder="Nhập lại mật khẩu mới">
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" name="reset_password" class="btn btn-primary">Đặt lại mật khẩu</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
