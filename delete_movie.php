<?php

// 1. СТАРТУЄМО СЕСІЮ ТА ПЕРЕВІРЯЄМО ПРАВА
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    die("Помилка доступу. Тільки для адміністраторів.");
}

require_once 'includes/db.php';

// Отримуємо ID фільму з URL (наприклад, delete_movie.php?id=5)
$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    // 1. Спочатку дістаємо шляхи до файлів, щоб видалити їх з сервера
    $sql_files = "SELECT poster, video FROM movies WHERE id = $id";
    $result = mysqli_query($conn, $sql_files);
    
    if ($row = mysqli_fetch_assoc($result)) {
        // Якщо файл існує фізично на сервері - видаляємо його (функція unlink)
        if (!empty($row['poster']) && file_exists($row['poster'])) {
            unlink($row['poster']);
        }
        if (!empty($row['video']) && file_exists($row['video'])) {
            unlink($row['video']);
        }
    }

    // 2. Тепер видаляємо сам запис з бази даних
    $sql_delete = "DELETE FROM movies WHERE id = $id";
    mysqli_query($conn, $sql_delete);
}

mysqli_close($conn);

// Повертаємо користувача назад на сторінку зі списком (змініть 'index.php' на вашу головну сторінку, якщо треба)
header("Location: index.php");
exit;
?>