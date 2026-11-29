<?php
$page_title = 'Политика конфиденциальности';
$page_description = 'Политика обработки персональных данных компьютерного клуба CyberZone.';
$breadcrumbs = [
    ['title' => 'Политика конфиденциальности']
];
require_once __DIR__ . '/init.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container section" style="max-width:860px;">
    <h1 class="section__title" style="margin-bottom:24px;">Политика конфиденциальности</h1>
    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:36px; line-height:1.8; color:var(--text-secondary);">
        <p style="margin-bottom:16px;">Настоящая Политика конфиденциальности определяет порядок обработки и защиты персональной информации пользователей сайта компьютерного клуба <strong>CyberZone</strong> в соответствии с Федеральным законом РФ № 152-ФЗ «О персональных данных».</p>

        <h2 style="color:var(--text-primary); font-size:1.3rem; margin:24px 0 12px;">1. Какую информацию мы собираем</h2>
        <p style="margin-bottom:12px;">При регистрации, оформлении заказов и бронировании мест мы запрашиваем:</p>
        <ul style="list-style:disc; margin-left:24px; margin-bottom:16px;">
            <li>Имя пользователя;</li>
            <li>Адрес электронной почты (e-mail);</li>
            <li>Контактный номер телефона;</li>
            <li>Историю бронирований и заказов тарифов клуба.</li>
        </ul>

        <h2 style="color:var(--text-primary); font-size:1.3rem; margin:24px 0 12px;">2. Цели обработки данных</h2>
        <p style="margin-bottom:12px;">Собранные персональные данные используются исключительно для:</p>
        <ul style="list-style:disc; margin-left:24px; margin-bottom:16px;">
            <li>Идентификации пользователя в системе компьютерного клуба;</li>
            <li>Предоставления доступа к бронированию игровых станций;</li>
            <li>Обратной связи и уведомлений о статусе заказов;</li>
            <li>Обеспечения безопасности клубного оборудования и аккаунтов.</li>
        </ul>

        <h2 style="color:var(--text-primary); font-size:1.3rem; margin:24px 0 12px;">3. Защита и хранение информации</h2>
        <p style="margin-bottom:16px;">Пароли пользователей хранятся исключительно в зашифрованном виде с использованием стойких криптографических алгоритмов хеширования (bcrypt). Мы не передаем персональные данные третьим лицам за исключением случаев, предусмотренных законодательством РФ.</p>

        <h2 style="color:var(--text-primary); font-size:1.3rem; margin:24px 0 12px;">4. Права пользователя</h2>
        <p>Пользователь имеет право в любой момент изменить свои данные в личном кабинете либо отозвать согласие на обработку персональных данных, направив запрос на <a href="mailto:privacy@cyberzone.ru">privacy@cyberzone.ru</a>.</p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>