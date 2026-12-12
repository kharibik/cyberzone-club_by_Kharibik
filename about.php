<?php
$page_title = 'О клубе CyberZone';
$page_description = 'История, команда и киберспортивные достижения компьютерного клуба CyberZone.';
$breadcrumbs = [
    ['title' => 'О нас']
];
require_once __DIR__ . '/init.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container section">
    <div class="section__header" style="text-align:left; margin-bottom:40px;">
        <h1 class="section__title" style="margin-bottom:12px;">О клубе CyberZone</h1>
        <p class="section__subtitle">Место силы для геймеров, объединяющее передовые технологии и комфорт</p>
    </div>

    <!-- Текстовый блок -->
    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:48px; align-items:center; margin-bottom:60px;">
        <div>
            <h2 style="font-size:1.8rem; font-weight:800; margin-bottom:16px;">Наша миссия</h2>
            <p style="color:var(--text-secondary); line-height:1.7; margin-bottom:16px;">
                Компьютерный клуб <strong>CyberZone</strong> открылся в 2024 году как пространство нового поколения. Мы отказались от тесных душных залов 2000-х в пользу открытого киберспортивного пространства с мощнейшей приточно-вытяжной вентиляцией, шумоизолированными буткемпами и мониторами с частотой обновления до 280 Гц.
            </p>
            <p style="color:var(--text-secondary); line-height:1.7;">
                Здесь тренируются семи-про команды, проводятся регулярные LAN-турниры по CS2, Dota 2 и Valorant, а также собираются друзья, чтобы провести вечер за любимой игрой на PS5 или ПК.
            </p>
        </div>
        <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:20px; box-shadow:var(--shadow-neon);">
            <img src="/assets/images/banners/slider_vip.svg" alt="Игровое оборудование CyberZone" style="width:100%; border-radius:var(--radius-md);">
        </div>
    </div>

    <!-- Цифры и факты -->
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:24px; margin-bottom:60px;">
        <div class="feature-card">
            <div style="font-size:2.8rem; font-weight:800; color:var(--secondary); margin-bottom:8px;">50+</div>
            <h3 style="font-size:1.1rem; margin-bottom:6px;">Мощных ПК</h3>
            <p style="color:var(--text-secondary); font-size:0.9rem;">На базе RTX 4080 и RTX 4090</p>
        </div>
        <div class="feature-card">
            <div style="font-size:2.8rem; font-weight:800; color:var(--primary); margin-bottom:8px;">1 Гбит/с</div>
            <h3 style="font-size:1.1rem; margin-bottom:6px;">Выделенный канал</h3>
            <p style="color:var(--text-secondary); font-size:0.9rem;">Пинг до серверов менее 5 мс</p>
        </div>
        <div class="feature-card">
            <div style="font-size:2.8rem; font-weight:800; color:var(--accent-neon); margin-bottom:8px;">120+</div>
            <h3 style="font-size:1.1rem; margin-bottom:6px;">Турниров</h3>
            <p style="color:var(--text-secondary); font-size:0.9rem;">С общим фондом более 1.5 млн ₽</p>
        </div>
        <div class="feature-card">
            <div style="font-size:2.8rem; font-weight:800; color:var(--warning); margin-bottom:8px;">10 000+</div>
            <h3 style="font-size:1.1rem; margin-bottom:6px;">Игроков</h3>
            <p style="color:var(--text-secondary); font-size:0.9rem;">Регулярно посещают наш клуб</p>
        </div>
    </div>

    <!-- Команда -->
    <h2 style="font-size:1.8rem; font-weight:800; margin-bottom:28px;">Наша команда</h2>
    <div class="grid-cards">
        <div class="card" style="padding:24px; text-align:center;">
            <div style="width:100px; height:100px; border-radius:50%; background:var(--primary-light); margin:0 auto 16px; display:flex; align-items:center; justify-content:center; font-size:2.5rem;"><span class="icon icon--user" aria-hidden="true"></span></div>
            <h3 style="font-size:1.2rem; font-weight:700; margin-bottom:4px;">Алексей Морозов</h3>
            <span style="color:var(--secondary); font-size:0.85rem; margin-bottom:12px; display:block;">Управляющий клубом</span>
            <p style="color:var(--text-secondary); font-size:0.9rem;">Отвечает за развитие клуба, партнерские программы и организацию крупных LAN-чемпионатов.</p>
        </div>
        <div class="card" style="padding:24px; text-align:center;">
            <div style="width:100px; height:100px; border-radius:50%; background:var(--primary-light); margin:0 auto 16px; display:flex; align-items:center; justify-content:center; font-size:2.5rem;"><span class="icon icon--user" aria-hidden="true"></span></div>
            <h3 style="font-size:1.2rem; font-weight:700; margin-bottom:4px;">Дмитрий Волков</h3>
            <span style="color:var(--secondary); font-size:0.85rem; margin-bottom:12px; display:block;">Главный системный администратор</span>
            <p style="color:var(--text-secondary); font-size:0.9rem;">Следит за идеальным состоянием железа, обновлением драйверов и стабильностью локальной сети 24/7.</p>
        </div>
        <div class="card" style="padding:24px; text-align:center;">
            <div style="width:100px; height:100px; border-radius:50%; background:var(--primary-light); margin:0 auto 16px; display:flex; align-items:center; justify-content:center; font-size:2.5rem;"><span class="icon icon--user" aria-hidden="true"></span></div>
            <h3 style="font-size:1.2rem; font-weight:700; margin-bottom:4px;">Екатерина Соколова</h3>
            <span style="color:var(--secondary); font-size:0.85rem; margin-bottom:12px; display:block;">Старший администратор смены</span>
            <p style="color:var(--text-secondary); font-size:0.9rem;">Встречает гостей, помогает с посадкой, готовит напитки в баре и решает любые вопросы в зале.</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>