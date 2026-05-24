<?php
$page_title = "Браузер";
require_once 'includes/header.php';
?>

<div class="browser-wrapper" style="display: flex; flex-direction: column; height: 80vh; border: 2px solid #ccc; border-radius: 8px; overflow: hidden; margin: 20px 0;">
    
    <div id="toolbar" style="background: #2c3e50; padding: 15px; display: flex; gap: 10px; align-items: center;">
        <button onclick="goBack()" title="Назад" style="padding: 8px 12px; cursor: pointer; border: none; border-radius: 4px;">⬅</button>
        <button onclick="goForward()" title="Вперед" style="padding: 8px 12px; cursor: pointer; border: none; border-radius: 4px;">➡</button>
        <button onclick="reloadPage()" title="Оновити" style="padding: 8px 12px; cursor: pointer; border: none; border-radius: 4px;">🔄</button>
        
        <input type="text" id="urlInput" value="https://uk.wikipedia.org/wiki/Список_250_найкращих_фільмів_за_версією_IMDb" style="flex-grow: 1; padding: 8px; border-radius: 4px; border: none; font-size: 16px;">
        
        <button onclick="loadUrl()" style="padding: 8px 15px; cursor: pointer; border: none; border-radius: 4px; background: #3498db; color: white; font-weight: bold;">Перейти</button>
        <button onclick="loadNewWindow()" style="padding: 8px 15px; cursor: pointer; border: none; border-radius: 4px; background: #ecf0f1;">У нове вікно</button>
    </div>

    <iframe id="browserFrame" src="https://uk.wikipedia.org/wiki/Список_250_найкращих_фільмів_за_версією_IMDb" style="flex-grow: 1; border: none; width: 100%; background-color: #fff;"></iframe>

</div>

<script>
    const frame = document.getElementById('browserFrame');
    const urlInput = document.getElementById('urlInput');

    function loadUrl() {
        let url = urlInput.value.trim();
        if (!url.startsWith('http://') && !url.startsWith('https://')) {
            url = 'https://' + url;
            urlInput.value = url; 
        }
        frame.src = url;
    }

    function loadNewWindow() {
        let url = urlInput.value.trim();
        if (!url.startsWith('http')) { url = 'https://' + url; }
        window.open(url, '_blank');
    }

    function goBack() {
        try {
            frame.contentWindow.history.back();
        } catch(e) {
            alert("Браузер блокує доступ до історії через політику безпеки (CORS).");
        }
    }

    function goForward() {
        try {
            frame.contentWindow.history.forward();
        } catch(e) {
            alert("Браузер блокує доступ до історії через політику безпеки (CORS).");
        }
    }

    function reloadPage() {
        try {
            frame.contentWindow.location.reload();
        } catch(e) {
            frame.src = frame.src; 
        }
    }
    
    // Перехід по натисканню Enter
    urlInput.addEventListener("keypress", function(event) {
        if (event.key === "Enter") {
            loadUrl();
        }
    });
</script>

<?php 
// 6. ПІДКЛЮЧАЄМО ПІДВАЛ САЙТУ
require_once 'includes/footer.php'; 
?>