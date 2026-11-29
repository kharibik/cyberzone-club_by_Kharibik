<?php
$page_title = 'Восстановление пароля';
$page_description = 'Восстановление доступа к аккаунту компьютерного клуба CyberZone.';
$breadcrumbs = [
    ['title' => 'Вход', 'url' => '/login.php'],
    ['title' => 'Восстановление пароля']
];
require_once __DIR__ . '/init.php';

require_guest();

$message = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $message = 'Ошибка безопасности CSRF. Обновите страницу.';
    } else {
        $email = clean_input($_POST['email'] ?? '');
        if (!validate_email($email)) {
            $message = 'Введите корректный адрес электронной почты.';
        } else {
            // Имитация отправки ссылки для сброса пароля (требование ТЗ)
            $message = 'Если аккаунт с e-mail «' . e($email) . '» зарегистрирован, мы отправили инструкцию со ссылкой для смены пароля.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section" style="max-width:480px;">
    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:40px 32px;">
        <h1 style="font-size:2rem; font-weight:800; margin-bottom:8px; text-align:center;">Сброс пароля</h1>
        <p style="color:var(--text-secondary); text-align:center; margin-bottom:28px;">Укажите ваш e-mail для получения ссылки</p>

        <?php if ($message): ?>
            <div class="flash-message flash-message--info" style="margin-bottom:20px; padding:16px; border-radius:var(--radius-md);">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form action="/reset-password.php" method="POST">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="reset-email" class="form-label form-label--required">Электронная почта (E-mail)</label>
                <input type="email" id="reset-email" name="email" class="form-input" value="<?= e($email) ?>" placeholder="user@mail.ru" required>
            </div>

            <button type="submit" class="btn btn--primary btn--large btn--block" style="margin-top:20px;">
                Отправить ссылку
            </button>
        </form>

        <p style="text-align:center; color:var(--text-secondary); margin-top:24px; font-size:0.95rem;">
            Вспомнили пароль? <a href="/login.php">Вернуться ко входу</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>