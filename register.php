<?php
$page_title = 'Регистрация аккаунта';
$page_description = 'Создайте аккаунт в компьютерном клубе CyberZone: копите бонусы, бронируйте любимые ПК онлайн и участвуйте в турнирах.';
$breadcrumbs = [
    ['title' => 'Регистрация']
];
require_once __DIR__ . '/init.php';

require_guest();

$errors = [];
$name = '';
$email = '';
$phone = '';
$agree = false;
$return_url = local_return_url($_POST['redirect'] ?? $_GET['redirect'] ?? null, '/profile.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $errors['csrf'] = 'Ошибка проверки безопасности (CSRF). Пожалуйста, обновите страницу.';
    } else {
        $name = clean_input($_POST['name'] ?? '');
        $email = clean_input($_POST['email'] ?? '');
        $phone = clean_input($_POST['phone'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        $password_confirm = (string)($_POST['password_confirm'] ?? '');
        $agree = isset($_POST['agree']);

        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            $errors['name'] = 'Имя должно содержать от 2 до 100 символов.';
        }
        if (strlen($email) > 255 || !validate_email($email)) {
            $errors['email'] = 'Введите корректный адрес электронной почты.';
        } else {
            // Проверка уникальности e-mail
            $existing = queryOne("SELECT id FROM users WHERE email = ?", [$email]);
            if ($existing) {
                $errors['email'] = 'Пользователь с таким e-mail уже зарегистрирован в системе.';
            }
        }
        $normalized_phone = preg_replace('/[().\s-]/u', '', $phone);
        if (!preg_match('/^\+?[0-9]{10,15}$/D', $normalized_phone ?? '')) {
            $errors['phone'] = 'Введите корректный номер телефона (например, +7 (999) 123-45-67).';
        }
        if (strlen($password) > 72 || str_contains($password, "\0")) {
            $errors['password'] = 'Пароль превышает допустимый размер или содержит недопустимый символ.';
        } elseif (!validate_password($password)) {
            $errors['password'] = 'Пароль должен содержать минимум 8 символов, включая заглавную букву и хотя бы одну цифру.';
        }
        if ($password !== $password_confirm) {
            $errors['password_confirm'] = 'Введенные пароли не совпадают.';
        }
        if (!$agree) {
            $errors['agree'] = 'Для продолжения необходимо дать согласие на обработку персональных данных.';
        }

        if (empty($errors)) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $db = getDB();
            try {
                $stmt = $db->prepare("
                    INSERT INTO users (name, email, phone, password_hash, role, is_blocked, created_at)
                    VALUES (?, ?, ?, ?, 'user', 0, NOW())
                ");
                $stmt->execute([$name, $email, $normalized_phone, $hash]);
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$db->lastInsertId();
                $_SESSION['user_name'] = $name;
                $_SESSION['user_role'] = 'user';
                $_SESSION['user_email'] = $email;

                set_flash_message('success', 'Поздравляем с успешной регистрацией в CyberZone!');
                redirect($return_url);
            } catch (PDOException $exception) {
                if ((int)($exception->errorInfo[1] ?? 0) !== 1062) {
                    handle_db_error($exception);
                }
                $errors['email'] = 'Пользователь с таким e-mail уже зарегистрирован в системе.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section" style="max-width:540px;">
    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:40px 32px;">
        <h1 style="font-size:2rem; font-weight:800; margin-bottom:8px; text-align:center;">Регистрация</h1>
        <p style="color:var(--text-secondary); text-align:center; margin-bottom:28px;">Создайте личный профиль игрока</p>

        <?php if (!empty($errors['csrf'])): ?>
            <div class="flash-message flash-message--error" style="margin-bottom:20px; padding:12px; border-radius:var(--radius-md);">
                <?= e($errors['csrf']) ?>
            </div>
        <?php endif; ?>

        <form action="/register.php" method="POST" id="register-form" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="redirect" value="<?= e($return_url) ?>">

            <div class="form-group">
                <label for="reg-name" class="form-label form-label--required">Имя</label>
                <input type="text" id="reg-name" name="name" class="form-input <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= e($name) ?>" placeholder="Иван" required>
                <?php if (isset($errors['name'])): ?>
                    <span class="form-error"><?= e($errors['name']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="reg-email" class="form-label form-label--required">E-mail</label>
                <input type="email" id="reg-email" name="email" class="form-input <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($email) ?>" placeholder="gamer@mail.ru" required>
                <?php if (isset($errors['email'])): ?>
                    <span class="form-error"><?= e($errors['email']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="reg-phone" class="form-label form-label--required">Телефон</label>
                <input type="tel" id="reg-phone" name="phone" class="form-input <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" value="<?= e($phone) ?>" placeholder="+7 (999) 123-45-67" required>
                <?php if (isset($errors['phone'])): ?>
                    <span class="form-error"><?= e($errors['phone']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="reg-password" class="form-label form-label--required">Пароль</label>
                <input type="password" id="reg-password" name="password" class="form-input <?= isset($errors['password']) ? 'is-invalid' : '' ?>" placeholder="Минимум 8 знаков, заглавная и цифра" required>
                <?php if (isset($errors['password'])): ?>
                    <span class="form-error"><?= e($errors['password']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="reg-password-confirm" class="form-label form-label--required">Повторите пароль</label>
                <input type="password" id="reg-password-confirm" name="password_confirm" class="form-input <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>" required>
                <?php if (isset($errors['password_confirm'])): ?>
                    <span class="form-error"><?= e($errors['password_confirm']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-checkbox">
                    <input type="checkbox" name="agree" value="1" required <?= $agree ? 'checked' : '' ?>>
                    <span>Я даю согласие на обработку персональных данных в соответствии с <a href="/privacy.php" target="_blank">политикой конфиденциальности</a></span>
                </label>
                <?php if (isset($errors['agree'])): ?>
                    <span class="form-error"><?= e($errors['agree']) ?></span>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn--primary btn--large btn--block" style="margin-top:20px;">
                Зарегистрироваться
            </button>
        </form>

        <p style="text-align:center; color:var(--text-secondary); margin-top:24px; font-size:0.95rem;">
            Уже есть аккаунт? <a href="/login.php?redirect=<?= urlencode($return_url) ?>">Войти в клуб</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
