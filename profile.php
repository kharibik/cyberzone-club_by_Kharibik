<?php
$page_title = 'Личный кабинет';
$page_description = 'Управление профилем и настройками безопасности в CyberZone.';
$breadcrumbs = [
    ['title' => 'Личный кабинет']
];
require_once __DIR__ . '/init.php';

require_login();

$user = get_current_user_data();
$profile_error = '';
$profile_success = '';
$pass_error = '';
$pass_success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $profile_error = 'Ошибка безопасности (CSRF). Обновите страницу.';
    } else {
        $action = clean_input($_POST['action'] ?? '');

        // 1. Обновление личных данных
        if ($action === 'update_profile') {
            $name = clean_input($_POST['name'] ?? '');
            $phone = clean_input($_POST['phone'] ?? '');

            if (mb_strlen($name) < 2) {
                $profile_error = 'Имя должно содержать не менее 2 символов.';
            } elseif (!validate_phone($phone)) {
                $profile_error = 'Укажите корректный номер телефона.';
            } else {
                query("UPDATE users SET name = ?, phone = ? WHERE id = ?", [
                    $name, $phone, get_current_user_id()
                ]);
                $_SESSION['user_name'] = $name;
                $user['name'] = $name;
                $user['phone'] = $phone;
                $profile_success = 'Данные профиля успешно обновлены!';
            }
        }

        // 2. Смена пароля
        if ($action === 'change_password') {
            $current_pass = (string)($_POST['current_password'] ?? '');
            $new_pass = (string)($_POST['new_password'] ?? '');
            $confirm_pass = (string)($_POST['confirm_password'] ?? '');

            $db_user = queryOne("SELECT password_hash FROM users WHERE id = ?", [get_current_user_id()]);

            if (!password_verify($current_pass, $db_user['password_hash'])) {
                $pass_error = 'Текущий пароль указан неверно.';
            } elseif (!validate_password($new_pass)) {
                $pass_error = 'Новый пароль должен содержать минимум 8 символов, заглавную букву и цифру.';
            } elseif ($new_pass !== $confirm_pass) {
                $pass_error = 'Новый пароль и подтверждение не совпадают.';
            } else {
                $new_hash = password_hash($new_pass, PASSWORD_BCRYPT);
                query("UPDATE users SET password_hash = ? WHERE id = ?", [
                    $new_hash, get_current_user_id()
                ]);
                $pass_success = 'Пароль успешно изменен!';
            }
        }
    }
}

// Статистика пользователя
$orders_count = (int)queryColumn("SELECT COUNT(*) FROM orders WHERE user_id = ?", [get_current_user_id()]);
$bookings_count = (int)queryColumn("SELECT COUNT(*) FROM bookings WHERE user_id = ?", [get_current_user_id()]);

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section">
    <div class="section__header" style="text-align:left; margin-bottom:32px;">
        <h1 class="section__title" style="margin-bottom:8px;">Личный кабинет игрока</h1>
        <p class="section__subtitle">Управление личными данными, смена пароля и история заказов</p>
    </div>

    <!-- Быстрые ссылки -->
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:20px; margin-bottom:40px;">
        <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:20px; text-align:center;">
            <div style="font-size:2rem; margin-bottom:6px;"><span class="icon icon--cart" aria-hidden="true"></span></div>
            <h2 style="font-size:1.1rem; margin-bottom:4px; font-weight:700;">Мои заказы</h2>
            <p style="color:var(--text-secondary); font-size:0.9rem; margin-bottom:12px;">Оформлено: <?= $orders_count ?></p>
            <a href="/orders.php" class="btn btn--outline btn--small">Посмотреть</a>
        </div>
        <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:20px; text-align:center;">
            <div style="font-size:2rem; margin-bottom:6px;"><span class="icon icon--calendar" aria-hidden="true"></span></div>
            <h2 style="font-size:1.1rem; margin-bottom:4px; font-weight:700;">Бронирования</h2>
            <p style="color:var(--text-secondary); font-size:0.9rem; margin-bottom:12px;">Активных броней: <?= $bookings_count ?></p>
            <a href="/my-bookings.php" class="btn btn--outline btn--small">Посмотреть</a>
        </div>
        <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:20px; text-align:center;">
            <div style="font-size:2rem; margin-bottom:6px;"><span class="icon icon--heart" aria-hidden="true"></span></div>
            <h2 style="font-size:1.1rem; margin-bottom:4px; font-weight:700;">Избранное</h2>
            <p style="color:var(--text-secondary); font-size:0.9rem; margin-bottom:12px;">Сохраненные тарифы</p>
            <a href="/favorites.php" class="btn btn--outline btn--small">Перейти</a>
        </div>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:40px; align-items:start;">
        <!-- Редактирование профиля -->
        <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:32px;">
            <h2 style="font-size:1.3rem; font-weight:700; margin-bottom:20px;">Контактные данные</h2>

            <?php if ($profile_success): ?>
                <div class="flash-message flash-message--success" style="margin-bottom:20px; padding:12px; border-radius:var(--radius-md);">
                    <?= e($profile_success) ?>
                </div>
            <?php endif; ?>
            <?php if ($profile_error): ?>
                <div class="flash-message flash-message--error" style="margin-bottom:20px; padding:12px; border-radius:var(--radius-md);">
                    <?= e($profile_error) ?>
                </div>
            <?php endif; ?>

            <form action="/profile.php" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="update_profile">

                <div class="form-group">
                    <label for="prof-name" class="form-label form-label--required">Имя</label>
                    <input type="text" id="prof-name" name="name" class="form-input" value="<?= e($user['name']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="prof-email" class="form-label">E-mail (не меняется)</label>
                    <input type="email" id="prof-email" class="form-input" value="<?= e($user['email']) ?>" readonly style="opacity:0.6; cursor:not-allowed;">
                </div>

                <div class="form-group">
                    <label for="prof-phone" class="form-label form-label--required">Телефон</label>
                    <input type="tel" id="prof-phone" name="phone" class="form-input" value="<?= e($user['phone']) ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Дата регистрации</label>
                    <p style="color:var(--text-muted); font-size:0.9rem;"><?= e(format_date($user['created_at'])) ?></p>
                </div>

                <button type="submit" class="btn btn--primary">Сохранить изменения</button>
            </form>
        </div>

        <!-- Смена пароля -->
        <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:32px;">
            <h2 style="font-size:1.3rem; font-weight:700; margin-bottom:20px;">Безопасность и пароль</h2>

            <?php if ($pass_success): ?>
                <div class="flash-message flash-message--success" style="margin-bottom:20px; padding:12px; border-radius:var(--radius-md);">
                    <?= e($pass_success) ?>
                </div>
            <?php endif; ?>
            <?php if ($pass_error): ?>
                <div class="flash-message flash-message--error" style="margin-bottom:20px; padding:12px; border-radius:var(--radius-md);">
                    <?= e($pass_error) ?>
                </div>
            <?php endif; ?>

            <form action="/profile.php" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="change_password">

                <div class="form-group">
                    <label for="curr-pass" class="form-label form-label--required">Текущий пароль</label>
                    <input type="password" id="curr-pass" name="current_password" class="form-input" required>
                </div>

                <div class="form-group">
                    <label for="new-pass" class="form-label form-label--required">Новый пароль</label>
                    <input type="password" id="new-pass" name="new_password" class="form-input" placeholder="От 8 знаков, заглавная и цифра" required>
                </div>

                <div class="form-group">
                    <label for="conf-pass" class="form-label form-label--required">Повторите новый пароль</label>
                    <input type="password" id="conf-pass" name="confirm_password" class="form-input" required>
                </div>

                <button type="submit" class="btn btn--secondary">Обновить пароль</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>