<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php echo "$pageTitle"; ?></title>
        <meta name="description" content="<?php echo "$pageDesc"; ?>">
        <meta name="robots" content="noindex,nofollow">
        <!-- Custom Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
        <!--icons-->
        <script src="https://kit.fontawesome.com/606034532a.js" crossorigin="anonymous"></script>
        <!-- CSS -->
        <link rel="stylesheet" href="./css/style.css">
    </head>
    <body>
        <header>
        <div class="desktop-header">
            <!-- logo container -->
            <a class="dsk-logo-container" href="./index.php" >
                <img class="desktop-logo" src="./img/reclaim_logo_with_text.png" alt="reclaim logo icon">
            </a>
            <!-- desktop nav -->
            <nav class="desktop-nav">
                <?php if (empty($_SESSION['admin_id'])): ?>
                <menu>
                    <li><a href="./index.php">Home</a></li>
                    <li><a href="./found_items.php">Found</a></li>
                    <li><a href="./report_lost.php">Lost</a></li>
                    <li><a href="./about.php">About</a></li>
                    <li><a href="./contact.php">Contact</a></li>
                </menu>
                <?php endif; ?>
            </nav>
            <!-- if logged in update header buttons to show logout/console otherwise show login/register -->
            <div class="desktop-auth">
                <?php if (!empty($_SESSION['admin_id'])): ?>
                    <a href="./admin_console.php" class="login-btn btn">Admin Console</a>
                    <a href="./logout.php" class="login-btn hero-btn-2 btn">Logout</a>
                <?php else: ?>
                    <a href="./login.php" class="login-btn btn">Admin Login</a>
                    <a href="./register.php" class="login-btn hero-btn-2 btn">Register</a>
                <?php endif; ?>
            </div>
        </div>
        <!-- mobile header -->
        <div class="mobile-header">
            <a href="./index.php" class="mobile-logo">
                <img src="./img/reclaim_logo_with_text.png" alt="Reclaim logo">
            </a>
            <button class="hamburger">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
        <!-- dropdown menu -->
        <nav class="mobile-nav">
            <menu>
                <li><a href="./index.php">Home</a></li>
                <li><a href="./found_items.php">Found</a></li>
                <li><a href="./report_lost.php">Lost</a></li>
                <li><a href="./about.php">About</a></li>
                <li><a href="./contact.php">Contact</a></li>
                <?php if (!empty($_SESSION['admin_id'])): ?>
                    <li><a href="./admin_console.php">Admin Console</a></li>
                    <li><a href="./logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="./login.php">Admin Login</a></li>
                    <li><a href="./register.php">Register</a></li>
                <?php endif; ?>
            </menu>
        </nav>
    </header>
    <main>