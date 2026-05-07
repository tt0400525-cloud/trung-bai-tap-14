<?php
require_once 'config/config.php';

$sql = "ALTER TABLE users DROP INDEX email";

if (mysqli_query($conn, $sql)) {
    echo "<h2>Thành công: Đã gỡ bỏ ràng buộc duy nhất cho Email.</h2>";
    echo "<p>Bây giờ bạn có thể đăng ký nhiều tài khoản với cùng một Gmail.</p>";
} else {
    echo "<h2>Lỗi:</h2>";
    echo "<p>" . mysqli_error($conn) . "</p>";
}
?>
