<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . " | Moonstone Luxury" : "Moonstone | Hotel & Resort"; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style2.css">
    <style>
        <?php echo $extra_styles ?? ''; ?>
    </style>
</head>
<body class="<?php echo $body_class ?? ''; ?>">
    <nav class="navbar <?php echo $nav_class ?? ''; ?>">
        <a href="index.php" class="logo">
            <i class="fas fa-star"></i>
            Moonstone
        </a>
        <div class="nav-links">
            <a href="index.php" class="<?php echo $active_page == 'home' ? 'active' : ''; ?>">Home</a>
            <a href="search.php" class="<?php echo $active_page == 'search' ? 'active' : ''; ?>">Rooms & Suites</a>
            <a href="introduction.php" class="<?php echo $active_page == 'intro' ? 'active' : ''; ?>">Introduction</a>
            <a href="contact.php" class="<?php echo $active_page == 'contact' ? 'active' : ''; ?>">Contact</a>
        </div>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="profile.php" class="user-nav logged-in">
                <?php echo htmlspecialchars($_SESSION['username']); ?> <i class="far fa-user-circle"></i>
            </a>
        <?php else: ?>
            <a href="login.php" class="user-nav">
                Login <i class="far fa-user"></i>
            </a>
        <?php endif; ?>
    </nav>
