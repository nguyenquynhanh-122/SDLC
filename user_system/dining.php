<?php
session_start();
include "config/database.php"; // Đảm bảo đường dẫn này đúng với file kết nối DB của bạn

// --- PHẦN XỬ LÝ LƯU ĐƠN ĐẶT BÀN VÀO DATABASE ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reserve_table'])) {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $date = mysqli_real_escape_string($conn, $_POST['res_date']);
    $guests = mysqli_real_escape_string($conn, $_POST['guest_count']);

    $sql = "INSERT INTO dining_reservations (full_name, phone, res_date, guest_count) 
            VALUES ('$name', '$phone', '$date', '$guests')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Đặt bàn thành công! The Ocean sẽ liên hệ với quý khách sớm nhất.');</script>";
    } else {
        die("Lỗi lưu dữ liệu: " . $conn->error);
    }
}
$page_title = "Tinh Hoa Ẩm Thực | The Ocean";
$active_page = "dining";
$nav_class = "navbar-transparent";
$extra_styles = "
    /* --- THIẾT KẾ NỀN SANG TRỌNG --- */
    body {
        background-color: #0b111e; 
        background-image: radial-gradient(circle at 50% 0%, #1a2639 0%, #0b111e 80%);
        background-attachment: fixed;
        color: #e2e8f0;
        margin: 0;
        padding: 0;
    }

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
    .page-header { 
        background: url('https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?q=80&w=2000') center/cover no-repeat; 
        color: #fff; padding: 180px 20px 140px 20px; text-align: center; animation: slideUpFade 0.8s ease-out forwards; position: relative; 
    }
    .page-header h1 { font-family: 'Playfair Display', serif; font-size: 52px; margin-bottom: 10px; text-shadow: 0 4px 20px rgba(0,0,0,0.8), 0 2px 5px rgba(0,0,0,0.5); color: #fff; }
    .header-subtitle { color: #dfb965; letter-spacing: 5px; text-transform: uppercase; font-size: 13px; font-weight: 800; margin-bottom: 20px; text-shadow: 0 2px 10px rgba(0,0,0,0.8); }

    /* --- PHẦN GIỚI THIỆU NHÀ HÀNG --- */
    .dining-intro { max-width: 900px; margin: -60px auto 80px; padding: 50px; background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); box-shadow: 0 15px 35px rgba(0,0,0,0.3); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border-radius: 20px; text-align: center; position: relative; z-index: 10; opacity: 0; animation: slideUpFade 0.8s ease-out 0.2s forwards; }
    .dining-intro h2 { font-family: 'Playfair Display', serif; font-size: 32px; color: #fff; margin-bottom: 25px; }
    .dining-intro p { font-size: 16px; color: #94a3b8; line-height: 1.8; font-weight: 300; margin-bottom: 0; }
    .dining-intro strong { color: #dfb965; font-weight: 600; }

    /* --- THỰC ĐƠN ĐẶC TRƯNG --- */
    .menu-section { max-width: 1300px; margin: 0 auto 100px; padding: 0 40px; opacity: 0; animation: slideUpFade 0.8s ease-out 0.4s forwards; }
    .section-title { text-align: center; margin-bottom: 60px; }
    .section-title h2 { font-family: 'Playfair Display', serif; font-size: 40px; color: #fff; margin-bottom: 15px; }
    .section-title h2::after { content: ''; display: block; width: 60px; height: 3px; background: #dfb965; margin: 20px auto 0; }
    
    .menu-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; }
    .menu-card { background: rgba(255, 255, 255, 0.02); border-radius: 16px; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.05); transition: 0.4s ease; display: flex; flex-direction: column; }
    .menu-card:hover { transform: translateY(-10px); border-color: rgba(223, 185, 101, 0.4); box-shadow: 0 20px 40px rgba(0,0,0,0.4); background: rgba(255, 255, 255, 0.04); }
    .menu-img { height: 240px; overflow: hidden; position: relative; }
    .menu-img img { width: 100%; height: 100%; object-fit: cover; transition: 0.7s ease; }
    .menu-card:hover .menu-img img { transform: scale(1.08); }
    .menu-price { position: absolute; bottom: 15px; right: 15px; background: rgba(11, 17, 30, 0.9); color: #dfb965; padding: 8px 18px; border-radius: 30px; font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; border: 1px solid rgba(223, 185, 101, 0.3); backdrop-filter: blur(4px); }
    .menu-content { padding: 30px; flex: 1; display: flex; flex-direction: column; }
    .menu-content h3 { font-family: 'Playfair Display', serif; font-size: 24px; color: #fff; margin-bottom: 15px; }
    .menu-content p { color: #94a3b8; font-size: 14px; line-height: 1.6; margin-bottom: 0; }

    /* --- FORM ĐẶT BÀN --- */
    .reservation-section { max-width: 1000px; margin: 0 auto 100px; padding: 0 20px; opacity: 0; animation: slideUpFade 0.8s ease-out 0.6s forwards; }
    .reservation-box { background: rgba(11, 17, 30, 0.6); border: 1px solid rgba(223, 185, 101, 0.3); box-shadow: 0 20px 50px rgba(0,0,0,0.5); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-radius: 20px; padding: 60px; text-align: center; }
    .reservation-box h2 { font-family: 'Playfair Display', serif; font-size: 36px; color: #fff; margin-bottom: 15px; }
    .reservation-box > p { color: #94a3b8; margin-bottom: 40px; font-size: 15px; }
    
    .res-form-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 25px; }
    .res-input { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #fff; padding: 16px 20px; border-radius: 8px; font-family: 'Inter', sans-serif; font-size: 14px; outline: none; transition: 0.3s; width: 100%; color-scheme: dark; }
    .res-input:focus { border-color: #dfb965; background: rgba(0,0,0,0.4); }
    .res-input option { background: #0b111e; color: #fff; }
    
    .btn-reserve { background: #dfb965; color: #0b111e; border: none; padding: 18px 40px; border-radius: 8px; font-weight: 800; font-size: 13px; text-transform: uppercase; letter-spacing: 2px; cursor: pointer; transition: all 0.3s; width: 100%; max-width: 300px; margin: 0 auto; display: block; }
    .btn-reserve:hover { background: #fff; transform: translateY(-3px); box-shadow: 0 10px 25px rgba(223, 185, 101, 0.4); }

    @media (max-width: 1024px) { .menu-grid { grid-template-columns: repeat(2, 1fr); } .res-form-row { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 768px) { .menu-grid { grid-template-columns: 1fr; } .res-form-row { grid-template-columns: 1fr; } .reservation-box { padding: 40px 25px; } .dining-intro { padding: 30px; } }
";
include "includes/header.php";
?>

    <div class="page-header">
        <div class="header-subtitle">Tinh Hoa Ẩm Thực</div>
        <h1>The Ocean Restaurant</h1>
    </div>

    <div class="dining-intro">
        <h2>Đánh Thức Mọi Giác Quan</h2>
        <p>Tọa lạc tại vị trí tuyệt đẹp hướng thẳng ra đại dương, <strong>The Ocean</strong> không chỉ là một nhà hàng, mà là một hành trình khám phá nghệ thuật ẩm thực đỉnh cao. Dưới bàn tay tài hoa của Bếp trưởng Michelin, nguồn hải sản tươi ngon nhất cùng những nguyên liệu thượng hạng được chế biến tỉ mỉ, mang đến hương vị nguyên bản giao thoa giữa nét tinh tế của Á Đông và sự lãng mạn của ẩm thực Châu Âu.</p>
    </div>

    <div class="menu-section">
        <div class="section-title">
            <h2>Thực Đơn Tinh Hoa</h2>
        </div>
        <div class="menu-grid">
            <div class="menu-card">
                <div class="menu-img">
                    <img src="https://elmich.vn/wp-content/uploads/2024/01/thit-bo-ap-chao-anh-bia.jpg" alt="Bò Wagyu A5">
                    <div class="menu-price">$85.00</div>
                </div>
                <div class="menu-content">
                    <h3>Bò Wagyu A5 Áp Chảo</h3>
                    <p>Thăn lưng bò Wagyu A5 thượng hạng nhập khẩu từ Nhật Bản, phục vụ kèm nấm Truffle đen, măng tây áp chảo và sốt rượu vang đỏ đặc chế.</p>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img">
                    <img src="https://images.unsplash.com/photo-1559742811-822873691df8?q=80&w=800" alt="Tôm Hùm Alaska">
                    <div class="menu-price">$120.00</div>
                </div>
                <div class="menu-content">
                    <h3>Tôm Hùm Alaska Bơ Tỏi</h3>
                    <p>Tôm hùm Alaska nguyên con nướng than hoa lửa hồng, phục vụ cùng xốt bơ tỏi thảo mộc, ăn kèm khoai tây nghiền phô mai béo ngậy.</p>
                </div>
            </div>

            <div class="menu-card">
                <div class="menu-img">
                    <img src="https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?q=80&w=800" alt="Cá Hồi Na Uy">
                    <div class="menu-price">$55.00</div>
                </div>
                <div class="menu-content">
                    <h3>Cá Hồi Na Uy Xông Khói</h3>
                    <p>Phi lê cá hồi Na Uy xông khói gỗ sồi, thưởng thức cùng sốt kem chua thì là, trứng cá muối Caviar và bánh mì lúa mạch nướng giòn.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="reservation-section">
        <div class="reservation-box">
            <h2>Đặt Bàn Tại The Ocean</h2>
            <p>Vui lòng đặt trước để chúng tôi chuẩn bị không gian và phục vụ bạn chu đáo nhất.</p>
            
            <form action="" method="POST">
                <div class="res-form-row">
                    <input type="text" name="full_name" class="res-input" placeholder="Họ và Tên" required>
                    <input type="tel" name="phone" class="res-input" placeholder="Số điện thoại" required>
                    <input type="date" name="res_date" class="res-input" required>
                    <select name="guest_count" class="res-input" required>
                        <option value="" disabled selected>Số người</option>
                        <option value="1">1 Người</option>
                        <option value="2">2 Người</option>
                        <option value="3">3 Người</option>
                        <option value="4">4 Người</option>
                        <option value="5+">Từ 5 người trở lên</option>
                    </select>
                </div>
                <button type="submit" name="reserve_table" class="btn-reserve">Xác Nhận Đặt Bàn</button>
            </form>
        </div>
    </div>

<?php include "includes/footer.php"; ?>