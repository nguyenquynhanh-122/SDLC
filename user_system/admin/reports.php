<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit(); }
include "../config/database.php";

// Calculate total revenue from completed bookings
$revenue_query = mysqli_query($conn, "SELECT SUM(total_price) as sum FROM bookings WHERE status = 'completed'");
$total_revenue = 0;
if ($revenue_query && mysqli_num_rows($revenue_query) > 0) {
    $row = mysqli_fetch_assoc($revenue_query);
    $total_revenue = $row['sum'] ? $row['sum'] : 0;
}

// Calculate Occupancy Rate
$rooms_query = mysqli_query($conn, "SELECT COUNT(*) as total, SUM(CASE WHEN status='occupied' THEN 1 ELSE 0 END) as occupied FROM rooms");
$total_rooms = 0;
$occupied_rooms = 0;
$occupancy_rate = 0;
if ($rooms_query && mysqli_num_rows($rooms_query) > 0) {
    $r = mysqli_fetch_assoc($rooms_query);
    $total_rooms = $r['total'];
    $occupied_rooms = $r['occupied'] ? $r['occupied'] : 0;
    if ($total_rooms > 0) {
        $occupancy_rate = round(($occupied_rooms / $total_rooms) * 100, 1);
    }
}

// Recent Earnings List
$earnings = mysqli_query($conn, "SELECT b.*, u.username, r.room_number FROM bookings b JOIN users u ON b.user_id = u.id JOIN rooms r ON b.room_id = r.id WHERE b.status = 'completed' ORDER BY b.created_at DESC LIMIT 15");
// Since updated_at might not exist in the schema, let's use created_at or id
// Calculate total completed bookings count
$completed_bookings_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE status = 'completed'");
$completed_count = 0;
if ($completed_bookings_query && mysqli_num_rows($completed_bookings_query) > 0) {
    $row = mysqli_fetch_assoc($completed_bookings_query);
    $completed_count = $row['count'] ? $row['count'] : 0;
}

// Revenue details by room
$revenue_data_query = mysqli_query($conn, "
    SELECT 
        r.room_number, 
        r.type, 
        COUNT(b.id) as booking_count, 
        SUM(b.total_price) as room_revenue
    FROM rooms r
    LEFT JOIN bookings b ON r.id = b.room_id AND b.status = 'completed'
    GROUP BY r.id
    ORDER BY r.room_number ASC
");
$revenue_data = $revenue_data_query; // Assign directly for iteration

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Revenue Report | Moonstone Admin</title>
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
        .stats-grid { display:grid; grid-template-columns:repeat(2, 1fr); gap:30px; margin-bottom:50px; }
        .stat-card { background: var(--surface); padding: 40px; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); border: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; transition: 0.3s; }
        .stat-card:hover { border-color: var(--primary); transform: translateY(-5px); }
        .stat-info { display: flex; flex-direction: column; gap: 8px; }
        .stat-label { font-size: 12px; font-weight: 800; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1.5px; }
        .stat-value { font-size: 48px; font-weight: 700; color: var(--white); font-family: 'Playfair Display', serif; }
        .stat-icon { width: 70px; height: 70px; border-radius: 20px; background: rgba(205, 164, 82, 0.1); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 30px; border: 1px solid var(--border); }

        /* Card Section Luxury */
        .card-section { background: var(--surface); border-radius: var(--radius-lg); padding: 40px; box-shadow: var(--shadow-lg); border: 1px solid var(--border); }
        .card-section h3 { font-family:'Playfair Display', serif; font-size: 24px; color: var(--white); margin-bottom:35px; display: flex; align-items: center; gap: 15px; }
        .card-section h3 i { color: var(--primary); }
        
        /* Table Luxury Dark */
        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        th { text-align: left; padding: 20px; border-bottom: 2px solid var(--border); color: var(--text-muted); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; }
        td { padding: 20px; border-bottom: 1px solid var(--border); font-size: 14px; color: var(--white); vertical-align: middle; }
        tr:hover td { background: rgba(255,255,255,0.02); }
        tr:last-child td { border-bottom: none; }
        
        .transaction-id { background: rgba(205,164,82,0.1); color: var(--primary); padding: 6px 12px; border-radius: 8px; font-family: monospace; font-size: 13px; font-weight: 600; border: 1px solid var(--border); }
        .revenue-plus { color: #34d399; font-weight: 800; font-family: 'Playfair Display', serif; font-size: 18px; }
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
        <a href="users.php"><i class="fas fa-users"></i> Customers</a>
        <a href="reports.php" class="active"><i class="fas fa-file-invoice-dollar"></i> Reports</a>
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
            <h1>Reports & Revenue</h1>
            <div class="user-profile-pill">
                <div class="avatar-circle"><?php echo strtoupper(substr($_SESSION['username'], 0, 2)); ?></div>
                <div class="user-greeting">Hello, <span><?php echo htmlspecialchars($_SESSION['username']); ?></span></div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-label">Total Revenue</span>
                    <span class="stat-value">$<?php echo number_format($total_revenue); ?></span>
                </div>
                <div class="stat-icon"><i class="fas fa-vault"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-label">Occupancy Rate</span>
                    <span class="stat-value"><?php echo $occupancy_rate; ?>%</span>
                </div>
                <div class="stat-icon"><i class="fas fa-chart-pie"></i></div>
            </div>
        </div>

        <div class="card-section">
            <h3><i class="fas fa-history"></i> Recent Completed Transactions</h3>
            <table>
                <thead>
                    <tr>
                        <th style="width: 120px;">Transaction ID</th>
                        <th>Customer</th>
                        <th>Room</th>
                        <th>Check-out Date</th>
                        <th style="text-align:right;">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($earnings && mysqli_num_rows($earnings) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($earnings)): ?>
                        <tr>
                            <td><span class="transaction-id">#<?php echo str_pad($row['id'], 5, '0', STR_PAD_LEFT); ?></span></td>
                            <td>
                                <div style="font-weight:700; color:var(--white);"><?php echo htmlspecialchars($row['username']); ?></div>
                                <div style="font-size:11px; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px;">Transaction completed</div>
                            </td>
                            <td>
                                <div style="font-weight:600; color:var(--primary);">Room <?php echo htmlspecialchars($row['room_number']); ?></div>
                                <div style="font-size:12px; color:var(--text-muted);">Luxury</div>
                            </td>
                            <td>
                                <div style="font-size:13px; color:var(--white);"><i class="far fa-calendar-check" style="margin-right:8px; color:var(--primary);"></i> <?php echo date('d/m/Y', strtotime($row['checkout'])); ?></div>
                            </td>
                            <td style="text-align:right;">
                                <span class="revenue-plus">+$<?php echo number_format($row['total_price']); ?></span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding:100px 40px; color:var(--text-muted);">
                                <i class="fas fa-receipt" style="font-size:40px; margin-bottom:20px; opacity:0.2;"></i>
                                <p>No completed transaction data available for statistics.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
