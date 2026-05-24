</div> <footer class="site-footer">
        <div class="footer-links">
            <a href="#">Telegram</a> | 
            <a href="#">Instagram</a> | 
            <a href="#">Підтримка</a> | 
            <span>Пошта для зв'язку - admin@mymult.ua</span>
        </div>
        <div class="footer-copyright">
            &copy; 2024 - <?= date('Y') ?> | Улюблені мульти тут!
        </div>
    </footer>

    <a href="#" class="back-to-top">⬆</a>

    <script>
        // 1. ПЕРЕМИКАЧ ТЕМИ
        const toggleBtn = document.getElementById('theme-toggle');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                document.body.classList.toggle('dark-theme');
                localStorage.setItem('dark-mode', document.body.classList.contains('dark-theme'));
            });
        }

        // Перевіряємо, чи була увімкнена тема раніше
        if (localStorage.getItem('dark-mode') === 'true') {
            document.body.classList.add('dark-theme');
        }

        // 2. КНОПКА "НАГОРУ" (Smooth scroll)
        const backToTop = document.querySelector('.back-to-top');
        if (backToTop) {
            window.addEventListener('scroll', () => {
                backToTop.style.display = window.scrollY > 300 ? 'block' : 'none';
            });
        }
    </script>
</body>
</html>