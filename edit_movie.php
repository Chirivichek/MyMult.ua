<?php
session_start();
// 1. ЗАХИСТ СТОРІНКИ
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    die("<h2 style='color:red; text-align:center;'>Помилка доступу. Тільки для адміністраторів.</h2>");
}

require_once 'includes/db.php'; 

// 2. ОБРОБКА ЗБЕРЕЖЕННЯ ЗМІН
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $year = (int)$_POST['year'];
    $genre = mysqli_real_escape_string($conn, $_POST['genre']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $rating = (int)($_POST['rating'] ?? 5);
    $actors = mysqli_real_escape_string($conn, $_POST['actors'] ?? '');
    
    // Отримуємо текстове посилання на YouTube
    $video_link = mysqli_real_escape_string($conn, $_POST['video'] ?? '');

    // Обробка постера
    $poster_path = mysqli_real_escape_string($conn, $_POST['old_poster'] ?? '');
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $poster_name = time() . "_poster_" . basename($_FILES['poster']['name']);
        $relative_poster = "uploads/posters/" . $poster_name; 
        $absolute_poster = __DIR__ . "/" . $relative_poster;
        if (move_uploaded_file($_FILES['poster']['tmp_name'], $absolute_poster)) {
            $poster_path = $relative_poster; 
        }
    }

    // Обробка фонового зображення
    $bg_path = mysqli_real_escape_string($conn, $_POST['old_background'] ?? '');
    if (isset($_FILES['background']) && $_FILES['background']['error'] == 0) {
        $bg_name = time() . "_bg_" . basename($_FILES['background']['name']);
        $relative_bg = "uploads/posters/" . $bg_name; 
        $absolute_bg = __DIR__ . "/" . $relative_bg;
        if (move_uploaded_file($_FILES['background']['tmp_name'], $absolute_bg)) {
            $bg_path = $relative_bg; 
        }
    }

    // Оновлюємо рядок у базі даних
    $sql_update = "UPDATE movies SET 
                    title='$title', 
                    year=$year, 
                    genre='$genre', 
                    description='$description', 
                    rating='$rating', 
                    actors='$actors', 
                    poster='$poster_path', 
                    background='$bg_path', 
                    video='$video_link' 
                   WHERE id=$id";
                   
    mysqli_query($conn, $sql_update);

    mysqli_close($conn);
    header("Location: index.php");
    exit();
}

// 3. ОТРИМАННЯ ДАНИХ ДЛЯ ФОРМИ
$movie = null;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sql = "SELECT * FROM movies WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    $movie = mysqli_fetch_assoc($result);
}

if (!$movie) {
    die("Фільм не знайдено.");
}

$page_title = "Редагування: " . $movie['title'];
require_once 'includes/header.php';
?>

<style>
    .edit-form label {
        display: block; /* Змушує підпис бути на окремому рядку */
        font-weight: bold;
        margin-top: 15px;
        margin-bottom: 5px;
        color: #2e7d32;
    }
    .edit-form input[type="file"] {
        margin-bottom: 15px;
        display: block;
    }
</style>

<div class="edit-form" style="max-width: 800px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.1);">
    <h2 style="border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0;">🎬 Редагувати твір: <?= htmlspecialchars($movie['title']) ?></h2>
    
    <form method="POST" action="edit_movie.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $movie['id'] ?>">
        
        <input type="hidden" name="old_poster" value="<?= htmlspecialchars($movie['poster'] ?? '') ?>">
        <input type="hidden" name="old_background" value="<?= htmlspecialchars($movie['background'] ?? '') ?>">
        
        <label>Назва твору:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($movie['title']) ?>" required>
        
        <label>Рік випуску:</label>
        <input type="number" name="year" value="<?= htmlspecialchars($movie['year']) ?>" required>
        
        <label>Жанр:</label>
        <select name="genre">
            <option <?= ($movie['genre'] == 'Бойовик') ? 'selected' : '' ?>>Бойовик</option>
            <option <?= ($movie['genre'] == 'Комедія') ? 'selected' : '' ?>>Комедія</option>
            <option <?= ($movie['genre'] == 'Драма') ? 'selected' : '' ?>>Драма</option>
            <option <?= ($movie['genre'] == 'Жахи') ? 'selected' : '' ?>>Жахи</option>
            <option <?= ($movie['genre'] == 'Фантастика') ? 'selected' : '' ?>>Фантастика</option>
            <option <?= ($movie['genre'] == 'Аніме') ? 'selected' : '' ?>>Аніме</option>
            <option <?= ($movie['genre'] == 'Фентезі') ? 'selected' : '' ?>>Фентезі</option>
            <option <?= ($movie['genre'] == 'Трилер') ? 'selected' : '' ?>>Трилер</option>
            <option <?= ($movie['genre'] == 'Детектив') ? 'selected' : '' ?>>Детектив</option>
        </select>
        
        <label>Актори / Сейю (через кому):</label>
        <input type="text" name="actors" value="<?= htmlspecialchars($movie['actors'] ?? '') ?>" placeholder="Наприклад: Кіріто, Асуна">

        <label>Рейтинг твору (від 1 до 10):</label>
        <input type="number" name="rating" min="1" max="10" value="<?= htmlspecialchars($movie['rating'] ?? 5) ?>">

        <label>Постер фільму (вертикальний):</label>
        <div>
            <img id="posterPreview" 
                 src="<?= !empty($movie['poster']) ? htmlspecialchars($movie['poster']) : '' ?>" 
                 style="max-width: 120px; border-radius: 5px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); <?= empty($movie['poster']) ? 'display: none;' : '' ?>">
        </div>
        <input type="file" name="poster" onchange="previewImage(this, 'posterPreview')">
        
        <label>Фонове зображення сторінки (широке):</label>
        <div>
            <img id="bgPreview" 
                 src="<?= !empty($movie['background']) ? htmlspecialchars($movie['background']) : '' ?>" 
                 style="max-width: 250px; border-radius: 5px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); <?= empty($movie['background']) ? 'display: none;' : '' ?>">
        </div>
        <input type="file" name="background" onchange="previewImage(this, 'bgPreview')">

        <label>Посилання на трейлер (YouTube):</label>
        <input type="text" name="video" value="<?= htmlspecialchars($movie['video'] ?? '') ?>" placeholder="https://www.youtube.com/watch?v=...">

        <label>Опис сюжету:</label>
        <textarea name="description" rows="5"><?= htmlspecialchars($movie['description']) ?></textarea>
        
        <br><br>
        <div style="margin-top: 20px;">
            <input type="submit" value="💾 Зберегти зміни" class="btn-save">
            <a href="index.php" class="btn-cancel">Скасувати</a>
        </div>
    </form>
</div>

<script>
    // Универсальная функция для показа превью ЛЮБОЙ картинки
    function previewImage(input, previewId) {
        let preview = document.getElementById(previewId);

        if (input.files && input.files[0]) {
            let reader = new FileReader();

            reader.onload = function(e) {
                // Подставляем новую картинку и делаем ее видимой
                preview.src = e.target.result;
                preview.style.display = 'block';
            }

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<?php 
// 6. ПІДКЛЮЧАЄМО ПІДВАЛ САЙТУ
require_once 'includes/footer.php'; 
?>