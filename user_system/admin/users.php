<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit(); }
include "../config/database.php";

$msg = ""; $msg_type = "";

// Handle Delete user
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM users WHERE id = $id AND role='user'");
    $msg = "Đã xóa khách hàng thành công!"; $msg_type = "success";
}

// Fetch all users
$users = mysqli_query($conn, "SELECT * FROM users WHERE role='user' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Customer Management | Moonstone Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #cda452;
            --navy: #000000;
            --surface: #111111;
            --white: #ffffff;
            --text-muted: #888888;
            --border: rgba(205, 164, 82, 0.2);
            --shadow-lg: 0 20px 50px rgba(0, 0, 0, 0.5);
            --radius-lg: 24px;
            --radius-md: 12px;
        }

        * { margin:0; padding:0; box-sizing:border-box; font-family:'Inter', sans-serif; }
        body { display:flex; background:var(--navy); color:var(--white); height: 100vh; overflow:hidden;}
        
        /* Sidebar True Black Luxury */
        .sidebar { width:280px; background:var(--navy); height:100vh; padding:40px 24px; display: flex; flex-direction: column; z-index: 100; border-right: 1px solid var(--border); flex-shrink: 0; }
        .sidebar-logo { display:flex; align-items:center; gap:12px; margin-bottom:50px; padding-left:10px; }
        .sidebar-logo i { color:var(--primary); font-size:20px; }
        .sidebar-logo span { color:var(--white); font-size:18px; font-weight:700; font-family:'Playfair Display', serif; text-transform: uppercase; letter-spacing: 3px;}
        
        .sidebar a { display:flex; align-items: center; padding:16px 20px; color:var(--text-muted); text-decoration:none; margin-bottom:10px; border-radius:var(--radius-md); font-weight:600; font-size: 14px; transition:all 0.3s ease; }
        .sidebar a:hover { color:var(--primary); background: rgba(205, 164, 82, 0.1); }
        .sidebar a.active { background: var(--primary); color: var(--navy); box-shadow: 0 8px 30px rgba(205,164,82,0.4); }
        .sidebar a i { width:28px; font-size: 18px; }
        
        .logout-btn { margin-top:auto; color: #ff6b6b !important; background: rgba(255, 107, 107, 0.05) !important; border-radius: var(--radius-md); }
        .logout-btn:hover { background: rgba(255, 107, 107, 0.1) !important; color: #ff5252 !important; }

        /* Main area */
        .main-content { flex:1; padding:50px 60px; overflow-y:auto; background: var(--navy); }
        .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:50px; }
        .header h1 { font-family:'Playfair Display', serif; color:var(--white); font-size: 36px; font-weight: 700; letter-spacing: -0.5px; }
        
        /* Profile Pill Header True Black */
        .user-profile-pill { display:flex; align-items:center; gap:15px; background: var(--surface); padding: 8px 24px 8px 10px; border-radius: 50px; box-shadow: var(--shadow-lg); border: 1px solid var(--border); }
        .avatar-circle { width:44px; height:44px; border-radius:50%; background: var(--primary); color: var(--navy); display:flex; align-items:center; justify-content:center; font-weight:700; font-size: 14px; }
        .user-greeting { font-size: 14px; font-weight: 600; color: var(--white); }
        .user-greeting span { color: var(--text-muted); font-weight: 500; }

        .card { background: var(--surface); padding: 40px; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); border: 1px solid var(--border); }
        
        /* Table Luxury Dark */
        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        th { text-align: left; padding: 20px; border-bottom: 2px solid var(--border); color: var(--text-muted); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; }
        td { padding: 20px; border-bottom: 1px solid var(--border); font-size: 14px; color: var(--white); vertical-align: middle; }
        tr:hover td { background: rgba(255,255,255,0.02); }
        tr:last-child td { border-bottom: none; }

        .user-avatar { width: 44px; height: 44px; border-radius: 50%; background: linear-gradient(135deg, var(--surface) 0%, #1a1a1a 100%); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700; border: 1px solid var(--border); box-shadow: inset 0 2px 10px rgba(0,0,0,0.5); }
        
        /* Success Message */
        .msg-success { background: rgba(52, 211, 153, 0.1); color: #34d399; padding: 15px 25px; border-radius: var(--radius-md); margin-bottom: 30px; border: 1px solid rgba(52, 211, 153, 0.2); font-weight: 600; display: flex; align-items: center; gap: 10px;}

        .btn-delete { width: 36px; height: 36px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.3s; background: rgba(239,68,68,0.1); color: #ff6b6b; border: 1px solid rgba(239,68,68,0.2); }
        .btn-delete:hover { background: #ff5252; color: var(--navy); transform: scale(1.1); }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-logo">
            <i class="fas fa-star"></i>
            <span>Moonstone</span>
        </div>
        <a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="rooms.php"><i class="fas fa-door-open"></i> Rooms</a>
        <a href="bookings.php"><i class="fas fa-calendar-alt"></i> Booking / Check-in</a>
        <a href="dining.php"><i class="fas fa-utensils"></i> Dining</a>
        <a href="users.php" class="active"><i class="fas fa-users"></i> Customers</a>
        <a href="reports.php"><i class="fas fa-file-invoice-dollar"></i> Reports</a>
        <div class="sidebar-user-info" style="padding: 20px; border-top: 1px solid rgba(255,255,255,0.05); margin-top: auto; display: flex; align-items: center; gap: 12px;">
            <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--primary); color: #000; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">
                <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
            </div>
            <div style="overflow: hidden;">
                <div style="color: #fff; font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                </div>
                <div style="color: var(--primary); font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                    <?php echo $_SESSION['role']; ?>
                </div>
            </div>
        </div>
        <a href="../logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Customer Management</h1>
            <div class="user-profile-pill">
                <div class="avatar-circle"><?php echo strtoupper(substr($_SESSION['username'], 0, 2)); ?></div>
                <div class="user-greeting">Hello, <span><?php echo htmlspecialchars($_SESSION['username']); ?></span></div>
            </div>
        </div>

        <?php if($msg): ?>
            <div class="msg-success">
                <i class="fas fa-check-circle"></i> <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">Avatar</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($users)): ?>
                    <tr>
                        <td>
                            <div class="user-avatar"><?php echo strtoupper(substr($row['username'],0,1)); ?></div>
                        </td>
                        <td>
                            <div style="font-weight:700; color:var(--white); font-size:15px;"><?php echo htmlspecialchars($row['username']); ?></div>
                            <div style="font-size:12px; color:var(--text-muted);">Loyal Customer</div>
                        </td>
                        <td>
                            <div style="color:var(--text-muted);"><?php echo htmlspecialchars($row['email']); ?></div>
                        </td>
                        <td>
                            <div style="font-weight:600; color:var(--white);"><?php echo htmlspecialchars($row['phone'] ?? '---'); ?></div>
                        </td>
                        <td style="text-align:right;">
                            <a href="users.php?delete_id=<?php echo $row['id']; ?>" class="btn-delete" title="Xóa khách hàng" onclick="return confirm('Cảnh báo: Tác vụ này sẽ xóa khách hàng vĩnh viễn. Chắc chắn xóa?');"><i class="fas fa-trash-can"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($users) == 0): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding:60px; color:var(--text-muted);">No customers have registered for the system yet.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
