<?php
// 1. ПІДКЛЮЧАЄМО БАЗУ ДАНИХ
require_once 'includes/db.php';

// 2. ОТРИМУЄМО ID З АДРЕСНОЇ РЯДКА
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    die("<h2 style='text-align:center; padding: 50px; color: var(--text-color);'>Помилка: Невірний ID фільму.</h2>");
}

// 3. ШУКАЄМО ЦЕЙ ФІЛЬМ У БАЗІ ДАНИХ
$sql = "SELECT * FROM movies WHERE id = $id";
$result = mysqli_query($conn, $sql);
$movie = mysqli_fetch_assoc($result);

if (!$movie) {
    die("<h2 style='text-align:center; padding: 50px; color: var(--text-color);'>На жаль, такий твір не знайдено.</h2>");
}

// Вибір фону
$bg_image = !empty($movie['background']) ? $movie['background'] : $movie['poster'];

// 4. ПІДКЛЮЧАЄМО ШАПКУ
$page_title = htmlspecialchars($movie['title']);
require_once 'includes/header.php';
?>

<div class="movie-hero-bg" style="background-image: url('<?= htmlspecialchars($bg_image) ?>');"></div>

<main class="movie-details-page">

    <a href="index.php" class="back-link">⬅ Повернутися до каталогу</a>

    <div class="movie-content-flex">
        
        <div class="movie-poster-box">
            <?php if (!empty($movie['poster'])): ?>
                <img src="<?= htmlspecialchars($movie['poster']) ?>" alt="Постер">
            <?php else: ?>
                <div class="no-poster">Немає постера</div>
            <?php endif; ?>
        </div>

        <div class="movie-info-box">
            <h1><?= htmlspecialchars($movie['title']) ?> (<?= htmlspecialchars($movie['year']) ?>)</h1>

            <div class="movie-badges">
                <span class="badge badge-rating">⭐ <?= htmlspecialchars($movie['rating']) ?> / 10</span>
                <span class="badge"><?= htmlspecialchars($movie['genre']) ?></span>
                <span class="badge"><?= htmlspecialchars($movie['type']) ?></span>
            </div>

            <table class="movie-info-table">
                <tr>
                    <td class="info-label">🔊 Мова озвучки:</td>
                    <td><strong><?= htmlspecialchars($movie['language']) ?></strong></td>
                </tr>
                <?php if (!empty($movie['subs'])): ?>
                <tr>
                    <td class="info-label">💬 Субтитри:</td>
                    <td><strong><?= htmlspecialchars($movie['subs']) ?></strong></td>
                </tr>
                <?php endif; ?>
                <?php if (!empty($movie['actors'])): ?>
                <tr>
                    <td class="info-label">🎭 Актори:</td>
                    <td><strong><?= htmlspecialchars($movie['actors']) ?></strong></td>
                </tr>
                <?php endif; ?>
            </table>

            <h3>Опис:</h3>
            <p class="movie-description">
                <?= nl2br(htmlspecialchars($movie['description'])) ?>
            </p>
        </div>
    </div>

    <div class="trailer-box">
        <h3>🎬 Дивитися трейлер</h3>
        
        <?php 
        $yt_link = $movie['video'] ?? '';
        preg_match('/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))((\w|-){11})/', $yt_link, $matches);
        $yt_id = $matches[1] ?? '';

        if (!empty($yt_id)): 
        ?>
            <iframe src="https://www.youtube.com/embed/<?= htmlspecialchars($yt_id) ?>" 
                    frameborder="0" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen>
            </iframe>
        <?php elseif (!empty($yt_link)): ?>
            <div class="external-video">
                <a href="<?= htmlspecialchars($yt_link) ?>" target="_blank" class="btn-watch">▶ Переглянути відео</a>
            </div>
        <?php else: ?>
            <div class="no-video">На жаль, відео ще не додано.</div>
        <?php endif; ?>
    </div>

</main>

<?php 
// 5. ЗАКРИВАЄМО З'ЄДНАННЯ ТА ПІДКЛЮЧАЄМО ПІДВАЛ
mysqli_close($conn);
require_once 'includes/footer.php'; 
?>