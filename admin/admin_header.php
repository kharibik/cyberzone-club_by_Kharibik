<?php
require_once __DIR__ . '/../init.php';
require_admin();

$admin_current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($admin_title ?? 'Панель управления') ?> — CyberZone Админ</title>
    <link rel="icon" type="image/svg+xml" href="/assets/images/icons/favicon.svg">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="/assets/js/theme.js"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        .admin-layout {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 100vh;
        }
        .admin-sidebar {
            background: var(--bg-header);
            border-right: 1px solid var(--border-color);
            padding: 24px 0;
            display: flex;
            flex-direction: column;
        }
        .admin-sidebar__logo {
            padding: 0 24px 24px;
            border-bottom: 1px solid var(--border-color);
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .admin-nav {
            padding: 16px 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .admin-nav__link {
            padding: 12px 24px;
            color: var(--text-secondary);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: var(--transition);
        }
        .admin-nav__link:hover, .admin-nav__link--active {
            background: var(--primary-light);
            color: var(--text-primary);
            border-left: 4px solid var(--primary);
        }
        .admin-main {
            padding: 32px 40px;
            background: var(--bg-dark);
            overflow-y: auto;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }
        @media (max-width: 900px) {
            .admin-layout { grid-template-columns: 1fr; }
            .admin-sidebar { display: none; }
            .admin-main { padding: 20px; }
        }
    </style>
</head>
<body>
<div class="admin-layout">
    <!-- Сайдбар навигации -->
    <aside class="admin-sidebar">
        <a href="/admin/" class="admin-sidebar__logo">
            <span class="icon icon--shield" aria-hidden="true"></span> Cyber<span class="logo-accent">Admin</span>
        </a>
        <nav class="admin-nav" aria-label="Меню администратора">
            <a href="/admin/" class="admin-nav__link <?= $admin_current_page === 'index' ? 'admin-nav__link--active' : '' ?>">
                <span class="icon icon--monitor" aria-hidden="true"></span> Дашборд
            </a>
            <a href="/admin/products.php" class="admin-nav__link <?= in_array($admin_current_page, ['products', 'product_edit']) ? 'admin-nav__link--active' : '' ?>">
                <span class="icon icon--tag" aria-hidden="true"></span> Тарифы и товары
            </a>
            <a href="/admin/categories.php" class="admin-nav__link <?= $admin_current_page === 'categories' ? 'admin-nav__link--active' : '' ?>">
                <span class="icon icon--folder" aria-hidden="true"></span> Категории
            </a>
            <a href="/admin/orders.php" class="admin-nav__link <?= in_array($admin_current_page, ['orders', 'order_detail']) ? 'admin-nav__link--active' : '' ?>">
                <span class="icon icon--cart" aria-hidden="true"></span> Заказы
            </a>
            <a href="/admin/users.php" class="admin-nav__link <?= $admin_current_page === 'users' ? 'admin-nav__link--active' : '' ?>">
                <span class="icon icon--user" aria-hidden="true"></span> Пользователи
            </a>
            <a href="/admin/reviews.php" class="admin-nav__link <?= $admin_current_page === 'reviews' ? 'admin-nav__link--active' : '' ?>">
                <span class="icon icon--star" aria-hidden="true"></span> Модерация отзывов
            </a>
            <a href="/admin/feedback.php" class="admin-nav__link <?= $admin_current_page === 'feedback' ? 'admin-nav__link--active' : '' ?>">
                <span class="icon icon--mail" aria-hidden="true"></span> Обращения
            </a>
            <hr style="border:none; border-top:1px solid var(--border-color); margin:16px 20px;">
            <a href="/" class="admin-nav__link" target="_blank">
                <span class="icon icon--link" aria-hidden="true"></span> Перейти на сайт →
            </a>
            <a href="/logout.php" class="admin-nav__link" style="color:var(--danger);">
                <span class="icon icon--logout" aria-hidden="true"></span> Выйти
            </a>
        </nav>
    </aside>

    <!-- Основная рабочая область -->
    <main class="admin-main">
        <header class="admin-header">
            <div>
                <h1 style="font-size:1.8rem; font-weight:800; margin-bottom:4px;"><?= e($admin_title ?? 'Панель управления') ?></h1>
                <span style="color:var(--text-muted); font-size:0.9rem;">CyberZone Management Studio</span>
            </div>
            <div style="display:flex; align-items:center; gap:16px;">
                <label class="header__action-btn theme-control" title="Тема оформления">
                    <span class="icon icon--theme" aria-hidden="true"></span>
                    <select data-theme-picker aria-label="Тема оформления">
                        <option value="system">Как в системе</option>
                        <option value="light">Светлая</option>
                        <option value="dark">Тёмная</option>
                    </select>
                </label>
                <span style="color:var(--text-secondary); font-size:0.9rem;">
                    Администратор: <strong><?= e($_SESSION['user_name'] ?? 'Admin') ?></strong>
                </span>
            </div>
        </header>

        <!-- Flash-сообщения -->
        <?php if ($flash = get_flash_message()): ?>
            <div class="flash-message flash-message--<?= $flash['type'] ?>" style="margin-bottom:24px; padding:12px 20px; border-radius:var(--radius-md);">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>
