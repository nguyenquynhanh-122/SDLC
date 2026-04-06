<?php
session_start();
// Check Admin permissions
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: ../login.php"); 
    exit(); 
}
include "../config/database.php";

$msg = ""; $msg_type = "";

// 1. HANDLE ROOM DELETION
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    if (mysqli_query($conn, "DELETE FROM rooms WHERE id = $id")) {
        $msg = "Room deleted successfully!"; $msg_type = "success";
    }
}

// 2. HANDLE ADD OR UPDATE
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_number = mysqli_real_escape_string($conn, $_POST['room_number']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $price = (float)$_POST['price'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $image_url = "";


    if (!empty(trim($_POST['image_link']))) {
        $image_url = mysqli_real_escape_string($conn, trim($_POST['image_link']));
    } 

    elseif (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/rooms/";
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $file_name)) {
            $image_url = "uploads/rooms/" . $file_name;
        }
    }

    if (isset($_POST['room_id']) && !empty($_POST['room_id'])) {
        // CẬP NHẬT PHÒNG ĐÃ CÓ
        $id = (int)$_POST['room_id'];
        $sql = "UPDATE rooms SET room_number='$room_number', type='$type', price=$price, status='$status'";
        if (!empty($image_url)) $sql .= ", image_url='$image_url'";
        $sql .= " WHERE id=$id";
        if (mysqli_query($conn, $sql)) { $msg = "Update successful!"; $msg_type = "success"; }
    } else {
        // THÊM PHÒNG MỚI
        if(empty($image_url)) $image_url = 'https://via.placeholder.com/350x250?text=No+Image';
        $sql = "INSERT INTO rooms (room_number, type, price, status, image_url) VALUES ('$room_number', '$type', $price, '$status', '$image_url')";
        if (mysqli_query($conn, $sql)) { $msg = "Add new room successful!"; $msg_type = "success"; }
    }
}

// 3. GET ROOM LIST
$rooms = mysqli_query($conn, "SELECT * FROM rooms ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hotel Management | Moonstone</title>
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
            --input-bg: #ebf2ff; /* High contrast for inputs as requested */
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

        .layout-grid { display: grid; grid-template-columns: 380px 1fr; gap: 40px; align-items:start;}
        .card { background: var(--surface); padding: 35px; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); border: 1px solid var(--border); }
        
        /* Form Luxury High Contrast */
        .card h3 { font-family:'Playfair Display', serif; font-size: 24px; color: var(--white); margin-bottom:25px; border-bottom: 2px solid var(--border); padding-bottom:15px; }
        .form-group { margin-bottom:20px; }
        .form-group label { display:block; margin-bottom:10px; font-weight:700; font-size:11px; text-transform:uppercase; color: var(--primary); letter-spacing: 1.5px; }
        .form-control { width:100%; padding:14px 18px; border:1px solid var(--border); border-radius:var(--radius-md); outline:none; font-size: 14px; transition: 0.3s; background: var(--input-bg); color: var(--navy); font-weight: 600; }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(205,164,82,0.2); }
        .btn-save { background:var(--primary); color:var(--navy); border:none; padding:18px; width:100%; border-radius:var(--radius-md); font-weight:800; font-size:14px; text-transform:uppercase; letter-spacing:1px; cursor:pointer; transition:0.3s; box-shadow: 0 4px 15px rgba(205,164,82,0.3); margin-top: 10px; }
        .btn-save:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(205,164,82,0.4); }
        
        /* Room Cards Grid Luxury */
        .grid-container { display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:30px; }
        .room-card { background: var(--surface); border-radius: var(--radius-lg); overflow:hidden; box-shadow: var(--shadow-lg); transition: 0.4s; border: 1px solid var(--border); position: relative;}
        .room-card:hover { transform: translateY(-10px); border-color: var(--primary); }
        .card-img-box { position:relative; height:200px; overflow: hidden; }
        .card-img-box img { width:100%; height:100%; object-fit:cover; transition: 0.6s; }
        .room-card:hover .card-img-box img { transform: scale(1.1); }
        
        .edit-float-btn { position:absolute; bottom:15px; right:15px; background: var(--surface); border: 1px solid var(--border); width:44px; height:44px; border-radius:14px; display:flex; align-items:center; justify-content:center; color:var(--primary); cursor:pointer; transition:0.3s; z-index: 10; backdrop-filter: blur(10px); }
        .edit-float-btn:hover { background:var(--primary); color:var(--navy); transform: scale(1.1); }
        
        .room-info-box { padding:25px; }
        .room-info-box h3 { font-family:'Playfair Display', serif; font-size:20px; color:var(--white); margin-bottom:6px; font-weight:700; text-transform: uppercase; letter-spacing: 0.5px; }
        .room-info-box .type-tag { font-size:12px; color:var(--text-muted); margin-bottom:15px; display:block; font-weight: 500; text-transform: uppercase; letter-spacing: 1px;}
        
        .room-footer { display:flex; justify-content:space-between; align-items:center; margin-top:15px; padding-top:15px; border-top: 1px solid var(--border); }
        .price { font-weight:800; color:var(--primary); font-size:22px; font-family: 'Playfair Display', serif; }
        .btn-delete { color: #ff6b6b; text-decoration:none; font-size:12px; font-weight:700; transition:0.3s; display:flex; align-items:center; gap:6px; text-transform: uppercase; letter-spacing: 0.5px; }
        .btn-delete:hover { color: #ff5252; transform: scale(1.05); }

        .status-badge { position:absolute; top:15px; left:15px; font-size:10px; font-weight:800; padding:6px 14px; border-radius:30px; text-transform:uppercase; z-index:10; letter-spacing: 1px; }
        .available { background: rgba(52, 211, 153, 0.2); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.3); }
        .occupied { background: rgba(239, 68, 68, 0.2); color: #ff6b6b; border: 1px solid rgba(239, 68, 68, 0.3); }
        .maintenance { background: rgba(251, 191, 36, 0.2); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.3); }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-logo">
            <i class="fas fa-star"></i>
            <span>Moonstone</span>
        </div>
        <a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="rooms.php" class="active"><i class="fas fa-door-open"></i> Rooms</a>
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
            <h1>Room Management</h1>
            <div class="user-profile-pill">
                <div class="avatar-circle"><?php echo strtoupper(substr($_SESSION['username'], 0, 2)); ?></div>
                <div class="user-greeting">Hello, <span><?php echo htmlspecialchars($_SESSION['username']); ?></span></div>
            </div>
        </div>

        <?php if($msg): ?>
            <div style="background:rgba(52, 211, 153, 0.1); color:#34d399; padding:18px 25px; border-radius:var(--radius-md); margin-bottom:40px; border:1px solid rgba(52, 211, 153, 0.2); font-weight:600; display: flex; align-items: center; gap: 12px;">
                <i class="fas fa-check-circle" style="font-size: 20px;"></i> <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <div class="layout-grid">
            <div class="card">
                <h3>Add / Edit Room</h3>
                <form action="rooms.php" method="POST" enctype="multipart/form-data" id="roomForm">
                    <input type="hidden" name="room_id" id="room_id">
                    
                    <div class="form-group">
                        <label>Room Number</label>
                        <input type="text" name="room_number" id="room_number" class="form-control" placeholder="VD: 101" required>
                    </div>

                    <div class="form-group">
                        <label>Room Type</label>
                        <input type="text" name="type" id="type" class="form-control" placeholder="VD: Deluxe Double" required>
                    </div>

                    <div class="form-group">
                        <label>Price per night (USD)</label>
                        <input type="number" name="price" id="price" class="form-control" placeholder="150" required>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="available">Available</option>
                            <option value="occupied">Occupied</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>

                    <!-- <div class="form-group">
                        <label>Paste image link (Recommended)</label>
                        <input type="text" name="image_link" id="image_link" class="form-control" placeholder="https://image-url.com/image.jpg">
                    </div>

                    <div class="form-group">
                        <label>Or upload image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div> -->

                    <button type="submit" name="save_room" class="btn-save">Save information</button>
                    <button type="button" onclick="window.location.reload()" style="background:none; border:none; color:var(--text-muted); width:100%; margin-top:20px; cursor:pointer; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing: 1px;">Cancel / Refresh</button>
                </form>
            </div>

            <div class="grid-container">
                <?php while($row = mysqli_fetch_assoc($rooms)): ?>
                <div class="room-card">
                    <div class="card-img-box">
                        <?php 
                            // Giả định có hàm get_room_image hoặc xử lý image_url
                            $display_img = $row['image_url'];
                            $sClass = strtolower($row['status']);
                        ?>
                        <span class="status-badge <?php echo $sClass; ?>">
                            <?php 
                                if($sClass=='available') echo 'Available';
                                elseif($sClass=='occupied') echo 'Occupied';
                                else echo 'Maintenance';
                            ?>
                        </span>
                        
                        <button class="edit-float-btn" title="Chỉnh sửa" onclick='fillEdit(<?php echo json_encode($row); ?>)'>
                            <i class="fas fa-edit"></i>
                        </button>
                        
                        <img src="<?php echo htmlspecialchars($display_img); ?>" onerror="this.src='https://via.placeholder.com/400x300?text=Moonstone+Hotel'">
                    </div>
                    
                    <div class="room-info-box">
                        <h3>PHÒNG <?php echo htmlspecialchars($row['room_number']); ?></h3>
                        <span class="type-tag"><?php echo htmlspecialchars($row['type']); ?></span>
                        
                        <div class="room-footer">
                            <span class="price">$<?php echo number_format($row['price']); ?></span>
                            <a href="rooms.php?delete_id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Delete this room?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <script>
        function fillEdit(data) {
            document.getElementById('room_id').value = data.id;
            document.getElementById('room_number').value = data.room_number;
            document.getElementById('type').value = data.type;
            document.getElementById('price').value = data.price;
            document.getElementById('status').value = data.status;
            
            // Đổ link ảnh vào ô dán link để bạn có thể xem/chỉnh sửa
            if(data.image_url) {
                document.getElementById('image_link').value = data.image_url;
            }
            
            window.scrollTo({top: 0, behavior: 'smooth'});
        }
    </script>
</body>
</html>
