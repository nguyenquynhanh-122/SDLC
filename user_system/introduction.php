<?php
$page_title = "Giới thiệu";
$active_page = "intro";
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
    .navbar, .navbar-transparent { 
        background: transparent !important;
        background-color: transparent !important;
        backdrop-filter: none !important; 
        -webkit-backdrop-filter: none !important;
        filter: none !important;
        box-shadow: none !important;
        border: none !important;
    }
    .navbar::before, .navbar::after,
    .navbar-transparent::before, .navbar-transparent::after { display: none !important; }
    .navbar a, .nav-links a { position: relative; text-decoration: none; transition: color 0.3s ease; }
    .navbar a::after, .nav-links a::after {
        content: ''; position: absolute; width: 0; height: 2px; bottom: -6px; left: 50%; transform: translateX(-50%);
        background-color: #dfb965; transition: width 0.3s ease-in-out;
    }
    .navbar a:hover::after, .navbar a.active::after, .nav-links a:hover::after, .nav-links a.active::after { width: 100%; }
    .navbar a:hover, .navbar a.active, .nav-links a:hover, .nav-links a.active { color: #dfb965 !important; }

    /* --- HIỆU ỨNG TRƯỢT LÊN --- */
    @keyframes slideUpFade {
        0% { opacity: 0; transform: translateY(50px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    /* --- HEADER BACKGROUND --- */
    .page-header { 
        background: linear-gradient(rgba(11, 17, 30, 0.4), #0b111e), url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?q=80&w=2000') center/cover; 
        color: #fff; 
        padding: 160px 20px 140px 20px; 
        text-align: center; 
        animation: slideUpFade 0.8s ease-out forwards;
        position: relative;
    }
    .page-header h1 { font-family: 'Playfair Display', serif; font-size: 46px; margin-bottom: 10px; text-shadow: 0 4px 15px rgba(0,0,0,0.5); }
    .header-subtitle { color: #dfb965; letter-spacing: 4px; text-transform: uppercase; font-size: 12px; font-weight: 600; margin-bottom: 15px; }

    /* --- PHẦN NỘI DUNG GIỚI THIỆU --- */
    .intro-section { padding: 0 0 100px 0; background: transparent; position: relative; }
    .intro-container { max-width: 1100px; margin: -60px auto 0; padding: 0 20px; text-align: center; position: relative; z-index: 10; }
    
    .intro-container h2 { font-family: 'Playfair Display', serif; font-size: 42px; color: #fff; margin-bottom: 30px; position: relative; padding-bottom: 20px; }
    .intro-container h2::after { content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 60px; height: 3px; background: #dfb965; }
    
    .intro-text-box { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); box-shadow: 0 15px 35px rgba(0,0,0,0.2); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: 20px; padding: 40px 50px; opacity: 0; animation: slideUpFade 0.8s ease-out 0.2s forwards; }
    .intro-text { font-size: 16px; color: rgba(255,255,255,0.85); line-height: 1.9; font-weight: 300; }
    .intro-text strong { color: #dfb965; font-weight: 600; }

    /* --- LƯỚI CÂU CHUYỆN (STORY GRID) --- */
    .story-grid { display: flex; align-items: center; gap: 60px; text-align: left; margin-top: 80px; opacity: 0; animation: slideUpFade 0.8s ease-out 0.4s forwards; }
    .story-grid-rtl { flex-direction: row-reverse; animation-delay: 0.6s; }
    .story-image { flex: 1; border-radius: 20px; overflow: hidden; border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 20px 40px rgba(0,0,0,0.4); position: relative; }
    .story-image img { width: 100%; display: block; filter: brightness(0.85); transition: 0.7s ease; }
    .story-grid:hover .story-image img { transform: scale(1.05); filter: brightness(1.1); }
    .story-content { flex: 1; }
    .story-content h3 { font-family: 'Playfair Display', serif; font-size: 32px; color: #fff; margin-bottom: 20px; }
    .story-content p { color: #94a3b8; line-height: 1.8; font-size: 15px; font-weight: 300; }

    /* --- PHẦN MỚI 1: GIÁ TRỊ CỐT LÕI (CORE VALUES) --- */
    .core-values { margin-top: 120px; opacity: 0; animation: slideUpFade 0.8s ease-out 0.8s forwards; }
    .values-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 50px; }
    .value-card { background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.05); padding: 50px 30px; border-radius: 20px; transition: 0.4s ease; backdrop-filter: blur(5px); display: flex; flex-direction: column; align-items: center; text-align: center; }
    .value-card:hover { transform: translateY(-10px); background: rgba(255, 255, 255, 0.04); border-color: rgba(223, 185, 101, 0.3); box-shadow: 0 15px 30px rgba(0,0,0,0.3); }
    .value-icon { font-size: 45px; color: #dfb965; margin-bottom: 25px; transition: 0.4s; }
    .value-card:hover .value-icon { transform: scale(1.1); }
    .value-card h4 { color: #fff; font-size: 22px; margin-bottom: 15px; font-family: 'Playfair Display', serif; }
    .value-card p { color: #94a3b8; font-size: 15px; line-height: 1.7; }

    /* --- PHẦN MỚI 2: CON SỐ ẤN TƯỢNG (STATS) --- */
    .stats-section { margin-top: 100px; padding: 60px 0; border-top: 1px solid rgba(255,255,255,0.05); border-bottom: 1px solid rgba(255,255,255,0.05); background: linear-gradient(90deg, transparent, rgba(223, 185, 101, 0.03), transparent); opacity: 0; animation: slideUpFade 0.8s ease-out 1s forwards; }
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; max-width: 1100px; margin: 0 auto; padding: 0 20px; text-align: center; }
    .stat-item h3 { font-family: 'Playfair Display', serif; font-size: 52px; color: #dfb965; margin-bottom: 5px; font-weight: 400; }
    .stat-item p { color: #e2e8f0; font-size: 12px; text-transform: uppercase; letter-spacing: 2px; font-weight: 600; }

    @media (max-width: 900px) { 
        .story-grid, .story-grid-rtl { flex-direction: column; gap: 30px; text-align: center; }
        .intro-text-box { padding: 30px 20px; }
        .values-grid { grid-template-columns: 1fr; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 40px; }
    }
";
include "includes/header.php";
?>

    <div class="page-header header-intro">
        <div class="header-subtitle">Tinh hoa nghỉ dưỡng</div>
        <h1>Hành Trình Moonstone</h1>
    </div>

    <section class="intro-section">
        <div class="intro-container">
            
            <div class="intro-text-box">
                <h2>Câu Chuyện Của Chúng Tôi</h2>
                <div class="intro-text">
                    Chào mừng bạn đến với <strong>Moonstone Hotel & Resort</strong>, nơi hội tụ của sự tinh tế và đẳng cấp quốc tế. Được lấy cảm hứng từ vẻ đẹp huyền bí và thanh khiết của đá Mặt Trăng, khách sạn của chúng tôi không chỉ là nơi dừng chân, mà là một thiên đường nghỉ dưỡng đích thực giữa lòng thiên nhiên hùng vĩ.
                    <br><br>
                    Tại Moonstone, chúng tôi tin rằng mỗi khoảnh khắc đều đáng được trân trọng. Với triết lý phục vụ tận tâm từ trái tim, chúng tôi không ngừng nỗ lực để mang đến những trải nghiệm cá nhân hóa, giúp bạn đánh thức mọi giác quan và tìm lại sự cân bằng hoàn hảo trong tâm hồn.
                </div>
            </div>

            <div class="story-grid">
                <div class="story-image">
                    <img src="https://xconsgroup.com.vn/upload/image/data/kien-truc-doc-ban-4-efb.jpg" alt="Luxury Lobby">
                </div>
                <div class="story-content">
                    <h3>Kiến Trúc Độc Bản</h3>
                    <p>Mỗi chi tiết tại Moonstone đều được chăm chút tỉ mỉ bởi các kiến trúc sư hàng đầu. Sự kết hợp hài hòa giữa phong cách hiện đại và nét cổ điển quý phái tạo nên một không gian sống đầy nghệ thuật, mang đậm dấu ấn riêng biệt không thể nhầm lẫn.</p>
                </div>
            </div>

            <div class="story-grid story-grid-rtl">
                <div class="story-image">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=1000" alt="Ocean View Pool">
                </div>
                <div class="story-content story-content-ltr">
                    <h3>Tiện Nghi Vượt Trội</h3>
                    <p>Từ hồ bơi vô cực hướng biển đến những liệu trình spa thư giãn chuyên sâu, Moonstone mang đến cho bạn một hệ sinh thái tiện ích chuẩn 5 sao. Chúng tôi cam kết mang lại sự hài lòng tuyệt đối cho ngay cả những vị khách khó tính nhất.</p>
                </div>
            </div>

            <div class="core-values">
                <h2>Triết Lý Phục Vụ</h2>
                <div class="values-grid">
                    <div class="value-card">
                        <i class="fas fa-gem value-icon"></i>
                        <h4>Đẳng Cấp Tinh Tế</h4>
                        <p>Mọi không gian và dịch vụ đều được thiết kế vượt chuẩn mực, mang đến trải nghiệm xa hoa nhưng không kém phần ấm cúng, riêng tư.</p>
                    </div>
                    <div class="value-card">
                        <i class="fas fa-heart value-icon"></i>
                        <h4>Phục Vụ Từ Tâm</h4>
                        <p>Chúng tôi thấu hiểu khách hàng bằng sự tận tụy. Mỗi nhân viên tại Moonstone đều là một đại sứ mang đến sự hài lòng tuyệt đối.</p>
                    </div>
                    <div class="value-card">
                        <i class="fas fa-leaf value-icon"></i>
                        <h4>Phát Triển Bền Vững</h4>
                        <p>Moonstone cam kết bảo vệ cảnh quan thiên nhiên, sử dụng vật liệu thân thiện môi trường để gìn giữ vẻ đẹp nguyên bản cho thế hệ sau.</p>
                    </div>
                </div>
            </div>
            
        </div>
        
        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3>150+</h3>
                    <p>Phòng & Suite Đẳng Cấp</p>
                </div>
                <div class="stat-item">
                    <h3>05</h3>
                    <p>Nhà Hàng & Quầy Bar</p>
                </div>
                <div class="stat-item">
                    <h3>12</h3>
                    <p>Giải Thưởng Quốc Tế</p>
                </div>
                <div class="stat-item">
                    <h3>24/7</h3>
                    <p>Dịch Vụ Tận Tâm</p>
                </div>
            </div>
        </div>

    </section>

<?php include "includes/footer.php"; ?>