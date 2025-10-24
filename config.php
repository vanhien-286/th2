<?php
// config.php - Tệp cấu hình kết nối Cơ sở dữ liệu

// Cài đặt thông tin kết nối CSDL
$db_host = 'localhost';     // Thường là 'localhost'
$db_name = 'feedbackdb';    // Tên CSDL bạn đã tạo
$db_user = 'root';          // User mặc định của XAMPP/MAMP
$db_pass = '';              // Mật khẩu mặc định của XAMPP/MAMP
$charset = 'utf8mb4';       // Sử dụng utf8mb4 để hỗ trợ tiếng Việt

// Data Source Name (DSN)
$dsn = "mysql:host=$db_host;dbname=$db_name;charset=$charset";

// Các tùy chọn cho PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Bật chế độ báo lỗi
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Đặt chế độ fetch mặc định
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Tắt chế độ mô phỏng prepared statements
];

try {
    // Tạo đối tượng PDO để kết nối
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (\PDOException $e) {
    // Nếu kết nối thất bại, hiển thị lỗi và dừng chương trình
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
