<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Розумна перевірка: чи знаходимося ми на сторінці фільму?
$is_series = basename($_SERVER['PHP_SELF']) == 'series.php';
$body_class = $is_series ? 'page-series' : 'page-home';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title><?= $page_title ?? 'MyMult' ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="<?= $body_class ?>">

    <header class="top-header">
        <div class="nav-bar-container">

            <div class="nav-left-zone">
                <a href="index.php" class="logo-text">MyMult</a>
                <a href="info.php">Про мультфільми</a>
                <a href="browser.php">Міні-браузер</a>
            </div>

            <div class="nav-search-zone">
                <form action="index.php" method="GET" style="margin: 0; padding: 0; width: 100%;">
                    <input type="text" name="search" placeholder="Пошук" class="header-search-input" 
                           value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                </form>
            </div>

            <button id="theme-toggle" class="theme-btn">🌓 Тема</button>

            <div class="nav-right-zone">
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true): ?>
                    <a href="logout.php" class="logout-btn">Вихід (admin)</a>
                <?php else: ?>
                    <a href="login.php">Вхід</a>
                <?php endif; ?>
            </div>

        </div>
    </header>

    <div class="wrapper">