<?php
$page_title = 'Игровые залы и оборудование';
$page_description = 'Характеристики ПК и консолей в компьютерном клубе CyberZone: RTX 4090, 280Hz мониторы, PS5 OLED.';
$breadcrumbs = [
    ['title' => 'Залы и оборудование']
];
require_once __DIR__ . '/init.php';

$stations = queryAll("SELECT * FROM stations ORDER BY zone ASC, id ASC");

// Группировка по зонам
$zones = [];
foreach ($stations as $st) {
    $zones[$st['zone']][] = $st;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section">
    <div class="section__header" style="text-align:left; margin-bottom:40px;">
        <h1 class="section__title" style="margin-bottom:8px;">Залы и техническое оснащение</h1>
        <p class="section__subtitle">В CyberZone установлено самое современное игровое железо, прошедшее стресс-тесты в киберспортивных дисциплинах</p>
    </div>

    <!-- Обзор зон -->
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap:28px; margin-bottom:60px;">
        <!-- Зона Standard -->
        <div class="card" style="padding:28px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <h2 style="font-size:1.4rem; font-weight:800; color:var(--text-primary); margin:0;">Зона STANDARD</h2>
                <span class="badge badge--popular">30 ПК</span>
            </div>
            <p style="color:var(--text-secondary); font-size:0.95rem; margin-bottom:18px;">
                Идеальное решение для повседневных каток с друзьями в Dota 2, CS2, Valorant и PUBG.
            </p>
            <ul style="color:var(--text-muted); font-size:0.9rem; display:flex; flex-direction:column; gap:8px; margin-bottom:24px;">
                <li><span class="icon icon--monitor" aria-hidden="true"></span> Процессор: Intel Core i5-13400F</li>
                <li><span class="icon icon--game" aria-hidden="true"></span> Видеокарта: NVIDIA GeForce RTX 4060 Ti 8GB</li>
                <li><span class="icon icon--bolt" aria-hidden="true"></span> Память: 32 GB DDR4 3600MHz Kingston Fury</li>
                <li><span class="icon icon--monitor" aria-hidden="true"></span> Монитор: 24.5" BenQ Zowie 240Hz 0.5ms</li>
                <li><span class="icon icon--seat" aria-hidden="true"></span> Кресла: Cougar Armor One Black</li>
            </ul>
            <a href="/booking.php" class="btn btn--outline btn--block">Забронировать в Standard</a>
        </div>

        <!-- Зона VIP -->
        <div class="card" style="padding:28px; border-color:var(--primary); box-shadow:var(--shadow-neon);">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <h2 style="font-size:1.4rem; font-weight:800; color:var(--text-primary); margin:0;">Зона VIP BOOTCAMP</h2>
                <span class="badge badge--vip">15 ПК</span>
            </div>
            <p style="color:var(--text-secondary); font-size:0.95rem; margin-bottom:18px;">
                Изолированные комнаты с повышенной шумоизоляцией, персональной климатической системой и топовым конфигом.
            </p>
            <ul style="color:var(--text-muted); font-size:0.9rem; display:flex; flex-direction:column; gap:8px; margin-bottom:24px;">
                <li><span class="icon icon--monitor" aria-hidden="true"></span> Процессор: Intel Core i7-14700KF</li>
                <li><span class="icon icon--game" aria-hidden="true"></span> Видеокарта: NVIDIA GeForce RTX 4080 Super 16GB</li>
                <li><span class="icon icon--bolt" aria-hidden="true"></span> Память: 32 GB DDR5 6000MHz RGB</li>
                <li><span class="icon icon--monitor" aria-hidden="true"></span> Монитор: 27" ASUS ROG Swift 280Hz Fast-IPS</li>
                <li><span class="icon icon--seat" aria-hidden="true"></span> Кресла: Noblechairs Hero Cyber Edition</li>
            </ul>
            <a href="/booking.php" class="btn btn--primary btn--block">Забронировать в VIP</a>
        </div>

        <!-- Зона Console -->
        <div class="card" style="padding:28px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <h2 style="font-size:1.4rem; font-weight:800; color:var(--text-primary); margin:0;">Зона PS5 LOUNGE</h2>
                <span class="badge badge--new">5 Зон</span>
            </div>
            <p style="color:var(--text-secondary); font-size:0.95rem; margin-bottom:18px;">
                Уютные мягкие диваны для компаний до 4 человек, огромные экраны и полный каталог топовых игр.
            </p>
            <ul style="color:var(--text-muted); font-size:0.9rem; display:flex; flex-direction:column; gap:8px; margin-bottom:24px;">
                <li><span class="icon icon--game" aria-hidden="true"></span> Консоль: PlayStation 5 (DualSense 4 шт.)</li>
                <li><span class="icon icon--monitor" aria-hidden="true"></span> Панель: 65" LG OLED 4K 120Hz Dolby Vision</li>
                <li><span class="icon icon--headphones" aria-hidden="true"></span> Звук: Саундбар JBL Bar 5.1 Surround</li>
                <li><span class="icon icon--game" aria-hidden="true"></span> Игры: EA FC 26, MK1, UFC 5, Tekken 8, GTA V</li>
                <li><span class="icon icon--seat" aria-hidden="true"></span> Мягкие модульные диваны и столики для напитков</li>
            </ul>
            <a href="/booking.php" class="btn btn--secondary btn--block">Забронировать PS5 Lounge</a>
        </div>
    </div>

    <!-- Каталог игровых станций -->
    <h2 style="font-size:1.8rem; font-weight:800; margin-bottom:28px;">Список игровых мест в клубе</h2>
    <div class="grid-cards">
        <?php foreach ($stations as $st): ?>
            <div class="card" style="padding:20px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                    <strong style="font-size:1.15rem; color:var(--text-primary);"><?= e($st['name']) ?></strong>
                    <span class="badge <?= $st['zone'] === 'VIP' ? 'badge--vip' : ($st['zone'] === 'Console' ? 'badge--new' : 'badge--popular') ?>">
                        <?= e($st['zone']) ?>
                    </span>
                </div>
                <p style="color:var(--text-secondary); font-size:0.85rem; line-height:1.5; margin-bottom:16px;">
                    <?= e($st['specs']) ?>
                </p>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-top:auto; pt-2;">
                    <span style="color:<?= $st['is_available'] ? 'var(--success)' : 'var(--danger)' ?>; font-size:0.85rem; font-weight:600;">
                        <?= $st['is_available'] ? '● Свободен' : '● Занят' ?>
                    </span>
                    <a href="/booking.php?station_id=<?= (int)$st['id'] ?>" class="btn btn--outline btn--small">
                        Забронировать
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>