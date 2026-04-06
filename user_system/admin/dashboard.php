<?php
session_start();
// Chặn quyền truy cập nếu không phải admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
include "../config/database.php";

// Fetch basic stats (handle errors gracefully)
$total_users = 0; $total_rooms = 0; $total_bookings = 0;
$res_users = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role='user'");
if ($res_users) $total_users = mysqli_fetch_assoc($res_users)['count'];

$res_rooms = mysqli_query($conn, "SELECT COUNT(*) as count FROM rooms");
if ($res_rooms) $total_rooms = mysqli_fetch_assoc($res_rooms)['count'];

$res_bookings = mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings");
if ($res_bookings) $total_bookings = mysqli_fetch_assoc($res_bookings)['count'];

// Fetch 5 most recent bookings
$recent_bookings = mysqli_query($conn, "SELECT b.id, b.created_at, u.username, r.room_number, b.status 
                                      FROM bookings b 
                                      JOIN users u ON b.user_id = u.id 
                                      JOIN rooms r ON b.room_id = r.id 
                                      ORDER BY b.created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Moonstone</title>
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

        /* Stats Grid Luxury */
        .stats-grid { display:grid; grid-template-columns:repeat(3, 1fr); gap:30px; margin-bottom:50px; }
        .stat-card { background: var(--surface); padding: 35px; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); border: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; transition: 0.3s; }
        .stat-card:hover { border-color: var(--primary); transform: translateY(-5px); }
        .stat-info { display: flex; flex-direction: column; gap: 8px; }
        .stat-label { font-size: 12px; font-weight: 800; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1.5px; }
        .stat-value { font-size: 42px; font-weight: 700; color: var(--white); font-family: 'Playfair Display', serif; }
        .stat-icon { width: 60px; height: 60px; border-radius: 18px; background: rgba(205, 164, 82, 0.1); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 24px; border: 1px solid var(--border); }

        /* Section Luxury */
        .card-section { background: var(--surface); border-radius: var(--radius-lg); padding: 40px; box-shadow: var(--shadow-lg); border: 1px solid var(--border); }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px; }
        .section-header h3 { font-family: 'Playfair Display', serif; font-size: 24px; color: var(--white); font-weight: 700; }
        .link-gold { font-size: 13px; color: var(--primary); text-decoration: none; font-weight: 700; border-bottom: 1px solid var(--primary); padding-bottom: 2px; transition: 0.3s; }
        .link-gold:hover { color: var(--white); border-color: var(--white); }
        
        .activity-item { display: flex; align-items: center; justify-content: space-between; padding: 25px 0; border-bottom: 1px solid var(--border); transition: 0.3s; }
        .activity-item:last-child { border-bottom: none; }
        .activity-item:hover { transform: translateX(10px); }
        
        .user-block { display: flex; align-items: center; gap: 20px; }
        .user-initial { width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--surface) 0%, #1a1a1a 100%); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 16px; font-weight: 700; border: 1px solid var(--border); box-shadow: inset 0 2px 10px rgba(0,0,0,0.5); }
        .activity-details h4 { font-size: 16px; color: var(--white); margin-bottom: 6px; font-weight: 600; }
        .activity-details span { font-size: 12px; color: var(--text-muted); font-weight: 500; display: flex; align-items: center; gap: 6px; }
        .activity-details span i { color: var(--primary); font-size: 10px; }
        
        .status-badge { font-size: 10px; font-weight: 700; padding: 6px 16px; border-radius: 30px; letter-spacing: 0.5px; text-transform: uppercase; }
        .badge-pending { background: rgba(251, 191, 36, 0.1); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.2); }
        .badge-success { background: rgba(16, 185, 129, 0.1); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.2); }
        .badge-danger { background: rgba(239, 68, 68, 0.1); color: #ff6b6b; border: 1px solid rgba(239, 68, 68, 0.2); }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-logo">
            <i class="fas fa-star"></i>
            <span>Moonstone</span>
        </div>
        <a href="dashboard.php" class="active"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="rooms.php"><i class="fas fa-door-open"></i> Rooms</a>
        <a href="bookings.php"><i class="fas fa-calendar-alt"></i> Booking / Check-in</a>
        <a href="dining.php"><i class="fas fa-utensils"></i> Dining</a>
        <a href="users.php"><i class="fas fa-users"></i> Customers</a>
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
            <h1>Dashboard</h1>
            <div class="user-profile-pill">
                <div class="avatar-circle"><?php echo strtoupper(substr($_SESSION['username'], 0, 2)); ?></div>
                <div class="user-greeting">Hello, <span><?php echo htmlspecialchars($_SESSION['username']); ?></span></div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-label">Total Customers</span>
                    <span class="stat-value"><?php echo $total_users; ?></span>
                </div>
                <div class="stat-icon"><i class="fas fa-users"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-label">Rooms</span>
                    <span class="stat-value"><?php echo $total_rooms; ?></span>
                </div>
                <div class="stat-icon"><i class="fas fa-key"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-label">Bookings</span>
                    <span class="stat-value"><?php echo $total_bookings; ?></span>
                </div>
                <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
            </div>
        </div>

        <div class="card-section">
            <div class="section-header">
                <h3>Recent Activity</h3>
                <a href="bookings.php" class="link-gold">Booking History</a>
            </div>
            
            <div class="activity-list">
                <?php if($recent_bookings && mysqli_num_rows($recent_bookings) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($recent_bookings)): ?>
                        <?php 
                            $status_class = 'badge-pending'; $status_text = 'Pending';
                            if($row['status'] == 'completed') { $status_class = 'badge-success'; $status_text = 'Completed'; }
                            if($row['status'] == 'cancelled') { $status_class = 'badge-danger'; $status_text = 'Cancelled'; }
                        ?>
                        <div class="activity-item">
                            <div class="user-block">
                                <div class="user-initial"><?php echo strtoupper(substr($row['username'],0,1)); ?></div>
                                <div class="activity-details">
                                    <h4><?php echo htmlspecialchars($row['username']); ?> đặt <span style="color:var(--primary);">P.<?php echo htmlspecialchars($row['room_number']); ?></span></h4>
                                    <span><i class="fas fa-clock"></i> <?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></span>
                                </div>
                            </div>
                            <span class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="text-align:center; padding:40px; color:var(--text-muted);">
                        <i class="fas fa-history" style="font-size:30px; margin-bottom:15px; opacity:0.3;"></i>
                        <p>No recent bookings.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
