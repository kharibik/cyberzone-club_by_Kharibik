<?php
$page_title = 'Вход в личный кабинет';
$page_description = 'Авторизуйтесь в компьютерном клубе CyberZone для управления бронированиями и заказами.';
$breadcrumbs = [
    ['title' => 'Авторизация']
];
require_once __DIR__ . '/init.php';

require_guest();

$error = '';
$email = '';
$redirect_url = local_return_url($_POST['redirect'] ?? $_GET['redirect'] ?? null, '/profile.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $error = 'Ошибка безопасности (неверный CSRF-токен). Обновите страницу.';
    } else {
        $email = clean_input($_POST['email'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        $remember = isset($_POST['remember']);

        $user = queryOne("SELECT * FROM users WHERE email = ?", [$email]);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $error = 'Неверный адрес электронной почты или пароль.';
        } elseif ((int)$user['is_blocked'] === 1) {
            $error = 'Ваш аккаунт заблокирован администратором клуба за нарушение правил.';
        } else {
            // Успешный вход
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_email'] = $user['email'];

            if ($remember) {
                // Продление времени жизни сессии
                ini_set('session.cookie_lifetime', 60 * 60 * 24 * 30); // 30 дней
            }

            set_flash_message('success', 'С возвращением, ' . $user['name'] . '!');

            // Безопасный редирект
            redirect($user['role'] === 'admin' && $redirect_url === '/profile.php' ? '/admin/' : $redirect_url);
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section" style="max-width:480px;">
    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:40px 32px;">
        <h1 style="font-size:2rem; font-weight:800; margin-bottom:8px; text-align:center;">Вход в аккаунт</h1>
        <p style="color:var(--text-secondary); text-align:center; margin-bottom:28px;">Добро пожаловать в CyberZone</p>

        <?php if ($error): ?>
            <div class="flash-message flash-message--error" style="margin-bottom:20px; padding:12px; border-radius:var(--radius-md);">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form action="/login.php" method="POST" id="login-form">
            <?= csrf_field() ?>
            <input type="hidden" name="redirect" value="<?= e($redirect_url) ?>">

            <div class="form-group">
                <label for="login-email" class="form-label form-label--required">E-mail</label>
                <input type="email" id="login-email" name="email" class="form-input" value="<?= e($email) ?>" placeholder="user@mail.ru" required>
            </div>

            <div class="form-group">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                    <label for="login-password" class="form-label form-label--required" style="margin:0;">Пароль</label>
                    <a href="/reset-password.php" style="font-size:0.85rem;">Забыли пароль?</a>
                </div>
                <input type="password" id="login-password" name="password" class="form-input" required>
            </div>

            <div class="form-group">
                <label class="form-checkbox">
                    <input type="checkbox" name="remember" value="1" checked>
                    <span>Запомнить меня на этом устройстве</span>
                </label>
            </div>

            <button type="submit" class="btn btn--primary btn--large btn--block" style="margin-top:20px;">
                Войти
            </button>
        </form>

        <p style="text-align:center; color:var(--text-secondary); margin-top:24px; font-size:0.95rem;">
            Ещё нет аккаунта? <a href="/register.php?redirect=<?= urlencode($redirect_url) ?>">Зарегистрироваться</a>
        </p>

        <div style="margin-top:24px; padding-top:20px; border-top:1px solid var(--border-color); font-size:0.85rem; color:var(--text-muted);">
            <strong>Тестовые данные для проверки (из задания):</strong><br>
            Админ: <code>admin@cyberzone.ru</code> / <code>Admin123!</code><br>
            Юзер: <code>user@mail.ru</code> / <code>User123!</code><br>
            Заблокирован: <code>blocked@mail.ru</code>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
