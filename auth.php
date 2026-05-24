<?php
session_start();

// 1. ПІДКЛЮЧЕННЯ ДО БАЗИ 
require_once 'includes/db.php';

// Перевіряємо, чи прийшли дані з форми login.php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Очищаємо дані від зайвих символів для безпеки
    $login = mysqli_real_escape_string($conn, $_POST['login']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Шукаємо користувача в таблиці users
    $sql = "SELECT * FROM users WHERE login='$login' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    // Якщо такий користувач є
    if (mysqli_num_rows($result) > 0) {
        
        // Записуємо в сесію, що ми - адмін
        $_SESSION['is_admin'] = true;
        $_SESSION['user_login'] = $login;
        
        // Переспрямовуємо на головну сторінку індивідуального проєкту!
        header("Location: index.php");
        exit();
        
    } else {
        // 2. ЯКЩО ПОМИЛКА - ТІЛЬКИ ТОДІ МАЛЮЄМО ДИЗАЙН
        $page_title = "Помилка входу";
        require_once 'includes/header.php';
        ?>
        <div style='text-align:center; margin: 100px auto;'>
            <h2 style='color:red;'>Невірний логін або пароль!</h2>
            <br>
            <a href='login.php' class='btn-cancel'>Спробувати ще раз</a>
        </div>

        <?php
        require_once 'includes/footer.php';
    }
}
?>