<?php
// 1. Khai báo thông tin kết nối
$servername = "localhost";
$username = "root";      
$password = "";          
$dbname = "user_system"; 

// 2. Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// 3. Kiểm tra kết nối
if ($conn->connect_error) {
    // Nếu lỗi, dừng hệ thống và thông báo
    die("<div style='padding:20px; background:#fee2e2; color:#b91c1c; border-radius:10px; font-family:sans-serif;'>
            <strong>Lỗi kết nối Database:</strong> " . $conn->connect_error . "
         </div>");
}

// 4. Thiết lập font chữ tiếng Việt (UTF-8)
// Rất quan trọng để không bị lỗi font khi hiển thị tên khách hàng/tên phòng
$conn->set_charset("utf8mb4");

// Biến $conn này sẽ được dùng ở tất cả các file khác như login_process.php, home.php...

// Hàm hỗ trợ để lấy ảnh phòng (trả về trực tiếp link từ DB)
function get_room_image($room_number, $db_image) {
    return $db_image;
}
?>