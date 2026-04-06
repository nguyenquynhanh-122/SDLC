<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include "config/database.php";

$room_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$checkin = isset($_GET['checkin']) && !empty($_GET['checkin']) ? $_GET['checkin'] : date('Y-m-d');
$checkout = isset($_GET['checkout']) && !empty($_GET['checkout']) ? $_GET['checkout'] : date('Y-m-d', strtotime('+1 day'));

if (!$room_id) {
    echo "Phòng không hợp lệ."; exit();
}

$room_query = mysqli_query($conn, "SELECT * FROM rooms WHERE id = $room_id");
if (!$room_query || mysqli_num_rows($room_query) == 0) {
    echo "Phòng không tồn tại."; exit();
}
$room = mysqli_fetch_assoc($room_query);

// Calculate total price
$dStart = new DateTime($checkin);
$dEnd  = new DateTime($checkout);
$dDiff = $dStart->diff($dEnd);
$days = $dDiff->days > 0 ? $dDiff->days : 1;
$total_price = $days * $room['price'];

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $sql = "INSERT INTO bookings (user_id, room_id, checkin, checkout, total_price, status) 
            VALUES ($user_id, $room_id, '$checkin', '$checkout', $total_price, 'active')";
    if (mysqli_query($conn, $sql)) {
        // Redirect to profile with success
        header("Location: profile.php?booking=success");
        exit();
    } else {
        $msg = "Đã xảy ra lỗi hệ thống khi đặt phòng. Vui lòng thử lại.";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác nhận Đặt phòng | Moonstone Hotel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #cda452;
            --navy: #000000;
            --surface: #111111;
            --white: #ffffff;
            --text-muted: #888888;
            --border: rgba(205, 164, 82, 0.2);
            --shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--navy); color: var(--white); }
        h1, h2, h3, h4 { font-family: 'Playfair Display', serif; }

        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 25px 60px; background: rgba(0,0,0,0.9); border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 1000; backdrop-filter: blur(10px); }
        .logo { display:flex; align-items:center; gap:10px; font-size:20px; font-weight:700; text-decoration:none; color:#fff; letter-spacing:2px; text-transform:uppercase; font-family:'Playfair Display', serif; }
        .logo i { color:var(--primary); font-size:18px; }
        .nav-links { display: flex; gap: 35px; }
        .nav-links a { color: #fff; text-decoration: none; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; opacity: 0.7; }
        .nav-links a:hover { opacity: 1; color: var(--primary); }

        .booking-container { max-width: 1200px; margin: 60px auto; padding: 0 40px; display: grid; grid-template-columns: 1fr 450px; gap: 50px; }
        
        .checkout-box { background: var(--surface); border-radius: 20px; padding: 50px; border: 1px solid var(--border); box-shadow: var(--shadow); }
        .checkout-box h1 { font-size: 38px; margin-bottom: 35px; color: var(--white); }
        .checkout-box h3 { font-size: 18px; margin-bottom: 25px; color: var(--primary); border-bottom: 1px solid var(--border); padding-bottom: 15px; text-transform: uppercase; letter-spacing: 1px; }
        
        .form-group { margin-bottom: 30px; }
        .form-group label { display: block; font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 10px; letter-spacing: 1px; }
        .form-control { width: 100%; padding: 15px 20px; background: rgba(255,255,255,0.05); border: 1px solid var(--border); border-radius: 8px; font-size: 14px; color: #fff; outline: none; }
        
        .payment-methods { display: flex; flex-direction: column; gap: 15px; }
        .method { border: 1px solid var(--border); padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; cursor: pointer; transition: 0.3s; background: rgba(255,255,255,0.02); }
        .method.active { border-color: var(--primary); background: rgba(205, 164, 82, 0.1); }
        .method i { font-size: 20px; color: var(--primary); }
        .method span { font-weight: 600; font-size: 14px; }
        
        .btn-submit { width: 100%; padding: 20px; background: var(--primary); color: var(--navy); border: none; border-radius: 8px; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; cursor: pointer; transition: 0.3s; margin-top: 40px; }
        .btn-submit:hover { background: #dfb965; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(205,164,82,0.3); }

        .summary-box { background: var(--surface); border-radius: 20px; overflow: hidden; border: 1px solid var(--border); box-shadow: var(--shadow); position: sticky; top: 120px; }
        .summary-img { width: 100%; height: 250px; object-fit: cover; border-bottom: 1px solid var(--border); }
        .summary-content { padding: 40px; }
        .s-room-type { color: var(--primary); font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 8px; }
        .s-room-title { font-size: 28px; margin-bottom: 30px; }
        
        .s-dates { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 20px; border-top: 1px solid rgba(255,255,255,0.05); border-bottom: 1px solid rgba(255,255,255,0.05); padding: 25px 0; margin-bottom: 30px; }
        .s-date-box { display: flex; flex-direction: column; gap: 5px; }
        .s-date-label { font-size: 10px; color: var(--text-muted); text-transform: uppercase; font-weight: 700; }
        .s-date-value { font-size: 16px; font-weight: 600; color: var(--white); }
        
        .s-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 14px; color: var(--text-muted); }
        .s-total { display: flex; justify-content: space-between; align-items: center; font-size: 24px; font-weight: 700; margin-top: 25px; padding-top: 25px; border-top: 1px dashed var(--border); color: var(--primary); font-family: 'Playfair Display', serif; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="logo">
            <i class="fas fa-star"></i>
            Moonstone
        </a>
        <div class="nav-links">
            <a href="index.php">Trang chủ</a>
            <a href="search.php">Phòng & Suite</a>
            <a href="introduction.php">Introduction</a>
            <a href="contact.php">Contact</a>
        </div>
        <a href="profile.php" class="user-nav logged-in">
            <?php echo htmlspecialchars($_SESSION['username']); ?> <i class="far fa-user-circle"></i>
        </a>
    </nav>

    <div class="booking-container">
        <!-- Form -->
        <div class="checkout-box">
            <h1>Thanh toán & Đặt phòng</h1>
            <?php if($msg): ?>
                <div style="background:#fee2e2; color:#991b1b; padding:15px; border-radius:8px; margin-bottom:20px; font-size:14px; font-weight:500;">
                    <?php echo $msg; ?>
                </div>
            <?php endif; ?>
            <form action="book.php?id=<?php echo $room_id; ?>&checkin=<?php echo $checkin; ?>&checkout=<?php echo $checkout; ?>" method="POST">
                
                <h3>Thông tin liên hệ</h3>
                <div class="form-group">
                    <label>Họ và tên người đặt</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly>
                    <small style="color: #94a3b8; font-size:12px; margin-top:5px; display:block;">(Sử dụng thông tin tài khoản đang đăng nhập)</small>
                </div>
                <!-- Other fields could be added here -->

                <h3 style="margin-top:40px;">Phương thức thanh toán</h3>
                <div class="payment-methods">
                    <div class="method">
                        <i class="fab fa-cc-visa" style="color:#1a1f71;"></i>
                        <span>Thanh toán VNPay / Thẻ tín dụng</span>
                        <span style="margin-left:auto; font-size:12px; color:#cbd5e1;">(Bảo trì)</span>
                    </div>
                    <div class="method active">
                        <i class="fas fa-money-bill-wave"></i>
                        <span>Thanh toán tại quầy Lễ tân (Pay at Hotel)</span>
                        <i class="fas fa-check-circle" style="margin-left:auto; font-size:16px;"></i>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Xác nhận Đặt phòng ngay</button>
                <div style="text-align:center; margin-top:15px; font-size:12px; color:#94a3b8;">
                    Bằng việc nhấp vào nút này, bạn đồng ý với các Điều khoản hoàn hủy của Moonstone.
                </div>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="summary-box">
            <img src="<?php echo htmlspecialchars($room['image_url']); ?>" alt="Room" class="summary-img" onerror="this.src='https://via.placeholder.com/400x300?text=Room+Image'">
            <div class="summary-content">
                <div class="s-room-type"><?php echo htmlspecialchars($room['type']); ?></div>
                <div class="s-room-title"><?php echo htmlspecialchars($room['title']); ?></div>
                
                <div class="s-dates">
                    <div class="s-date-box">
                        <span class="s-date-label">Nhận phòng</span>
                        <span class="s-date-value"><?php echo date('d M Y', strtotime($checkin)); ?></span>
                    </div>
                    <i class="fas fa-arrow-right" style="color:rgba(255,255,255,0.3); margin-top:15px;"></i>
                    <div class="s-date-box" style="text-align:right;">
                        <span class="s-date-label">Trả phòng</span>
                        <span class="s-date-value"><?php echo date('d M Y', strtotime($checkout)); ?></span>
                    </div>
                </div>

                <div class="s-row">
                    <span>Giá mỗi đêm</span>
                    <span>$<?php echo number_format($room['price']); ?></span>
                </div>
                <div class="s-row">
                    <span>Số đêm</span>
                    <span>x <?php echo $days; ?></span>
                </div>
                <div class="s-row">
                    <span>Phí dịch vụ & VAT</span>
                    <span style="color:#10b981;">Miễn phí</span>
                </div>

                <div class="s-total">
                    <span>Tổng hóa đơn</span>
                    <span>$<?php echo number_format($total_price); ?></span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
