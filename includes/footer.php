    </main>

    <!-- Подвал сайта -->
    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <!-- О компании -->
                <div class="footer__col">
                    <div class="footer__logo">
                        <span class="logo-icon">🎮</span>
                        <span class="logo-text">Cyber<span class="logo-accent">Zone</span></span>
                    </div>
                    <p class="footer__desc">Современный компьютерный клуб с мощными игровыми ПК, консолями и VIP-зонами. Играй, общайся, побеждай!</p>
                    <div class="footer__social">
                        <a href="#" class="footer__social-link" aria-label="ВКонтакте" title="ВКонтакте">VK</a>
                        <a href="#" class="footer__social-link" aria-label="Telegram" title="Telegram">TG</a>
                        <a href="#" class="footer__social-link" aria-label="YouTube" title="YouTube">YT</a>
                        <a href="#" class="footer__social-link" aria-label="Discord" title="Discord">DS</a>
                    </div>
                </div>

                <!-- Навигация -->
                <div class="footer__col">
                    <h3 class="footer__title">Навигация</h3>
                    <ul class="footer__links">
                        <li><a href="/">Главная</a></li>
                        <li><a href="/catalog.php">Тарифы</a></li>
                        <li><a href="/stations.php">Залы и оборудование</a></li>
                        <li><a href="/booking.php">Бронирование</a></li>
                        <li><a href="/about.php">О нас</a></li>
                        <li><a href="/faq.php">Вопросы и ответы</a></li>
                    </ul>
                </div>

                <!-- Клиентам -->
                <div class="footer__col">
                    <h3 class="footer__title">Клиентам</h3>
                    <ul class="footer__links">
                        <li><a href="/register.php">Регистрация</a></li>
                        <li><a href="/profile.php">Личный кабинет</a></li>
                        <li><a href="/cart.php">Корзина</a></li>
                        <li><a href="/contacts.php">Обратная связь</a></li>
                        <li><a href="/privacy.php">Политика конфиденциальности</a></li>
                    </ul>
                </div>

                <!-- Контакты -->
                <div class="footer__col">
                    <h3 class="footer__title">Контакты</h3>
                    <address class="footer__contacts">
                        <p>📍 г. Москва, ул. Геймерская, д. 42</p>
                        <p>📞 <a href="tel:+74951234567">+7 (495) 123-45-67</a></p>
                        <p>✉️ <a href="mailto:info@cyberzone.ru">info@cyberzone.ru</a></p>
                        <p>🕐 Ежедневно: 10:00 — 02:00</p>
                    </address>
                </div>
            </div>

            <div class="footer__bottom">
                <p>&copy; <?= date('Y') ?> CyberZone — Компьютерный клуб. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <!-- Кнопка «Наверх» -->
    <button class="back-to-top" id="back-to-top" aria-label="Вернуться наверх" hidden>↑</button>

    <!-- Скрипты -->
    <script src="/assets/js/main.js"></script>
    <?php if (isset($extra_js)): ?>
        <script src="<?= $extra_js ?>"></script>
    <?php endif; ?>
</body>
</html>
