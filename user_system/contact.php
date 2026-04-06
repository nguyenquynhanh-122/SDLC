<?php
$page_title = "Liên Hệ";
$active_page = "contact";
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
        background: linear-gradient(rgba(11, 17, 30, 0.4), #0b111e), url('https://images.unsplash.com/photo-1534536281715-e28d76689b4d?q=80&w=2000') center/cover; 
        color: #fff; padding: 160px 20px 140px 20px; text-align: center; animation: slideUpFade 0.8s ease-out forwards; position: relative; 
    }
    .page-header h1 { font-family: 'Playfair Display', serif; font-size: 46px; margin-bottom: 10px; text-shadow: 0 4px 15px rgba(0,0,0,0.5); }
    .header-subtitle { color: #dfb965; letter-spacing: 4px; text-transform: uppercase; font-size: 12px; font-weight: 600; margin-bottom: 15px; }

    /* --- PHẦN LIÊN HỆ CHÍNH --- */
    .contact-section { padding: 0 0 100px 0; background: transparent; position: relative; }
    .contact-container { max-width: 1200px; margin: -60px auto 0; padding: 0 20px; display: grid; grid-template-columns: 1fr 1.5fr; gap: 40px; position: relative; z-index: 10; }
    
    /* Box thông tin & Form (Kính mờ) */
    .contact-info-card, .contact-form-wrapper { 
        background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); 
        box-shadow: 0 15px 35px rgba(0,0,0,0.2); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); 
        border-radius: 20px; padding: 50px; opacity: 0; 
    }
    .contact-info-card { animation: slideUpFade 0.8s ease-out 0.2s forwards; }
    .contact-form-wrapper { animation: slideUpFade 0.8s ease-out 0.4s forwards; }

    .contact-info-card h2, .contact-form-wrapper h3 { font-family: 'Playfair Display', serif; font-size: 32px; color: #fff; margin-bottom: 35px; }
    
    /* Các mục thông tin */
    .info-item { display: flex; align-items: flex-start; gap: 20px; margin-bottom: 35px; }
    .info-item:last-child { margin-bottom: 0; }
    .info-icon { width: 50px; height: 50px; background: rgba(223, 185, 101, 0.1); color: #dfb965; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; transition: 0.3s; }
    .info-item:hover .info-icon { background: #dfb965; color: #0b111e; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(223, 185, 101, 0.3); }
    .info-text h4 { font-size: 12px; font-weight: 700; color: #dfb965; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
    .info-text p { font-size: 15px; color: #e2e8f0; font-weight: 300; line-height: 1.6; }

    /* Form liên hệ */
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
    .form-input-group { display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px; }
    .form-input-group label { font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
    .form-field { 
        padding: 16px 20px; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; font-size: 14px; 
        font-family: 'Inter', sans-serif; outline: none; transition: 0.3s; background: rgba(0,0,0,0.2); color: #fff; 
    }
    .form-field:focus { border-color: #dfb965; background: rgba(0,0,0,0.4); box-shadow: inset 0 0 0 1px #dfb965; }
    .form-field option { background: #0b111e; color: #fff; }
    
    .btn-submit { 
        background: transparent; color: #dfb965; border: 1px solid #dfb965; padding: 18px 40px; 
        border-radius: 8px; font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: 1.5px; 
        cursor: pointer; transition: all 0.3s; width: 100%; margin-top: 10px;
    }
    .btn-submit:hover { background: #dfb965; color: #0b111e; box-shadow: 0 0 20px rgba(223, 185, 101, 0.4); }

    /* --- PHẦN TIỆN ÍCH (AMENITIES) --- */
    .amenities-section { max-width: 1200px; margin: 100px auto 0; padding: 0 20px; opacity: 0; animation: slideUpFade 0.8s ease-out 0.6s forwards; }
    .amenities-header { text-align: center; margin-bottom: 50px; }
    .amenities-header h2 { font-family: 'Playfair Display', serif; font-size: 36px; color: #fff; margin-bottom: 15px; }
    .amenities-header p { color: #94a3b8; font-size: 15px; max-width: 600px; margin: 0 auto; line-height: 1.7; }
    
    .amenities-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
    .amenity-card { 
        background: rgba(255, 255, 255, 0.02); border-radius: 16px; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.05); 
        transition: 0.4s ease; cursor: pointer;
    }
    .amenity-card:hover { transform: translateY(-10px); border-color: rgba(223, 185, 101, 0.3); box-shadow: 0 15px 30px rgba(0,0,0,0.3); }
    .amenity-img-wrapper { height: 220px; overflow: hidden; position: relative; }
    .amenity-img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: 0.7s ease; }
    .amenity-card:hover .amenity-img-wrapper img { transform: scale(1.08); }
    .amenity-content { padding: 30px 25px; text-align: center; }
    .amenity-content h4 { font-family: 'Playfair Display', serif; font-size: 20px; color: #fff; margin-bottom: 10px; }
    .amenity-content p { color: #94a3b8; font-size: 14px; line-height: 1.6; }

    .mini-footer { text-align: center; padding: 30px 0; font-size: 11px; color: #64748b; letter-spacing: 1.5px; border-top: 1px solid rgba(255,255,255,0.05); margin-top: 80px; }

    @media (max-width: 992px) { 
        .contact-container { grid-template-columns: 1fr; } 
        .contact-info-card, .contact-form-wrapper { padding: 40px 30px; }
        .amenities-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        .form-row { grid-template-columns: 1fr; }
        .amenities-grid { grid-template-columns: 1fr; }
    }
";
include "includes/header.php";
?>

    <div class="page-header header-contact">
        <div class="header-subtitle">Kết nối với chúng tôi</div>
        <h1>Liên Hệ & Hỗ Trợ</h1>
    </div>

    <section class="contact-section">
        <div class="contact-container">
            
            <div class="contact-info-card">
                <h2>Hãy Để Chúng Tôi Phục Vụ Bạn</h2>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="info-text">
                        <h4>Địa Chỉ</h4>
                        <p>Masteri West Heights, Vinhomes Smart City,<br>Tây Mỗ, Nam Từ Liêm, Hà Nội, Việt Nam</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                    <div class="info-text">
                        <h4>Điện Thoại</h4>
                        <p>+84 (0) 24 3888 8888<br>+84 (0) 905 123 456</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div class="info-text">
                        <h4>Email</h4>
                        <p>info@moonstonehotel.com<br>reservations@moonstonehotel.com</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-clock"></i></div>
                    <div class="info-text">
                        <h4>Giờ Làm Việc</h4>
                        <p>Lễ tân phục vụ: 24/7<br>Văn phòng: 08:00 - 18:00</p>
                    </div>
                </div>
            </div>

            <div class="contact-form-wrapper">
                <form class="contact-form" action="#" method="POST">
                    <h3>Gửi Tin Nhắn</h3>
                    <div class="form-row">
                        <div class="form-input-group">
                            <label>Họ Tên</label>
                            <input type="text" class="form-field" placeholder="Nguyễn Văn A" required>
                        </div>
                        <div class="form-input-group">
                            <label>Email</label>
                            <input type="email" class="form-field" placeholder="email@example.com" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-input-group">
                            <label>Số Điện Thoại</label>
                            <input type="tel" class="form-field" placeholder="0905 XXX XXX">
                        </div>
                        <div class="form-input-group">
                            <label>Chủ Đề</label>
                            <select class="form-field">
                                <option>Đặt phòng & Giá cả</option>
                                <option>Tổ chức sự kiện</option>
                                <option>Góp ý dịch vụ</option>
                                <option>Khác</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-input-group">
                        <label>Lời Nhắn</label>
                        <textarea class="form-field" style="height: 120px; resize: none;" placeholder="Chúng tôi có thể giúp gì cho bạn?"></textarea>
                    </div>
                    <button type="submit" class="btn-submit">Gửi Tin Nhắn Ngay</button>
                </form>
            </div>
            
        </div>

        <div class="amenities-section">
            <div class="amenities-header">
                <div class="header-subtitle">Tinh Hoa Tiện Ích</div>
                <h2>Tiện Ích Đặc Quyền</h2>
                <p>Khám phá không gian sống thượng lưu tại Moonstone, nơi mọi tiện nghi được thiết kế dành riêng cho cộng đồng tinh hoa.</p>
            </div>
            
            <div class="amenities-grid">
                <div class="amenity-card">
                    <div class="amenity-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?q=80&w=800" alt="Bể Bơi Vô Cực">
                    </div>
                    <div class="amenity-content">
                        <h4>Bể Bơi Vô Cực</h4>
                        <p>Tầm nhìn panorama tuyệt mỹ, nơi thư giãn tuyệt đối giữa tầng không.</p>
                    </div>
                </div>

                <div class="amenity-card">
                    <div class="amenity-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?q=80&w=800" alt="Vườn Thượng Uyển">
                    </div>
                    <div class="amenity-content">
                        <h4>Vườn Thượng Uyển</h4>
                        <p>Không gian xanh mát, tĩnh lặng dành riêng cho những bước chân thư thái.</p>
                    </div>
                </div>

                <div class="amenity-card">
                    <div class="amenity-img-wrapper">
                        <img src="https://i.pinimg.com/736x/62/dd/f3/62ddf3a9ffb4ef11ca9b5155a53e0fea.jpg" alt="Lounge Thượng Lưu">
                    </div>
                    <div class="amenity-content">
                        <h4>Lounge Thượng Lưu</h4>
                        <p>Nơi kết nối cộng đồng tinh hoa trong không gian sang trọng đẳng cấp.</p>
                    </div>
                </div>
            </div>
        </div>
        
    </section>

<?php include "includes/footer.php"; ?>