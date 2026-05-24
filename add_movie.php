


<?php

// --- ЗАХИСТ СТОРІНКИ ТА ПІДКЛЮЧЕННЯ БАЗИ ---
require_once 'includes/db.php';
require_once 'includes/header.php'; // header.php сам запустить session_start();

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    die("<div style='text-align:center; margin-top: 50px;'>
            <h2 style='color:red;'>У вас немає доступу до цієї сторінки!</h2>
            <p>Додавати фільми може лише адміністратор.</p>
            <a href='login.php' style='font-size: 18px;'>Увійти в адмін-панель</a>
         </div>");
}
// --- КІНЕЦЬ ЗАХИСТУ ---

$message = ""; // Змінна для повідомлень про успіх або помилку

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Отримуємо дані з форми. 
    // Оператор ?? '' захищає від помилок, якщо поле залишилося порожнім
    $title = mysqli_real_escape_string($conn, $_POST['title'] ?? '');
    $year = (int)$_POST['year'] ?? '';
    $genre = mysqli_real_escape_string($conn, $_POST['genre'] ?? '');
    $type = mysqli_real_escape_string($conn, $_POST['type'] ?? '');
    $language = mysqli_real_escape_string($conn, $_POST['language'] ?? '');
    $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
    $rating = mysqli_real_escape_string($conn, $_POST['rating'] ?? '5');


    // НОВЕ: Отримуємо посилання на YouTube замість файлу
    $video_link = mysqli_real_escape_string($conn, $_POST['video'] ?? '');

    // Оскільки субтитрів може бути кілька (це чекбокси), PHP отримає їх як масив.
    // Перетворюємо масив на звичайний текст через кому: "Українські, Англійські"
    $subs_array = $_POST['subs'] ?? [];
    $subs = mysqli_real_escape_string($conn, implode(', ', $subs_array));

    // НОВЕ: Обробка масиву акторів (перетворюємо на текст через кому)
    $actors_array = $_POST['actors'] ?? [];
    // Видаляємо порожні рядки, якщо адмін випадково додав пусте поле
    $actors_array = array_filter($actors_array, fn($value) => !is_null($value) && $value !== '');
    $actors = mysqli_real_escape_string($conn, implode(', ', $actors_array));

    // 3. Обробка завантаження файлів (Постер)
    $poster_path = "";
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        // Додаємо час до назви, щоб файли з однаковими іменами не перетирали один одного
        $poster_name = time() . "_" . basename($_FILES['poster']['name']);
        $target_poster = "uploads/posters/" . $poster_name;
        if (move_uploaded_file($_FILES['poster']['tmp_name'], $target_poster)) {
            $poster_path = $target_poster; // Зберігаємо текстовий шлях для БД
        }
    }

    // Обробка завантаження файлів (Відео)
    $video_path = "";
    if (isset($_FILES['video']) && $_FILES['video']['error'] == 0) {
        $video_name = time() . "_" . basename($_FILES['video']['name']);
        $target_video = "uploads/videos/" . $video_name;
        if (move_uploaded_file($_FILES['video']['tmp_name'], $target_video)) {
            $video_path = $target_video; // Зберігаємо текстовий шлях для БД
        }
    }
 
    // НОВЕ: Обробка завантаження файлів (Фонове зображення)
    $bg_path = "";
    if (isset($_FILES['background']) && $_FILES['background']['error'] == 0) {
        $bg_name = time() . "_bg_" . basename($_FILES['background']['name']);
        $relative_bg = "uploads/posters/" . $bg_name; // Можемо зберігати в ту саму папку
        $absolute_bg = __DIR__ . "/" . $relative_bg;
        if (move_uploaded_file($_FILES['background']['tmp_name'], $absolute_bg)) {
            $bg_path = $relative_bg; 
        }
    }
 
    // 4. Записуємо в БД (Додали background, а video тепер просто текст)
    if (!empty($title) && $year > 0) {
        $sql = "INSERT INTO movies (title, year, genre, type, language, subs, description, rating, poster, background, video, actors) 
                VALUES ('$title', $year, '$genre', '$type', '$language', '$subs', '$description', '$rating', '$poster_path', '$bg_path', '$video_link', '$actors')";

        if (mysqli_query($conn, $sql)) {
            $message = "<div style='color: white; background-color: darkgreen; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center; font-weight: bold;'>✅ Твір «{$title}» успішно додано!</div>";
        } else {
            $message = "<div style='color: white; background-color: #d32f2f; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center;'>❌ Помилка БД: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<div class="edit-form" style="max-width: 800px;">
    <h2>🎬 Додати новий мультфільм/фільм</h2>
    <?= $message; ?>

<form id="movieForm" method="POST" action="add_movie.php" enctype="multipart/form-data" onsubmit="return validateForm(event)">
    <table>
        <tr>
            <td>Назва фільму / мультфільму:</td>
            <td><input type="text" id="title" name="title" placeholder="Наприклад, Аватар"></td>
        </tr>

        <tr>
            <td>Рік випуску:</td>
            <td><input type="number" id="year" name="year" placeholder="Наприклад, 1994"></td>
        </tr>

        <tr>
            <td>Жанр:</td>
            <td>
                <select name="genre">
                    <option>Бойовик</option>
                    <option>Комедія</option>
                    <option>Драма</option>
                    <option>Жахи</option>
                    <option>Фантастика</option>
                    <option>Аніме</option>
                    <option>Фентезі</option>
                    <option>Трилер</option>
                    <option>Детектив</option>
                </select>
            </td>
        </tr>

        <tr>
            <td>Тип:</td>
            <td>
                <label><input type="radio" name="type" value="Фільм"> Фільм</label>
                <label><input type="radio" name="type" value="Мультфільм"> Мультфільм</label>
            </td>
        </tr>

        <tr>
            <td>Мова озвучки:</td>
            <td>
                <select name="language">
                    <option>Українська</option>
                    <option>Англійська</option>
                    <option>Оригінальна</option>
                    <option>Японська</option>
                </select>
            </td>
        </tr>

        <tr>
            <td>Субтитри:</td>
            <td>
                <label><input type="checkbox" name="subs[]" value="Українські"> Українські</label><br>
                <label><input type="checkbox" name="subs[]" value="Англійські"> Англійські</label><br>
                <label><input type="checkbox" name="subs[]" value="Без субтитрів"> Без субтитрів</label>
            </td>
        </tr>

        <tr>
            <td>Актори / Сейю:</td>
            <td>
                <div id="actorsContainer">
                    <div class="actor-row">
                        <input type="text" name="actors[]" placeholder="Ім'я актора">
                    </div>
                </div>
                <button type="button" class="add-actor-btn" onclick="addActorField()">+ Додати актора</button>
            </td>
        </tr>

        <tr>
            <td>Опис:</td>
            <td><textarea name="description" rows="5" cols="40" placeholder="Короткий опис сюжету..."></textarea></td>
        </tr>

        <tr>
            <td>Постер фільму (вертикальний):</td>
            <td>
                <input type="file" name="poster" onchange="previewImage(this, 'posterPreview')">
                <br>
                <img id="posterPreview" style="max-width: 150px; margin-top: 10px; display: none; border-radius: 5px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
            </td>
        </tr>

        <tr>
            <td>Фонове зображення (широке):</td>
            <td>
                <input type="file" name="background" onchange="previewImage(this, 'bgPreview')">
                <br>
                <img id="bgPreview" style="max-width: 300px; margin-top: 10px; display: none; border-radius: 5px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
            </td>
        </tr>

        <tr>
            <td>Посилання на трейлер (YouTube):</td>
            <td><input type="text" name="video" placeholder="https://www.youtube.com/watch?v=..."></td>
        </tr>

        <tr>
            <td>Рейтинг фільму:</td>
            <td>
                <input type="hidden" name="rating" id="ratingValue" value="5">
                
                <div class="star-rating" id="starContainer">
                    <span class="star" data-value="1">★</span>
                    <span class="star" data-value="2">★</span>
                    <span class="star" data-value="3">★</span>
                    <span class="star" data-value="4">★</span>
                    <span class="star" data-value="5">★</span>
                    <span class="star" data-value="6">☆</span>
                    <span class="star" data-value="7">☆</span>
                    <span class="star" data-value="8">☆</span>
                    <span class="star" data-value="9">☆</span>
                    <span class="star" data-value="10">☆</span>
                </div>
                <span id="ratingText" style="font-weight: bold; margin-left: 10px;">5 / 10</span>
            </td>
        </tr>

        <tr>
            <td>
                <input type="submit" value="Відправити"> &nbsp;&nbsp;&nbsp;&nbsp;
                <input type="reset" value="Очистити">
            </td>
        </tr>
    </table>
</form>
</div>

<script>
    function validateForm(event) {
    let title = document.getElementById('title').value.trim();
    let year = document.getElementById('year').value.trim();
    let hasError = false;

    // Скидаємо попередню червону рамку
    document.getElementById('title').style.borderColor = '';
    document.getElementById('year').style.borderColor = '';

    // Наші регулярні вирази
    const titleRegex = /^[^<>]+$/; // Будь-які символи, ОКРІМ < та >
    const yearRegex = /^(18|19|20)\d{2}$/; // Роки від 1800 до 2099

    // Перевірка назви
    if (title === '' || !titleRegex.test(title)) {
        document.getElementById('title').style.borderColor = 'red';
        hasError = true;
    }

    // Перевірка року
    if (!yearRegex.test(year)) {
        document.getElementById('year').style.borderColor = 'red';
        hasError = true;
    }

    // Якщо є помилка - зупиняємо відправку
    if (hasError) {
        alert("Помилка! Назва не повинна бути порожньою або містити символи < >. Рік випуску має складатися з 4 цифр (наприклад, 2024).");
        event.preventDefault(); 
        return false;
    }
    
    return true; // Якщо все ок, форма летить на PHP
}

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

// --- 2. ДИНАМІЧНІ АКТОРИ (Створення і видалення DOM-вузлів) ---
    function addActorField() {
        let container = document.getElementById('actorsContainer');
        
        // Створюємо обгортку div
        let div = document.createElement('div');
        div.className = 'actor-row';
        
        // Створюємо поле вводу
        let input = document.createElement('input');
        input.type = 'text';
        input.name = 'actors[]'; // Квадратні дужки кажуть PHP, що це масив
        input.placeholder = "Ім'я актора";
        
        // Створюємо кнопку видалення
        let removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'remove-actor-btn';
        removeBtn.innerText = '✖';
        
        // Подія видалення цього конкретного рядка
        removeBtn.onclick = function() {
            container.removeChild(div);
        };
        
        // Складаємо все до купи
        div.appendChild(input);
        div.appendChild(removeBtn);
        container.appendChild(div);
    }

    // --- 3. ІНТЕРАКТИВНИЙ ЗОРЯНИЙ РЕЙТИНГ ---
    document.addEventListener("DOMContentLoaded", function() {
        const stars = document.querySelectorAll('.star');
        const ratingInput = document.getElementById('ratingValue');
        const ratingText = document.getElementById('ratingText');

        // Початкове зафарбовування (бо за замовчуванням стоїть 5)
        updateStarsUI(ratingInput.value);

        stars.forEach(star => {
            // При наведенні мишки
            star.addEventListener('mouseover', function() {
                updateStarsUI(this.getAttribute('data-value'));
            });

            // Коли мишка йде геть - повертаємо до збереженого кліком значення
            star.addEventListener('mouseout', function() {
                updateStarsUI(ratingInput.value);
            });

            // При кліку - зберігаємо значення в прихований інпут
            star.addEventListener('click', function() {
                ratingInput.value = this.getAttribute('data-value');
                ratingText.innerText = ratingInput.value + ' / 10';
                updateStarsUI(ratingInput.value);
            });
        });

        // Функція малювання зірочок (зафарбовані чи пусті)
        function updateStarsUI(currentValue) {
            stars.forEach(star => {
                if (parseInt(star.getAttribute('data-value')) <= parseInt(currentValue)) {
                    star.innerText = '★'; // Зафарбована
                    star.style.color = '#f1c40f'; // Золотий колір
                } else {
                    star.innerText = '☆'; // Порожня
                    star.style.color = '#ccc'; // Сірий колір
                }
            });
        }
    });
</script>
<?php require_once 'includes/footer.php'; ?>