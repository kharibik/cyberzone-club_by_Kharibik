<?php
/**
 * Шапка сайта CyberZone — Компьютерный клуб
 * Общий шаблон для всех страниц
 */
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../init.php';
}
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($page_description ?? 'CyberZone — современный компьютерный клуб. Игровые ПК, консоли, VIP-зоны, турниры. Бронируй место онлайн!') ?>">
    <title><?= htmlspecialchars(($page_title ?? 'Главная') . ' — ' . SITE_NAME) ?></title>
    <link rel="icon" type="image/svg+xml" href="/assets/images/icons/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="/assets/js/theme.js"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
    <?php if (isset($extra_css)): ?>
        <link rel="stylesheet" href="<?= $extra_css ?>">
    <?php endif; ?>
</head>
<body>
    <!-- Доступность: ссылка для перехода к основному контенту -->
    <a href="#main-content" class="skip-link">Перейти к содержимому</a>

    <header class="header">
        <div class="container header__inner">
            <!-- Логотип -->
            <a href="/" class="header__logo">
                <span class="logo-icon"><span class="icon icon--game" aria-hidden="true"></span></span>
                <span class="logo-text">Cyber<span class="logo-accent">Zone</span></span>
            </a>

            <!-- Навигация -->
            <nav class="header__nav nav-menu" id="main-nav" aria-label="Основная навигация">
                <ul class="nav__list">
                    <li><a href="/" class="nav__link <?= $current_page === 'index' ? 'nav__link--active' : '' ?>">Главная</a></li>
                    <li><a href="/catalog.php" class="nav__link <?= $current_page === 'catalog' ? 'nav__link--active' : '' ?>">Тарифы</a></li>
                    <li><a href="/stations.php" class="nav__link <?= $current_page === 'stations' ? 'nav__link--active' : '' ?>">Залы</a></li>
                    <li><a href="/booking.php" class="nav__link <?= $current_page === 'booking' ? 'nav__link--active' : '' ?>">Бронирование</a></li>
                    <li><a href="/about.php" class="nav__link <?= $current_page === 'about' ? 'nav__link--active' : '' ?>">О нас</a></li>
                    <li><a href="/contacts.php" class="nav__link <?= $current_page === 'contacts' ? 'nav__link--active' : '' ?>">Контакты</a></li>
                    <?php if (!is_logged_in()): ?>
                    <li class="nav__account"><a href="/register.php" class="nav__link">Регистрация</a></li>
                    <?php endif; ?>
                    <li><a href="/faq.php" class="nav__link <?= $current_page === 'faq' ? 'nav__link--active' : '' ?>">FAQ</a></li>
                </ul>
            </nav>

            <!-- Поиск -->
            <div class="header__search">
                <form action="/search.php" method="GET" class="search-form">
                    <input type="search" name="q" placeholder="Поиск тарифов..." 
                           class="search-form__input" autocomplete="off"
                           value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
                           aria-label="Поиск по сайту">
                    <button type="submit" class="search-form__btn" aria-label="Искать"><span class="icon icon--search" aria-hidden="true"></span></button>
                </form>
                <div class="search-results" id="search-results" hidden></div>
            </div>

            <!-- Действия пользователя -->
            <div class="header__actions">
                <label class="header__action-btn theme-control" title="Тема оформления">
                    <span class="icon icon--theme" aria-hidden="true"></span>
                    <select data-theme-picker aria-label="Тема оформления">
                        <option value="system">Как в системе</option>
                        <option value="light">Светлая</option>
                        <option value="dark">Тёмная</option>
                    </select>
                </label>
                <!-- Избранное -->
                <?php if (is_logged_in()): ?>
                <a href="/favorites.php" class="header__action-btn" title="Избранное" aria-label="Избранное">
                    <span class="icon icon--heart" aria-hidden="true"></span>
                </a>
                <?php endif; ?>

                <!-- Корзина -->
                <a href="/cart.php" class="header__action-btn header__cart-btn" title="Корзина" aria-label="Корзина">
                    <span class="icon icon--cart" aria-hidden="true"></span>
                    <span class="badge" id="cart-badge" <?= $cart_count > 0 ? '' : 'hidden' ?>>
                        <?= $cart_count ?>
                    </span>
                </a>

                <!-- Аутентификация -->
                <?php if (is_logged_in()): ?>
                    <?php $user = get_current_user_data(); ?>
                    <div class="header__user-menu">
                        <button type="button" class="header__user-btn" aria-expanded="false" aria-controls="header-user-links">
                            <span class="icon icon--user" aria-hidden="true"></span> <?= htmlspecialchars($user['name'] ?? 'Профиль') ?>
                        </button>
                        <div class="user-dropdown" id="header-user-links" hidden>
                            <a href="/profile.php" class="user-dropdown__item">Личный кабинет</a>
                            <a href="/orders.php" class="user-dropdown__item">Мои заказы</a>
                            <a href="/my-bookings.php" class="user-dropdown__item">Мои бронирования</a>
                            <?php if (is_admin()): ?>
                                <a href="/admin/" class="user-dropdown__item user-dropdown__item--admin">Админ-панель</a>
                            <?php endif; ?>
                            <hr class="user-dropdown__divider">
                            <a href="/logout.php" class="user-dropdown__item user-dropdown__item--logout">Выйти</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="/login.php" class="btn btn--outline btn--small">Войти</a>
                    <a href="/register.php" class="btn btn--primary btn--small">Регистрация</a>
                <?php endif; ?>
            </div>

            <!-- Бургер-меню (мобильная версия) -->
            <button class="burger" id="burger-btn" aria-label="Открыть меню" aria-expanded="false">
                <span class="burger__line"></span>
                <span class="burger__line"></span>
                <span class="burger__line"></span>
            </button>
        </div>
    </header>

    <!-- Flash-сообщения -->
    <?php if ($flash = get_flash_message()): ?>
    <div class="flash-message flash-message--<?= $flash['type'] ?>" role="alert">
        <div class="container">
            <span><?= htmlspecialchars($flash['message']) ?></span>
            <button class="flash-message__close" aria-label="Закрыть">✕</button>
        </div>
    </div>
    <?php endif; ?>

    <!-- Хлебные крошки -->
    <?php if (!empty($breadcrumbs)): ?>
    <nav class="breadcrumbs" aria-label="Хлебные крошки">
        <div class="container">
            <ol class="breadcrumbs__list">
                <li class="breadcrumbs__item"><a href="/">Главная</a></li>
                <?php foreach ($breadcrumbs as $crumb): ?>
                    <?php if (isset($crumb['url'])): ?>
                        <li class="breadcrumbs__item"><a href="<?= $crumb['url'] ?>"><?= htmlspecialchars($crumb['title']) ?></a></li>
                    <?php else: ?>
                        <li class="breadcrumbs__item breadcrumbs__item--active" aria-current="page"><?= htmlspecialchars($crumb['title']) ?></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ol>
        </div>
    </nav>
    <?php endif; ?>

    <main id="main-content">
