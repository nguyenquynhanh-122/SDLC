<?php
session_start();
include "config/database.php";

// Fetch logic for search filters
$where_clause = "WHERE status != 'maintenance'";
if(isset($_GET['type']) && $_GET['type'] != 'all') {
    $type = mysqli_real_escape_string($conn, $_GET['type']);
    $where_clause .= " AND type = '$type'";
}

$query = "SELECT * FROM rooms $where_clause ORDER BY room_number ASC";
$rooms = mysqli_query($conn, $query);

function get_room_icon($feature) {
    $f = strtolower($feature);
    if(stripos($f, 'wifi') !== false) return 'fa-wifi';
    if(stripos($f, 'tv') !== false) return 'fa-tv';
    if(stripos($f, 'breakfast') !== false) return 'fa-coffee';
    if(stripos($f, 'bar') !== false) return 'fa-glass-martini-alt';
    if(stripos($f, 'pool') !== false) return 'fa-swimming-pool';
    if(stripos($f, 'view') !== false) return 'fa-mountain';
    return 'fa-star';
}

$page_title = "Phòng & Suite";
$active_page = "search";
$nav_class = "navbar-transparent"; 

$extra_styles = "
    /* --- THIẾT KẾ NỀN --- */
    body { background-color: #0b111e; background-image: radial-gradient(circle at 50% 0%, #1a2639 0%, #0b111e 80%); background-attachment: fixed; color: #e2e8f0; margin: 0; padding: 0; }

    /* --- NAVBAR TRONG SUỐT --- */
    .navbar, .navbar-transparent { background: transparent !important; box-shadow: none !important; border: none !important; }
    .navbar::before, .navbar::after, .navbar-transparent::before, .navbar-transparent::after { display: none !important; }
    .navbar a, .nav-links a { position: relative; text-decoration: none; transition: color 0.3s ease; }
    .navbar a::after, .nav-links a::after { content: ''; position: absolute; width: 0; height: 2px; bottom: -6px; left: 50%; transform: translateX(-50%); background-color: #dfb965; transition: width 0.3s ease-in-out; }
    .navbar a:hover::after, .navbar a.active::after, .nav-links a:hover::after, .nav-links a.active::after { width: 100%; }
    .navbar a:hover, .navbar a.active, .nav-links a:hover, .nav-links a.active { color: #dfb965 !important; }

    /* --- HIỆU ỨNG TRƯỢT LÊN --- */
    @keyframes slideUpFade { 0% { opacity: 0; transform: translateY(50px); } 100% { opacity: 1; transform: translateY(0); } }

    /* --- HEADER BACKGROUND --- */
    .page-header { background: linear-gradient(rgba(11, 17, 30, 0.4), #0b111e), url('https://images.unsplash.com/photo-1578683010236-d716f9a3f461?q=80&w=2000') center/cover; color: #fff; padding: 160px 20px 140px 20px; text-align: center; animation: slideUpFade 0.8s ease-out forwards; position: relative; }
    .header-subtitle { color: #dfb965; letter-spacing: 4px; text-transform: uppercase; font-size: 12px; font-weight: 600; margin-bottom: 15px; }
    .page-header h1 { font-family: 'Playfair Display', serif; font-size: 46px; margin-bottom: 20px; text-shadow: 0 4px 15px rgba(0,0,0,0.5); }
    .page-header p { color: rgba(255,255,255,0.85); font-size: 15px; max-width: 650px; margin: 0 auto; line-height: 1.7; }

    /* --- LƯỚI PHÒNG --- */
    .container { max-width: 1300px; margin: -40px auto 80px; padding: 0 40px; position: relative; z-index: 10; }
    .room-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; }
    .room-card { 
        background: rgba(255, 255, 255, 0.03); border-radius: 16px; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.08); 
        box-shadow: 0 15px 35px rgba(0,0,0,0.2); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer; display: flex; flex-direction: column;
        opacity: 0; animation: slideUpFade 0.8s ease-out forwards;
    }
    
    .room-card:nth-child(1) { animation-delay: 0.1s; }
    .room-card:nth-child(2) { animation-delay: 0.25s; }
    .room-card:nth-child(3) { animation-delay: 0.4s; }
    .room-card:nth-child(4) { animation-delay: 0.55s; }
    .room-card:nth-child(5) { animation-delay: 0.7s; }
    .room-card:nth-child(6) { animation-delay: 0.85s; }

    .room-card:hover { transform: translateY(-12px); border-color: rgba(223, 185, 101, 0.4); box-shadow: 0 25px 50px rgba(0,0,0,0.5); background: rgba(255, 255, 255, 0.05); }
    .room-image { height: 260px; position: relative; overflow: hidden; }
    .room-image img { width: 100%; height: 100%; object-fit: cover; transition: 0.7s ease; }
    .room-card:hover .room-image img { transform: scale(1.08); }
    .room-number { position: absolute; top: 15px; right: 15px; background: rgba(11, 17, 30, 0.85); color: #fff; padding: 6px 14px; border-radius: 30px; font-size: 11px; font-weight: 700; border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(4px); }
    .room-badge { position: absolute; top: 15px; left: 15px; background: #dfb965; color: #0b111e; padding: 5px 16px; border-radius: 6px; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; }
    
    .room-content { padding: 30px; flex: 1; display: flex; flex-direction: column; }
    .room-title { font-family: 'Playfair Display', serif; font-size: 22px; margin-bottom: 15px; color: #fff; line-height: 1.3; }
    .room-features { display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 25px; padding: 15px 0; border-top: 1px solid rgba(255,255,255,0.06); }
    .feature-item { display: flex; align-items: center; gap: 8px; color: #94a3b8; font-size: 13px; }
    .feature-item i { color: #dfb965; font-size: 14px; }
    .room-footer { display: flex; justify-content: space-between; align-items: center; margin-top: auto; }
    .room-price { font-family: 'Playfair Display', serif; font-size: 24px; color: #dfb965; font-weight: 700; }
    .room-price span { font-size: 12px; color: #94a3b8; font-family: 'Inter', sans-serif; font-weight: 400; margin-left: 4px; text-transform: lowercase; }
    .btn-book { padding: 12px 28px; background: transparent; color: #dfb965; border: 1px solid #dfb965; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; border-radius: 6px; transition: all 0.3s; text-decoration: none; }
    .btn-book:hover { background: #dfb965; color: #0b111e; box-shadow: 0 0 15px rgba(223, 185, 101, 0.3); }

    /* --- NỘI DUNG TĨNH 1: ĐẶC QUYỀN LƯU TRÚ --- */
    .privileges-section { max-width: 1300px; margin: 0 auto 100px; padding: 60px 40px; border-top: 1px solid rgba(255,255,255,0.05); }
    .section-title { text-align: center; margin-bottom: 50px; }
    .section-title h2 { font-family: 'Playfair Display', serif; font-size: 36px; color: #fff; margin-bottom: 15px; }
    .section-title p { color: #94a3b8; font-size: 15px; }
    .privileges-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; }
    .privilege-card { background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); padding: 40px 20px; border-radius: 16px; text-align: center; transition: 0.3s; }
    .privilege-card:hover { transform: translateY(-5px); border-color: rgba(223, 185, 101, 0.3); background: rgba(255,255,255,0.04); }
    .privilege-icon { width: 60px; height: 60px; background: rgba(223, 185, 101, 0.1); color: #dfb965; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 20px; }
    .privilege-card h4 { color: #fff; font-size: 16px; margin-bottom: 10px; font-weight: 600; }
    .privilege-card p { color: #94a3b8; font-size: 13px; line-height: 1.6; }

    /* --- NỘI DUNG TĨNH 2: BANNER TRẢI DÀI TOÀN MÀN HÌNH (MỚI) --- */
    .immersive-promo {
        position: relative;
        width: 100%;
        min-height: 550px;
        /* Hiệu ứng Parallax (fixed) giúp ảnh đứng im khi cuộn chuột cực kỳ sang trọng */
        background: url('https://images.unsplash.com/photo-1544148103-0773bf10d330?q=80&w=2000') center/cover fixed; 
        display: flex;
        align-items: center;
        margin-top: 100px; /* Đẩy xuống dưới cho tách biệt */
    }
    
    .promo-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        /* Lớp phủ gradient đen nhạt từ trái sang phải để làm nổi bật chữ */
        background: linear-gradient(to right, rgba(11, 17, 30, 0.9) 0%, rgba(11, 17, 30, 0.3) 100%);
        z-index: 1;
    }
    
    .promo-text-box {
        position: relative;
        z-index: 2;
        max-width: 600px;
        margin-left: 10%; /* Căn lệch sang trái */
        padding: 60px 50px;
        background: rgba(11, 17, 30, 0.4);
        border: 1px solid rgba(223, 185, 101, 0.3);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.5);
    }
    
    .promo-text-box h2 {
        font-family: 'Playfair Display', serif;
        font-size: 42px;
        color: #fff;
        margin-bottom: 20px;
        line-height: 1.2;
    }
    
    .promo-text-box p {
        color: #e2e8f0;
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 40px;
        font-weight: 300;
    }
    
    .btn-gold-solid {
        background: #dfb965;
        color: #0b111e;
        padding: 16px 40px;
        border-radius: 8px;
        font-weight: 800;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
    }
    
    .btn-gold-solid:hover {
        background: #fff;
        box-shadow: 0 10px 25px rgba(223, 185, 101, 0.5);
        transform: translateY(-3px);
    }

    @media (max-width: 900px) {
        .promo-text-box { margin: 0 auto; text-align: center; padding: 40px 30px; }
        .promo-overlay { background: rgba(11, 17, 30, 0.7); }
    }
";
include "includes/header.php";
?>

    <div class="page-header">
        <div class="header-subtitle">Luxury Accommodation</div>
        <h1>Nghệ Thuật Lưu Trú Thượng Lưu</h1>
        <p>Trải nghiệm sự tinh tế trong từng chi tiết. Mỗi căn phòng tại Moonstone là một tác phẩm nghệ thuật mang lại sự sang trọng và tĩnh lặng tuyệt đối.</p>
    </div>

    <div class="container">
        <div class="room-grid">
            <?php while($r = mysqli_fetch_assoc($rooms)): ?>
                <div class="room-card" onclick="window.location.href='book.php?id=<?php echo $r['id']; ?>'">
                    <div class="room-image">
                        <div class="room-badge"><?php echo $r['type']; ?></div>
                        <div class="room-number"><?php echo $r['room_number']; ?></div>
                        <?php 
                            $img = $r['image_url'];
                            if(empty($img)) $img = "https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80";
                        ?>
                        <img src="<?php echo $img; ?>" alt="<?php echo $r['title']; ?>">
                    </div>
                    <div class="room-content">
                        <h2 class="room-title"><?php echo $r['title'] ?: "Premium " . $r['type'] . " Room"; ?></h2>
                        
                        <div class="room-features">
                            <?php 
                            $features = explode(',', $r['features']);
                            $count = 0;
                            foreach($features as $f): 
                                $f = trim($f);
                                if(empty($f)) continue;
                                if($count++ >= 3) break;
                            ?>
                                <div class="feature-item">
                                    <i class="fas <?php echo get_room_icon($f); ?>"></i>
                                    <?php echo $f; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="room-footer">
                            <div class="room-price">$<?php echo $r['price']; ?><span>/Đêm</span></div>
                            <a href="book.php?id=<?php echo $r['id']; ?>" class="btn-book">Đặt ngay</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="privileges-section">
        <div class="section-title">
            <h2>Đặc Quyền Dành Riêng Cho Bạn</h2>
            <p>Trải nghiệm chuỗi dịch vụ 5 sao miễn phí đi kèm khi đặt phòng trực tiếp</p>
        </div>
        <div class="privileges-grid">
            <div class="privilege-card">
                <div class="privilege-icon"><i class="fas fa-concierge-bell"></i></div>
                <h4>Phục Vụ 24/7</h4>
                <p>Dịch vụ gọi món tại phòng và hỗ trợ cá nhân mọi lúc bạn cần.</p>
            </div>
            <div class="privilege-card">
                <div class="privilege-icon"><i class="fas fa-car"></i></div>
                <h4>Đưa Đón Sân Bay</h4>
                <p>Miễn phí dịch vụ đưa đón sân bay bằng xe hạng sang (Áp dụng cho hạng Suite).</p>
            </div>
            <div class="privilege-card">
                <div class="privilege-icon"><i class="fas fa-utensils"></i></div>
                <h4>Bữa Sáng Miễn Phí</h4>
                <p>Thưởng thức buffet sáng chuẩn quốc tế tại nhà hàng hướng biển.</p>
            </div>
            <div class="privilege-card">
                <div class="privilege-icon"><i class="fas fa-spa"></i></div>
                <h4>Spa & Thư Giãn</h4>
                <p>Giảm ngay 20% cho tất cả các liệu trình trị liệu tại Moonstone Spa.</p>
            </div>
        </div>
    </div>

    <div class="immersive-promo">
        <div class="promo-overlay"></div>
        <div class="promo-text-box">
            <div class="header-subtitle" style="margin-bottom: 15px;">Tinh Hoa Ẩm Thực</div>
            <h2>Khám Phá Nhà Hàng The Ocean</h2>
            <p>Không chỉ là nơi nghỉ ngơi, Moonstone còn mang đến hành trình ẩm thực đánh thức mọi giác quan. Hãy để các Bếp trưởng trứ danh dẫn dắt bạn qua những hương vị tinh túy nhất trong không gian lãng mạn bên bờ đại dương.</p>
            <a href="dining.php" class="btn-gold-solid">Trải Nghiệm Ngay</a>
        </div>
    </div>

<?php include "includes/footer.php"; ?>
