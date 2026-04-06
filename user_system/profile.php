<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include "config/database.php";

$user_id = $_SESSION['user_id'];
$msg = ""; $msg_type = "";

if (isset($_GET['booking']) && $_GET['booking'] == 'success') {
    $msg = "Cảm ơn bạn! Yêu cầu đặt phòng đã được Moonstone tiếp nhận. Vui lòng thanh toán tại Quầy lễ tân hoặc chờ nhân viên liên hệ xác nhận.";
    $msg_type = "success";
}

// Handle Cancel Booking
if (isset($_GET['cancel_id'])) {
    $cancel_id = (int)$_GET['cancel_id'];
    // Verify this booking belongs to user
    $check_q = mysqli_query($conn, "SELECT id, room_id, status FROM bookings WHERE id = $cancel_id AND user_id = $user_id AND status = 'active'");
    if ($check_q && mysqli_num_rows($check_q) > 0) {
        $b = mysqli_fetch_assoc($check_q);
        $room_id = $b['room_id'];
        
        mysqli_query($conn, "UPDATE bookings SET status='cancelled' WHERE id=$cancel_id");
        mysqli_query($conn, "UPDATE rooms SET status='available' WHERE id=$room_id");
        $msg = "Đã hủy phiếu đặt phòng thành công.";
        $msg_type = "success";
    }
}

// Fetch User Info
$user_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id"));

// Fetch Bookings history
$history = mysqli_query($conn, "SELECT b.*, r.room_number, r.type, r.image_url FROM bookings b JOIN rooms r ON b.room_id = r.id WHERE b.user_id = $user_id ORDER BY b.created_at DESC");

$page_title = "Hồ sơ của tôi";
$active_page = "profile";
$extra_styles = "
    .profile-container { max-width: 1200px; margin: 60px auto; padding: 0 20px; display: grid; grid-template-columns: 350px 1fr; gap: 40px; }
    .sidebar-wrapper { position: sticky; top: 120px; height: fit-content; }
    .profile-card { background: var(--surface); border-radius: 20px; padding: 40px 30px; text-align: center; border: 1px solid var(--border); }
    .avatar { width: 100px; height: 100px; border-radius: 50%; background: var(--gold-gradient); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 36px; font-weight: 700; margin: 0 auto 20px auto; font-family: 'Playfair Display', serif; }
    .username { font-size: 24px; font-weight: 700; color: var(--white); margin-bottom: 5px; }
    .email { color: var(--text-muted); font-size: 14px; margin-bottom: 30px; display: block; }
    .btn-logout { display: inline-flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 14px; background: rgba(239, 68, 68, 0.1); color: #ef4444; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 14px; transition: 0.3s; }
    .btn-logout:hover { background: #ef4444; color: #fff; }
    .history-section { display: flex; flex-direction: column; gap: 20px; }
    .history-card { background: var(--surface); border-radius: 16px; overflow: hidden; border: 1px solid var(--border); display: flex; align-items: center; }
    .h-img { width: 220px; height: 160px; object-fit: cover; }
    .h-content { padding: 25px 30px; flex: 1; display: flex; flex-direction: column; justify-content: center; }
    .h-header { display: flex; justify-content: space-between; margin-bottom: 10px; }
    .h-room { font-family: 'Playfair Display', serif; font-size: 20px; color: var(--white); font-weight: 700; }
    .h-price { font-size: 18px; font-weight: 700; color: var(--primary); }
    .h-dates { color: var(--text-muted); font-size: 13px; margin-bottom: 20px; display: flex; gap: 15px; }
    .h-dates i { color: var(--primary); }
    .h-actions { display: flex; justify-content: space-between; align-items: center; padding-top: 15px; border-top: 1px dashed var(--border); }
    .badge { padding: 6px 14px; border-radius: 30px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }
    .badge-active { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
    .badge-completed { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .badge-cancelled { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .btn-cancel { color: #ef4444; font-size: 13px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 5px; transition: 0.3s; }
    .btn-cancel:hover { color: #b91c1c; text-decoration: underline; }
    .empty-history { text-align: center; padding: 80px 40px; background: var(--surface); border-radius: 16px; border: 1px solid var(--border); }
    .empty-history i { font-size: 60px; color: var(--border); margin-bottom: 20px; }
    .btn-book-now { display: inline-block; padding: 14px 30px; background: var(--primary); color: #000; border-radius: 30px; text-decoration: none; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; }
    .btn-book-now:hover { background: var(--white); transform: translateY(-2px); }
    .alert-success { background: #dcfce7; color: #166534; padding: 15px 20px; border-radius: 12px; margin-bottom: 30px; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 10px; }
";
include "includes/header.php";
?>

    <div class="profile-container">
        <!-- Sidebar -->
        <div class="sidebar-wrapper">
            <div class="profile-card">
                <div class="avatar"><?php echo strtoupper(substr($user_info['username'], 0, 1)); ?></div>
                <div class="username"><?php echo htmlspecialchars($user_info['username']); ?></div>
                <span class="email"><?php echo htmlspecialchars($user_info['email']); ?></span>
                
                <hr style="border:none; border-bottom:1px solid #f1f5f9; margin: 25px 0;">
                
                <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Đăng xuất tài khoản</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="content-wrapper">
            <h1>Lịch sử Đặt phòng</h1>
            
            <?php if($msg): ?>
                <div class="alert-success"><i class="fas fa-check-circle"></i> <?php echo $msg; ?></div>
            <?php endif; ?>

            <?php if(mysqli_num_rows($history) > 0): ?>
            <div class="history-section">
                <?php while($row = mysqli_fetch_assoc($history)): ?>
                <div class="history-card">
                    <img src="<?php echo htmlspecialchars($row['image_url']); ?>" class="h-img" alt="Room" onerror="this.src='https://via.placeholder.com/400x300?text=Room'">
                    
                    <div class="h-content">
                        <div class="h-header">
                            <div class="h-room">Phòng <?php echo htmlspecialchars($row['room_number']); ?></div>
                            <div class="h-price">$<?php echo number_format($row['total_price']); ?></div>
                        </div>
                        
                        <div class="h-dates">
                            <span><i class="far fa-calendar-check"></i> Nhận: <?php echo date('d/m/Y', strtotime($row['checkin'])); ?></span>
                            <span><i class="far fa-calendar-times"></i> Trả: <?php echo date('d/m/Y', strtotime($row['checkout'])); ?></span>
                        </div>
                        
                        <div class="h-actions">
                            <?php 
                                $statusClass = 'active'; $statusText = 'Đang tiến hành';
                                if($row['status'] == 'completed') { $statusClass = 'completed'; $statusText = 'Hoàn thành'; }
                                if($row['status'] == 'cancelled') { $statusClass = 'cancelled'; $statusText = 'Đã hủy'; }
                            ?>
                            <span class="badge badge-<?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                            
                            <?php if($row['status'] == 'active'): ?>
                                <a href="profile.php?cancel_id=<?php echo $row['id']; ?>" class="btn-cancel" onclick="return confirm('Bạn có chắc chắn muốn hủy đặt phòng này? Toàn bộ chi phí cọc (nếu có) có thể không được hoàn lại.');"><i class="fas fa-ban"></i> Yêu cầu hủy</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
                <div class="empty-history">
                    <i class="fas fa-suitcase-rolling"></i>
                    <h2>Bạn chưa có chuyến đi nào!</h2>
                    <p>Hãy khám phá các hạng phòng đẳng cấp của chúng tôi cho kỳ nghỉ sắp tới.</p>
                    <a href="search.php" class="btn-book-now">Tìm phòng ngay</a>
                </div>
            <?php endif; ?>
        </div>
<?php include "includes/footer.php"; ?>
