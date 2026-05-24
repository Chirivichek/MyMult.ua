<?php
session_start();

// Якщо ти вже залогінений, ця сторінка тобі не потрібна - повертаємо на головну
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
    header("Location: index.php");
    exit();
}

// Задаємо заголовок для вкладки
$page_title = "Вхід для адміністратора";


?>
<!Doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title><?= isset($page_title) ? $page_title : 'Каталог Мультфільмів' ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

    <div class="login-box">
        <h2>🔒 Авторизація</h2>
        
        <form action="auth.php" method="POST">
            <input type="text" name="login" placeholder="Логін (admin)" required>
            <input type="password" name="password" placeholder="Пароль" required>
            
            <input type="submit" value="Увійти" class="btn-login">
        </form>
        
        <a href="index.php" class="back-link">⬅ Повернутися на сайт</a>
    </div>

    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #f0f2f5; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
    <style>
