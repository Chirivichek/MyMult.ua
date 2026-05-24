<?php
// 1. ПІДКЛЮЧАЄМО БАЗУ ТА ДИЗАЙН (сесія стартує всередині header.php)
require_once 'includes/db.php';
$page_title = "Головна - Каталог";
require_once 'includes/header.php';

// 2. ЛОГІКА СОРТУВАННЯ ТА ПОШУКУ
$order_by = "id DESC"; // За замовчуванням нові додані твори будуть першими

if (isset($_GET['sort'])) {
    if ($_GET['sort'] === 'year') {
        $order_by = "year DESC"; // Спочатку найновіші за роком
    } elseif ($_GET['sort'] === 'rating') {
        $order_by = "rating DESC"; // Спочатку з найвищим рейтингом (по популярності)
    } elseif ($_GET['sort'] === 'title') {
        $order_by = "title ASC"; // За алфавітом (А-Я)
    }
}

$search_query = "";
$sql = "SELECT * FROM movies";

// Якщо є пошуковий запит
if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $sql .= " WHERE title LIKE '%$search%'";
    $search_query = htmlspecialchars($_GET['search']); // Зберігаємо для виводу на екран
}

$sql .= " ORDER BY $order_by";

// 3. ВИКОНУЄМО ЗАПИТ ДО БД
$result = mysqli_query($conn, $sql);
?>

<main class="main-content" style="padding: 20px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="font-family: monospace, sans-serif; font-size: 20px; font-weight: bold; margin: 0;">
            <?php if (!empty($search_query)): ?>
                🔍 Результати пошуку для: "<?= $search_query ?>"
            <?php else: ?>
                🎬 Актуальний список доданих творів
            <?php endif; ?>
        </h3>
        
        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true): ?>
            <div>
                <a href="add_movie.php" class="btn-save" style="text-decoration:none; margin-right: 10px;">➕ Додати твір</a>
                <a href="logout.php" class="btn-cancel" style="background:#e74c3c; color:white; text-decoration:none;">🏃‍♂️ Вийти</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="sort-bar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; font-family: monospace, sans-serif; font-size: 15px;">
        <div style="display: flex; gap: 25px; font-weight: bold;">
            <a href="#" style="text-decoration: none; text-transform: uppercase; letter-spacing: 1px;">Жанр</a>
            <a href="#" style="text-decoration: none; text-transform: uppercase; letter-spacing: 1px;">Рік</a>
            <a href="#" style="text-decoration: none; text-transform: uppercase; letter-spacing: 1px;">Країна</a>
        </div>
        
        <div style="display: flex; gap: 20px; font-weight: bold;">
            <a href="index.php?sort=rating" style="text-decoration: none;">по популярності</a>
            <a href="index.php?sort=year" style="text-decoration: none;">за роком випуску</a>
            <a href="index.php?sort=title" style="text-decoration: none;">за алфавітом</a>
        </div>
    </div>

    <div class="movies-list-container">
        
        <?php
        if (mysqli_num_rows($result) > 0) {
            // КРУТИМО ЦИКЛ ДЛЯ СТВОРЕННЯ КАРТОЧОК МУЛЬТФІЛЬМІВ
            while ($movie = mysqli_fetch_assoc($result)) {
                ?>
                
                <div class="movie-card">
                    <a href="series.php?id=<?= $movie['id'] ?>" style="text-decoration: none; color: inherit; display: block;">
                        
                        <div class="movie-poster-wrap">
                            <?php if (!empty($movie['poster'])): ?>
                                <img src="<?= htmlspecialchars($movie['poster']) ?>" alt="Постер">
                            <?php else: ?>
                                <div style="padding-top: 130px; text-align: center; color: #777; background: #222; height: 100%; font-weight: bold;">Немає постера</div>
                            <?php endif; ?>
                        </div>
                        
                        <h4><?= htmlspecialchars($movie['title'] ?? 'Невідомо') ?></h4>
                        
                        <div class="movie-card-meta">
                            <?= htmlspecialchars($movie['year'] ?? '-') ?> • <?= htmlspecialchars($movie['genre'] ?? '-') ?>
                        </div>
                        
                    </a>

                    <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true): ?>
                        <div class="admin-actions">
                            <a href="edit_movie.php?id=<?= $movie['id'] ?? '' ?>" class="btn-edit">✏️ Редагувати</a>
                            <a href="delete_movie.php?id=<?= $movie['id'] ?? '' ?>" class="btn-delete" onclick="return confirm('Ви впевнені, що хочете видалити цей твір?')">🗑️ Видалити</a>
                        </div>
                    <?php endif; ?>
                </div>

                <?php
            }
        } else {
            // Повідомлення, якщо нічого не знайдено
            if (!empty($search_query)) {
                echo "<div style='width: 100%; text-align: center; padding: 50px; font-weight: bold; font-family: monospace; color: var(--text-color);'>За вашим запитом нічого не знайдено 😢</div>";
            } else {
                echo "<div style='width: 100%; text-align: center; padding: 50px; font-weight: bold; font-family: monospace; color: var(--text-color);'>База даних порожня. Скористайтеся панеллю адміністратора для додавання перших творів!</div>";
            }
        }
        
        // Закриваємо з'єднання з базою даних
        mysqli_close($conn);
        ?>
        
    </div>
</main>

<?php 
// ПІДКЛЮЧАЄМО ПІДВАЛ САЙТУ
require_once 'includes/footer.php'; 
?>