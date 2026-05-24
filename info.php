<?php
$page_title = "Про мультфільми";
require_once 'includes/header.php';
?>

<style>
    /* Використовуємо змінні з style.css, щоб тема працювала автоматично */
    .page-header-info { 
        display: flex; justify-content: space-between; margin-bottom: 20px; 
        color: var(--text-muted); /* Динамічний сірий */
        font-family: monospace; 
        border-bottom: 1px solid var(--border-color); /* Динамічна лінія */
        padding-bottom: 10px; 
    }
    
    .page-logo { font-size: 24px; font-weight: bold; color: #4caf50; }
    
    .content-container { 
        max-width: 900px; margin: 0 auto; 
        background: var(--container-bg); /* Динамічний фон фрейму */
        padding: 40px; border-radius: 12px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
        transition: background-color 0.4s ease;
    }
    
    .navigation-box { 
        background: var(--badge-bg); /* Динамічний напівпрозорий фон */
        padding: 15px 20px; border-radius: 8px; margin-bottom: 30px; 
        font-weight: bold; border-left: 4px solid #4caf50; 
        color: var(--text-color);
    }
    
    .navigation-box a { margin-right: 15px; color: #4caf50; text-decoration: none; }
    .navigation-box a:hover { color: #ff9800; text-decoration: underline; }
    
    .text-block p { 
        font-size: 16px; line-height: 1.8; 
        color: var(--text-color); /* Текст змінюється на білий у темній темі */
        text-align: justify; text-indent: 30px; margin-bottom: 15px; 
    }
    
    .important-moment { color: #e74c3c; font-weight: bold; }
    .cartoon-title { color: #3498db; font-style: italic; font-weight: bold; }
    
    hr { border: 0; height: 1px; background: var(--border-color); margin: 40px 0; }
    
    /* Додаткові налаштування для заголовків і списку */
    .content-container h1, 
    .content-container h2 {
        color: var(--text-color);
        transition: color 0.4s ease;
    }
    
    .content-container ul {
        font-size: 16px; 
        line-height: 1.8; 
        color: var(--text-color);
    }
</style>

<main style="padding: 20px;">
    <div class="content-container">
        
        <div class="page-header-info">
            <div class="page-logo">MyMult Wiki</div> 
            <div class="date">Останнє оновлення: <?= date('d.m.Y') ?></div>
        </div>

        <div class="navigation-box">
            📌 Навігація по статті: <br><br>
            <a href="#istoria">1. Історія створення</a>
            <a href="#tech">2. Технології та код</a>
            <a href="#anime">3. Аніме та світобудова</a>
            <a href="#janru">4. Популярні жанри</a>
        </div>

        <h1 style="font-size: 36px; margin-bottom: 20px;">Що ми знаємо про мультфільми?</h1>

        <div class="text-block">
            <p><b>Мультфільм</b> (від лат. <i>multus</i> - численний і англ. <i>film</i> - плівка) — це жанр кінематографу, що використовує послідовність зображень для створення ілюзії руху. Мультфільми можуть бути створені за допомогою різних технік, включаючи традиційну анімацію, комп'ютерну графіку, стоп-кадр анімацію та інші методи.</p>

            <p>Це особливий світ фантазії та яскравих історій, які подобаються як дітям, так і дорослим. Вони можуть бути кумедними, повчальними чи навіть зворушливими. У мультфільмах герої переживають пригоди, навчають дружбі, доброті та сміливості. Це мистецтво поєднує яскраву анімацію, музику та цікаві сюжети, даруючи гарний настрій і натхнення.</p>
        </div>

        <hr>

        <h2 id="istoria" style="font-size: 28px;">Історія створення</h2>

        <div class="text-block">
            <p>Перші мультфільми з’явилися на початку XX століття. Спочатку це були прості малюнки, які оживали завдяки швидкій зміні кадрів. Історія бере свій початок наприкінці XIX століття, коли люди винаходили різні оптичні іграшки, які створювали ілюзію руху: зоотропи, праксіноскопи, фенакістископи.</p>

            <p>У <span class="important-moment">1908</span> році французький художник <span class="important-moment">Еміль Коль</span> створив <span class="cartoon-title">«Фантазмагорію»</span> – короткий мультфільм, намальований від руки. У ті роки анімація була експериментальною, але швидко завоювала популярність. Величезний крок уперед стався у <span class="important-moment">1928</span> році, коли <span class="important-moment">Волт Дісней</span> представив мультфільм <span class="cartoon-title">«Пароплав Віллі»</span> з відомим персонажем Міккі Маусом. Це був перший мультфільм із синхронізованим звуком, і саме він започаткував нову епоху.</p>
            
            <p>Наприкінці XX століття почалася нова ера – ера <span class="important-moment">комп’ютерної анімації</span>. У <span class="important-moment">1995</span> році студія <span class="important-moment">Pixar</span> випустила <span class="cartoon-title">«Історію іграшок»</span> – перший повністю комп’ютерний повнометражний мультфільм. Завдяки комп’ютерній графіці мультфільми стали ще яскравішими, динамічнішими та реалістичнішими.</p>
        </div>

        <hr>

        <h2 id="tech" style="font-size: 28px;">Як створюється магія: Технології та код</h2>

        <div class="text-block">
            <p>Сьогодні за кожним яскравим кадром стоять не лише художники, а й інженери-програмісти. Сучасна 3D-анімація створюється за допомогою складного програмного забезпечення. Для того, щоб волосся персонажа розвивалося на вітрі, а вода виглядала реалістично, використовуються фізичні рушії та математичні алгоритми симуляції.</p>
            
            <p>Процес рендерингу (перетворення 3D-моделей у фінальне 2D-зображення) вимагає величезних обчислювальних потужностей. Студії використовують цілі серверні ферми (рендер-ферми), де тисячі процесорів тижнями обробляють інформацію, щоб ми могли побачити 90 хвилин плавної та деталізованої картинки у кінотеатрі.</p>
        </div>

        <hr>

        <h2 id="anime" style="font-size: 28px;">Аніме та глибока світобудова</h2>

        <div class="text-block">
            <p>Окремої уваги заслуговує японська анімація — аніме. Вона довела всьому світу, що мультфільми не обмежуються лише дитячими сюжетами. Аніме часто пропонує глядачам неймовірно глибокий лор (world-building), складні системи магії та унікальні раси, які за деталізацією можуть змагатися з класичною фентезі-літературою.</p>
            
            <p>Від епічного темного фентезі до наукової фантастики, де герої потрапляють у повністю симульовані віртуальні реальності (наприклад, як у культовому <span class="cartoon-title">«Sword Art Online»</span>) — цей жанр стирає межі між реальністю та вигадкою. Творці приділяють величезну увагу деталям: архітектурі вигаданих міст, політичним конфліктам між королівствами та психологічному розвитку персонажів.</p>
        </div>

        <hr>

        <h2 id="janru" style="font-size: 28px;">Популярні жанри:</h2>
        
        <ul>
            <li><span style="font-size: 20px;">🪄</span> <b>Фентезі:</b> мультфільми, що переносять глядача у вигадані світи з ельфами, драконами, магією та міфічними подіями.</li>
            <li><span style="font-size: 20px;">🚀</span> <b>Наукова фантастика (Sci-Fi):</b> історії про космічні подорожі, штучний інтелект, кіберпанк та технології майбутнього.</li>
            <li><span style="font-size: 20px;">⚔️</span> <b>Пригоди та Екшен:</b> захопливі подорожі, небезпечні випробування та динамічні бої, які не дають відірватися від екрану.</li>
            <li><span style="font-size: 20px;">😂</span> <b>Комедія:</b> мультфільми, спрямовані на створення гумористичної атмосфери, використовуючи кумедні ситуації та сатиру.</li>
            <li><span style="font-size: 20px;">🎭</span> <b>Драма:</b> історії, що викликають сильні емоції, порушують серйозні теми та глибоко розкривають внутрішній світ героїв.</li>
            <li><span style="font-size: 20px;">🎶</span> <b>Музичні мультфільми:</b> твори, де пісні та музика є головним інструментом розповіді.</li>
        </ul>

    </div>
</main>

<?php 
// ПІДКЛЮЧАЄМО ПІДВАЛ САЙТУ
require_once 'includes/footer.php'; 
?>