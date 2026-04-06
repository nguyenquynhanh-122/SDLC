<?php
$page_title = "Tiêu chuẩn 5 sao quốc tế";
$active_page = "home";
$body_class = "home-page";
$nav_class = "navbar-transparent";
$extra_styles = "
    body.home-page { width: 100%; height: 100%; overflow: hidden; color: #fff; background: #000; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; text-rendering: optimizeLegibility; }
    
    /* Ép trong suốt hoàn toàn, xóa mọi hiệu ứng mờ, viền và bóng đổ */
    .navbar, .navbar-transparent { 
        padding: 30px 60px; 
        background: transparent !important;
        background-color: transparent !important;
        backdrop-filter: none !important; 
        -webkit-backdrop-filter: none !important;
        filter: none !important;
        box-shadow: none !important;
        border: none !important;
    }

    /* Triệt tiêu luôn hiệu ứng nếu nó nằm ở thẻ ::before hoặc ::after trong header.php */
    .navbar::before, .navbar::after,
    .navbar-transparent::before, .navbar-transparent::after {
        display: none !important;
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
    }
    
    .nav-links { position: absolute; left: 50%; transform: translateX(-50%); display: flex; gap: 35px; align-items: center; }
    .nav-links a { color: #fff; text-decoration: none; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; transition: 0.3s; opacity: 0.8; position: relative; padding-bottom: 8px; }
    .nav-links a:hover, .nav-links a.active { opacity: 1; color: var(--primary) !important; }
    .nav-links a::after { content: ''; position: absolute; bottom: 0; left: 0; width: 0; height: 2px; background: var(--primary); transition: 0.3s; }
    .nav-links a:hover::after, .nav-links a.active::after { width: 100%; }
    .bg-slider-container { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 0; overflow: hidden; background: #111; }
    .bg-slide { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-size: cover; background-position: center; opacity: 0; animation: luxuryTransition 16s infinite linear; }
    .bg-slide:nth-child(1) { background-image: url('https://danang.plus/wp-content/uploads/2021/06/chup-anh-khach-san-da-nang.jpg'); animation-delay: 0s; }
    .bg-slide:nth-child(2) { background-image: url('https://onetouchmedia.vn/wp-content/uploads/2020/03/Ch%E1%BB%A5p-%E1%BA%A3nh-resort-ch%E1%BB%A5p-%E1%BA%A3nh-nh%C3%A0-h%C3%A0ng-ch%E1%BB%A5p-%E1%BA%A3nh-kh%C3%A1ch-s%E1%BA%A1n-36-copy.jpg'); animation-delay: 4s; }
    .bg-slide:nth-child(3) { background-image: url('https://cdn.vietnambiz.vn/2020/2/24/resort-15825354569571980487645.jpg'); animation-delay: 8s; }
    .bg-slide:nth-child(4) { background-image: url('https://cdn.vntrip.vn/cam-nang/wp-content/uploads/2020/09/nhung-trai-nghiem-chi-co-o-khach-san-5-sao-1.jpg'); animation-delay: 12s; }
    @keyframes luxuryTransition { 
        0% { opacity: 0; transform: scale(1); }
        6% { opacity: 1; transform: scale(1.01); }
        25% { opacity: 1; transform: scale(1.04); }
        31% { opacity: 0; transform: scale(1.05); }
        100% { opacity: 0; transform: scale(1.05); }
    }
    .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(180deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0.1) 40%, rgba(0, 0, 0, 0.7) 100%); z-index: 1; pointer-events: none; }
    .hero-content { position: absolute; top: 46%; left: 50%; transform: translate(-50%, -50%); text-align: center; max-width: 760px; z-index: 5; width: 100%; }
    .hero-content h1 { font-family: 'Playfair Display', serif; font-size: 48px; line-height: 1.25; margin-bottom: 20px; text-shadow: 0 4px 15px rgba(0, 0, 0, 0.6); letter-spacing: 0.5px; }
    .hero-content p.desc { font-size: 14px; line-height: 1.7; margin-bottom: 35px; font-weight: 300; text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5); color: rgba(255, 255, 255, 0.9); padding: 0 70px; }
    .btn-discover { display: inline-flex; align-items: center; gap: 10px; padding: 14px 38px; background: var(--primary); color: #111; text-decoration: none; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; transition: 0.3s; border-radius: 4px; border: none; cursor: pointer; }
    .btn-discover:hover { background: #e8c170; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3); }
    .booking-bar { position: absolute; bottom: 55px; left: 50%; transform: translateX(-50%); width: 1000px; max-width: 95%; z-index: 10; background: rgba(255, 255, 255, 0.98); border-radius: 30px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1); display: flex; align-items: center; justify-content: space-between; padding: 5px 5px 5px 25px; height: 58px; }
    .booking-item { display: flex; flex-direction: column; justify-content: center; gap: 2px; flex: 1; position: relative; padding-right: 15px; }
    .booking-item:not(:last-of-type)::after { content: ''; position: absolute; right: 0; top: 50%; transform: translateY(-50%); width: 1px; height: 24px; background: #e2e8f0; }
    .b-label { font-size: 8px; font-weight: 700; color: #888; text-transform: uppercase; letter-spacing: 1px; display: flex; align-items: center; gap: 4px; margin-bottom: 0px; }
    .b-label i { color: var(--primary); font-size: 10px; }
    .search-btn { height: 48px; width: 140px; border-radius: 24px; background: var(--primary); color: #fff; border: none; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; transition: 0.3s; flex-shrink: 0; margin-left: 10px; box-shadow: 0 6px 12px rgba(205, 164, 82, 0.2); }
    .search-btn:hover { background: #dfb965; transform: translateY(-2px); box-shadow: 0 10px 18px rgba(205, 164, 82, 0.3); }
";
include "includes/header.php";
?>

    <div class="bg-slider-container">
        <div class="bg-slide"></div>
        <div class="bg-slide"></div>
        <div class="bg-slide"></div>
        <div class="bg-slide"></div>
    </div>
    <div class="overlay"></div>

    <div class="hero-content">
        <div class="subtitle">Tiêu chuẩn 5 sao quốc tế</div>
        <h1>Khám phá Kì nghỉ dưỡng<br>Đẳng cấp</h1>
        <p class="desc">Đánh thức mọi giác quan tại Moonstone. Khách sạn sang trọng mang đến cho bạn không gian tĩnh lặng, tiện nghi hoàn hảo và dịch vụ chuẩn mực ngay sát bờ biển thanh bình.</p>
        <a href="search.php" class="btn-discover">Khám Phá Ngay</a>
    </div>

    <form class="booking-bar" action="search.php" method="GET">
        <div class="booking-item">
            <span class="b-label">Loại phòng</span>
            <select name="type" style="border:none; appearance:none; font-family:'Playfair Display',serif; font-size:14px; font-weight:600; color:#01122b; background:transparent; width:100%; outline:none; cursor:pointer;">
                <option value="all">Tất cả phòng</option>
                <option value="Standard">Standard</option>
                <option value="Superior">Superior</option>
                <option value="Deluxe">Deluxe</option>
                <option value="Suite">Suite</option>
                <option value="Presidential">Presidential</option>
            </select>
        </div>
        <div class="booking-item">
            <span class="b-label"><i class="far fa-calendar-alt"></i> Nhận phòng</span>
            <input type="date" name="checkin" value="<?php echo date('Y-m-d'); ?>" style="border:none; font-family:'Playfair Display',serif; font-size:14px; font-weight:600; color:#01122b; background:transparent; width:100%; outline:none; cursor:pointer;" required>
        </div>
        <div class="booking-item">
            <span class="b-label"><i class="far fa-calendar-alt"></i> Trả phòng</span>
            <input type="date" name="checkout" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" style="border:none; font-family:'Playfair Display',serif; font-size:14px; font-weight:600; color:#01122b; background:transparent; width:100%; outline:none; cursor:pointer;" required>
        </div>
        <button type="submit" class="search-btn">Tìm Phòng <i class="fas fa-search"></i></button>
    </form>
<?php include "includes/footer.php"; ?>


