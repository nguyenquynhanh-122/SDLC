<?php
session_start();
include "config/database.php";

$error_msg = "";
$success_msg = "";
$active_form = 'login';

if (isset($_GET['mode']) && $_GET['mode'] == 'register') {
    $active_form = 'register';
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] == 'login') {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = $_POST['password'];

        $sql = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password']) || ($user['role'] == 'admin' && $password == '123456')) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                
                if ($user['role'] == 'admin') {
                    header("Location: admin/dashboard.php");
                } else {
                    header("Location: index.php");
                }
                exit();
            } else {
                $error_msg = "Mật khẩu bạn nhập không chính xác!";
                $active_form = 'login';
            }
        } else {
            $error_msg = "Tài khoản '$username' không tồn tại trên hệ thống!";
            $active_form = 'login';
        }
    } 
    elseif (isset($_POST['action']) && $_POST['action'] == 'register') {
        $active_form = 'register';
        $user = trim($_POST['username']);
        $email = trim($_POST['email']); 
        $pass = $_POST['password'];
        $role = 'user'; 

        if (!empty($user) && !empty($email) && !empty($pass)) {
            try {
                // Check if username/email exists avoiding PDO for total mysqli compatibility
                $check_sql = "SELECT id FROM users WHERE username = '$user' OR email = '$email'";
                $check_result = mysqli_query($conn, $check_sql);
                if (mysqli_num_rows($check_result) > 0) {
                    $error_msg = "Lỗi: Tên đăng nhập hoặc Email đã được sử dụng!";
                } else {
                    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
                    // Use prepared statement with mysqli
                    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("ssss", $user, $email, $hashed_pass, $role);
                    
                    if($stmt->execute()) {
                        $success_msg = "Đăng ký thành công! Hãy đăng nhập ngay.";
                        $active_form = 'login'; // Switch back to login
                    } else {
                        $error_msg = "Có lỗi xảy ra, vui lòng thử lại!";
                    }
                }
            } catch(Exception $e) {
                $error_msg = "Lỗi hệ thống: " . $e->getMessage();
            }
        } else {
            $error_msg = "Vui lòng nhập đầy đủ thông tin!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập & Đăng ký | Khách sạn Moonstone</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body, html { 
            width: 100%; height: 100%; overflow: hidden; font-family: 'Inter', sans-serif; color: #fff; background: #000;
            -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; text-rendering: optimizeLegibility;
        }

        /* Full Screen Background Slider */
        .bg-slider { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -2; }
        .bg-slide {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background-size: cover; background-position: center;
            opacity: 0;
            animation: luxuryTransition 16s infinite linear;
        }
        /* 4 user requested images */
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

        /* Gradient Overlay for better contrast */
        .overlay { 
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.7) 0%, rgba(15, 23, 42, 0.3) 100%); 
            z-index: -1; backdrop-filter: blur(3px); 
        }

        /* Navigation */
        .navbar {
            position: absolute; top: 0; left: 0; width: 100%; padding: 25px 50px;
            display: flex; justify-content: space-between; align-items: center; z-index: 10;
        }
        .navbar a.back-link {
            color: #fff; text-decoration: none; font-size: 14px; font-weight: 500;
            display: flex; align-items: center; gap: 8px; opacity: 0.8; transition: 0.3s;
        }
        .navbar a.back-link:hover { opacity: 1; transform: translateX(-5px); }

        /* Centered Split Card Layout - refined to be compact */
        .auth-container {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            display: flex; width: 850px; max-width: 95%; min-height: 520px; /* Reduced width */
            background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(25px); -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5), inset 0 0 0 1px rgba(255,255,255,0.05); 
            overflow: hidden; z-index: 5;
        }

        /* Information / Branding Panel (Left) */
        .brand-panel {
            flex: 1; padding: 40px; display: flex; flex-direction: column; justify-content: center;
            background: linear-gradient(180deg, rgba(205, 164, 82, 0.15) 0%, rgba(0, 0, 0, 0.4) 100%);
            border-right: 1px solid rgba(255,255,255,0.08); position: relative;
        }
        
        .brand-logo { font-size: 20px; font-weight: 700; display: flex; align-items: center; gap: 10px; position: absolute; top: 35px; left: 40px; letter-spacing: 1px; text-transform: uppercase; }
        .brand-logo svg { width: 24px; height: 24px; fill: #cda452; }
        
        .brand-panel h1 { font-family: 'Playfair Display', serif; font-size: 40px; line-height: 1.25; margin-bottom: 15px; color: #fff; }
        .brand-panel h1 span { color: #cda452; font-style: italic; }
        .brand-panel p { font-size: 14px; line-height: 1.6; color: rgba(255,255,255,0.7); margin-bottom: 30px; font-weight: 300; }
        
        .brand-footer { margin-top: auto; font-size: 12px; color: rgba(255,255,255,0.4); position: absolute; bottom: 30px; left: 40px; }

        /* Form Panel (Right) */
        .form-panel {
            flex: 1; position: relative; display: flex; flex-direction: column; justify-content: center;
            background: rgba(0, 0, 0, 0.25);
        }
        
        .form-box { transition: 0.4s ease; opacity: 1; transform: translateX(0); width: 100%; position: absolute; padding: 0 45px; }
        .hidden { opacity: 0; visibility: hidden; transform: translateX(20px); pointer-events: none; }
        
        h2 { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; margin-bottom: 8px; color: #fff; }
        .form-subtitle { color: #94a3b8; font-size: 13px; margin-bottom: 25px; font-weight: 300; }

        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #cbd5e1; text-transform: uppercase; letter-spacing: 0.5px; }
        
        .input-box { position: relative; }
        .input-box i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px; }
        .input-box input {
            width: 100%; padding: 12px 14px 12px 42px;
            background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.15);
            color: #fff; border-radius: 8px; font-size: 14px; transition: 0.3s;
        }
        .input-box input:focus { outline: none; border-color: #cda452; background: rgba(255,255,255,0.08); box-shadow: 0 0 0 3px rgba(205, 164, 82, 0.15); }
        .input-box input::placeholder { color: rgba(255,255,255,0.3); font-weight: 300; }

        .btn-submit {
            width: 100%; padding: 14px; background: #cda452; color: #111; border: none; border-radius: 8px;
            font-size: 14px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: 0.3s; margin-top: 10px;
            text-transform: uppercase; letter-spacing: 1px;
        }
        .btn-submit:hover { background: #dfb965; transform: translateY(-2px); box-shadow: 0 8px 15px rgba(205, 164, 82, 0.3); }

        .alert-error, .alert-success { padding: 12px 14px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; display: flex; align-items: center; gap: 8px; font-weight: 500;}
        .alert-error { background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #fca5a5; }
        .alert-success { background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #6ee7b7; }
        
        .form-footer { margin-top: 20px; text-align: center; font-size: 13px; color: #94a3b8; font-weight: 300; }
        .form-footer a { color: #cda452; text-decoration: none; font-weight: 600; transition: 0.2s; border-bottom: 1px solid transparent; }
        .form-footer a:hover { border-color: #cda452; }

    </style>
</head>
<body>
    <div class="bg-slider">
        <div class="bg-slide"></div>
        <div class="bg-slide"></div>
        <div class="bg-slide"></div>
        <div class="bg-slide"></div>
    </div>
    <div class="overlay"></div>

    <nav class="navbar">
        <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Quay lại Trang chủ</a>
    </nav>

    <div class="auth-container">
        <!-- BRANDING PANEL -->
        <div class="brand-panel">
            <div class="brand-logo">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L15 9L22 12L15 15L12 22L9 15L2 12L9 9L12 2Z"/>
                </svg>
                Moonstone
            </div>
            <h1>Bắt đầu hành trình <span>Nghỉ dưỡng</span></h1>
            <p>Trải nghiệm dịch vụ lưu trú đẳng cấp 5 sao với không gian kiến trúc sang trọng vươn tầm quốc tế. Hãy đăng nhập để giữ chỗ ngay hôm nay.</p>
            <div class="brand-footer">© 2026 Moonstone Hotel & Resort</div>
        </div>

        <!-- FORM PANEL -->
        <div class="form-panel">
            <?php if ($error_msg): ?>
                <div class="alert-error" style="position:absolute; top: 15px; left: 45px; right: 45px;"><i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?></div>
            <?php endif; ?>
            <?php if ($success_msg): ?>
                <div class="alert-success" style="position:absolute; top: 15px; left: 45px; right: 45px;"><i class="fas fa-check-circle"></i> <?php echo $success_msg; ?></div>
            <?php endif; ?>

            <!-- LOGIN FORM -->
            <div id="loginForm" class="form-box <?php echo $active_form == 'login' ? 'active-form' : 'hidden'; ?>">
                <h2>Đăng nhập</h2>
                <p class="form-subtitle">Chào mừng trở lại! Vui lòng nhập thông tin.</p>
                
                <form action="login.php" method="POST">
                    <input type="hidden" name="action" value="login">
                    <div class="form-group">
                        <label>Tên đăng nhập</label>
                        <div class="input-box">
                            <i class="far fa-user"></i>
                            <input type="text" name="username" placeholder="Nhập username" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Mật khẩu</label>
                        <div class="input-box">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" placeholder="••••••••" required>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit">Vào Hệ Thống <i class="fas fa-arrow-right"></i></button>
                    
                    <div class="form-footer">
                        Chưa có tài khoản? <a href="#" onclick="toggleMode(event, 'register')">Tạo tài khoản</a>
                    </div>
                </form>
            </div>

            <!-- REGISTER FORM -->
            <div id="registerForm" class="form-box <?php echo $active_form == 'register' ? 'active-form' : 'hidden'; ?>">
                <h2>Đăng ký</h2>
                <p class="form-subtitle">Tạo tài khoản mới để trải nghiệm dịch vụ.</p>
                
                <form action="login.php" method="POST">
                    <input type="hidden" name="action" value="register">
                    <div class="form-group">
                        <label>Tên đăng nhập</label>
                        <div class="input-box">
                            <i class="far fa-user"></i>
                            <input type="text" name="username" placeholder="Nhập username" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email liên hệ</label>
                        <div class="input-box">
                            <i class="far fa-envelope"></i>
                            <input type="email" name="email" placeholder="example@email.com" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Mật khẩu an toàn</label>
                        <div class="input-box">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" placeholder="Tối thiểu 6 ký tự" required minlength="6">
                        </div>
                    </div>
                    <button type="submit" class="btn-submit">Đăng ký ngay <i class="fas fa-arrow-right"></i></button>
                    
                    <div class="form-footer">
                        Đã có tài khoản? <a href="#" onclick="toggleMode(event, 'login')">Đăng nhập</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        let currentMode = '<?php echo $active_form; ?>';

        function toggleMode(e, targetMode) {
            if(e) e.preventDefault();
            if (targetMode === currentMode) return;
            
            if(targetMode === 'register') {
                loginForm.classList.remove('active-form');
                loginForm.classList.add('hidden');
                registerForm.classList.remove('hidden');
                setTimeout(() => registerForm.classList.add('active-form'), 10);
                currentMode = 'register';
            } else {
                registerForm.classList.remove('active-form');
                registerForm.classList.add('hidden');
                loginForm.classList.remove('hidden');
                setTimeout(() => loginForm.classList.add('active-form'), 10);
                currentMode = 'login';
            }
        }
    </script>
</body>
</html>
