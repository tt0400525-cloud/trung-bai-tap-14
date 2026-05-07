<?php
require_once 'config/config.php';

// Đọc file SQL
$sql_file = 'sql/database.sql';
if (!file_exists($sql_file)) {
    die("Không tìm thấy tệp $sql_file");
}

$sql_content = file_get_contents($sql_file);

// Tách các câu lệnh SQL bằng dấu chấm phẩy (;)
// Lưu ý: Cách này đơn giản, có thể gặp vấn đề với các câu lệnh phức tạp như trigger, nhưng với schema hiện tại thì ổn.
$queries = explode(';', $sql_content);

$success_count = 0;
$error_count = 0;

echo "<h2>Bắt đầu cài đặt cơ sở dữ liệu...</h2>";

foreach ($queries as $query) {
    $query = trim($query);
    if (!empty($query)) {
        if (mysqli_query($conn, $query)) {
            $success_count++;
        } else {
            echo "<p style='color: red;'>Lỗi thực thi câu lệnh: " . mysqli_error($conn) . "</p>";
            echo "<pre>$query</pre>";
            $error_count++;
        }
    }
}

echo "<h3>Kết quả:</h3>";
echo "<ul>
        <li>Thành công: $success_count</li>
        <li>Thất bại: $error_count</li>
      </ul>";

if ($error_count == 0) {
    echo "<p style='color: green; font-weight: bold;'>Cài đặt cơ sở dữ liệu thành công! Bạn có thể quay lại <a href='index.php'>Trang chủ</a>.</p>";
} else {
    echo "<p style='color: orange;'>Cài đặt hoàn tất với một số lỗi. Vui lòng kiểm tra lại.</p>";
}
?>
