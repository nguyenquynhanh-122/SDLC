<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
include "../config/database.php";

$msg = ""; $msg_type = "";

// Handle status updates
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    if (mysqli_query($conn, "UPDATE dining_reservations SET status='$status' WHERE id=$id")) {
        $msg = "Status updated successfully!"; $msg_type = "success";
    }
}

// Handle deletion
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    if (mysqli_query($conn, "DELETE FROM dining_reservations WHERE id=$id")) {
        $msg = "Reservation deleted successfully!"; $msg_type = "success";
    }
}

// Fetch all reservations
$reservations = mysqli_query($conn, "SELECT * FROM dining_reservations ORDER BY res_date DESC");

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dining Reservation | Moonstone Admin</title>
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
            --radius-lg: 20px;
            --radius-md: 12px;
        }
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Inter', sans-serif; }
        body { display:flex; background:var(--navy); color:var(--white); height: 100vh; overflow:hidden;}
        
        .sidebar { width:280px; background:var(--navy); height:100vh; padding:40px 24px; display: flex; flex-direction: column; z-index: 100; border-right: 1px solid var(--border); flex-shrink: 0; }
        .sidebar-logo { display:flex; align-items:center; gap:12px; margin-bottom:50px; padding-left:10px; }
        .sidebar-logo i { color:var(--primary); font-size:20px; }
        .sidebar-logo span { color:var(--white); font-size:18px; font-weight:700; font-family:'Playfair Display', serif; text-transform: uppercase; letter-spacing: 3px;}
        
        .sidebar a { display:flex; align-items: center; padding:16px 20px; color:var(--text-muted); text-decoration:none; margin-bottom:10px; border-radius:var(--radius-md); font-weight:600; font-size: 14px; transition:all 0.3s ease; }
        .sidebar a:hover { color:var(--primary); background: rgba(205, 164, 82, 0.1); }
        .sidebar a.active { background: var(--primary); color: var(--navy); }
        .sidebar a i { width:28px; font-size: 18px; }
        
        .main-content { flex:1; padding:50px 60px; overflow-y:auto; background: var(--navy); }
        .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:40px; }
        .header h1 { font-family:'Playfair Display', serif; color:var(--white); font-size: 32px; font-weight: 700; }

        .btn { padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: 13px; text-decoration: none; cursor: pointer; transition: 0.3s; border: none; display: inline-flex; align-items: center; gap: 8px;}
        .btn-confirm { background: rgba(16, 185, 129, 0.1); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.2); }
        .btn-confirm:hover { background: #10b981; color: #fff; }
        .btn-cancel { background: rgba(239, 68, 68, 0.1); color: #ff6b6b; border: 1px solid rgba(239, 68, 68, 0.2); }
        .btn-cancel:hover { background: #ef4444; color: #fff; }
        .btn-delete { color: #888; }
        .btn-delete:hover { color: #ff4444; }

        .table-container { background: var(--surface); border-radius: var(--radius-lg); border: 1px solid var(--border); overflow: hidden; padding: 20px; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { padding: 20px; border-bottom: 1px solid var(--border); color: var(--text-muted); font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 14px; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        
        .status-badge { font-size: 11px; font-weight: 700; padding: 5px 12px; border-radius: 30px; text-transform: uppercase; }
        .badge-pending { background: rgba(251, 191, 36, 0.1); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.2); }
        .badge-confirmed { background: rgba(16, 185, 129, 0.1); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.2); }
        .badge-cancelled { background: rgba(239, 68, 68, 0.1); color: #ff6b6b; border: 1px solid rgba(239, 68, 68, 0.2); }

        .msg { padding: 15px 25px; border-radius: 12px; margin-bottom: 30px; font-weight: 600; font-size: 14px; }
        .msg-success { background: rgba(16, 185, 129, 0.1); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.2); }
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
        <a href="dining.php" class="active"><i class="fas fa-utensils"></i> Dining</a>
        <a href="users.php"><i class="fas fa-users"></i> Customers</a>
        <a href="reports.php"><i class="fas fa-file-invoice-dollar"></i> Reports</a>
        <a href="../logout.php" class="logout-btn" style="margin-top:auto;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Dining Reservation</h1>
        </div>

        <?php if($msg): ?>
            <div class="msg msg-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Guests</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($reservations) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($reservations)): ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 600;"><?php echo htmlspecialchars($row['full_name']); ?></div>
                                    <div style="color: var(--text-muted); font-size: 12px; margin-top:4px;"><?php echo htmlspecialchars($row['phone']); ?></div>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($row['res_date'])); ?></td>
                                <td><?php echo htmlspecialchars($row['guest_count']); ?> people</td>
                                <td>
                                    <span class="status-badge badge-<?php echo $row['status']; ?>">
                                        <?php 
                                            if($row['status'] == 'pending') echo 'Pending';
                                            elseif($row['status'] == 'confirmed') echo 'Confirmed';
                                            elseif($row['status'] == 'cancelled') echo 'Cancelled';
                                        ?>
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <?php if($row['status'] == 'pending'): ?>
                                        <a href="?status=confirmed&id=<?php echo $row['id']; ?>" class="btn btn-confirm" title="Confirm"><i class="fas fa-check"></i></a>
                                        <a href="?status=cancelled&id=<?php echo $row['id']; ?>" class="btn btn-cancel" title="Cancel"><i class="fas fa-times"></i></a>
                                    <?php endif; ?>
                                    <a href="?delete_id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Delete this reservation?')" title="Delete"><i class="fas fa-trash-alt"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 50px; color: var(--text-muted);">No dining reservations found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
