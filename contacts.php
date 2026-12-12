<?php
$page_title = 'Контакты и обратная связь';
$page_description = 'Адрес, телефон, схема проезда и форма обратной связи компьютерного клуба CyberZone.';
$breadcrumbs = [
    ['title' => 'Контакты']
];
require_once __DIR__ . '/init.php';

$success = '';
$error = '';
$name = '';
$email = '';
$phone = '';
$subject = 'Вопрос по тарифам';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $error = 'Ошибка безопасности (CSRF). Обновите страницу.';
    } else {
        $name = clean_input($_POST['name'] ?? '');
        $email = clean_input($_POST['email'] ?? '');
        $phone = clean_input($_POST['phone'] ?? '');
        $subject = clean_input($_POST['subject'] ?? 'Общий вопрос');
        $message = clean_input($_POST['message'] ?? '');

        if (mb_strlen($name) < 2) {
            $error = 'Укажите ваше имя.';
        } elseif (!validate_email($email)) {
            $error = 'Введите корректный e-mail.';
        } elseif (mb_strlen($message) < 5) {
            $error = 'Текст сообщения должен быть не короче 5 символов.';
        } else {
            insertAndGetId("
                INSERT INTO feedback (name, email, phone, subject, message, is_read, created_at) 
                VALUES (?, ?, ?, ?, ?, 0, NOW())
            ", [$name, $email, $phone, $subject, $message]);

            $success = 'Спасибо за обращение! Ваше сообщение принято администрацией, мы свяжемся с вами в ближайшее время.';
            $name = '';
            $email = '';
            $phone = '';
            $message = '';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section">
    <div class="section__header" style="text-align:left; margin-bottom:40px;">
        <h1 class="section__title" style="margin-bottom:8px;">Контакты</h1>
        <p class="section__subtitle">Приходите играть или свяжитесь с нами любым удобным способом</p>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:48px; align-items:start;">
        <!-- Информация -->
        <div>
            <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:32px; margin-bottom:28px;">
                <h2 style="font-size:1.3rem; font-weight:700; margin-bottom:20px;">Наш адрес и часы работы</h2>
                <div style="display:flex; flex-direction:column; gap:16px; font-size:1rem; color:var(--text-secondary);">
                    <div><span class="icon icon--pin" aria-hidden="true"></span> <strong>Адрес:</strong> г. Москва, ул. Геймерская, д. 42 (м. Киберспортивная, 3 мин. пешком)</div>
                    <div><span class="icon icon--phone" aria-hidden="true"></span> <strong>Телефон:</strong> <a href="tel:+74951234567" style="color:var(--secondary);">+7 (495) 123-45-67</a></div>
                    <div><span class="icon icon--mail" aria-hidden="true"></span> <strong>E-mail:</strong> <a href="mailto:info@cyberzone.ru" style="color:var(--secondary);">info@cyberzone.ru</a></div>
                    <div><span class="icon icon--clock" aria-hidden="true"></span> <strong>Режим работы:</strong> Круглосуточно (24/7), без перерывов и выходных</div>
                </div>
            </div>

            <!-- Заглушка карты -->
            <div style="background:var(--bg-input); border:1px solid var(--border-color); border-radius:var(--radius-lg); height:260px; display:flex; align-items:center; justify-content:center; text-align:center; padding:20px;">
                <div>
                    <div style="font-size:2.5rem; margin-bottom:10px;"><span class="icon icon--pin" aria-hidden="true"></span></div>
                    <strong style="color:var(--text-primary);">Интерактивная карта Яндекс.Карты</strong>
                    <p style="color:var(--text-muted); font-size:0.85rem; margin-top:4px;">г. Москва, ул. Геймерская, д. 42</p>
                </div>
            </div>
        </div>

        <!-- Форма обратной связи -->
        <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:32px;">
            <h2 style="font-size:1.3rem; font-weight:700; margin-bottom:20px;">Напишите нам</h2>

            <?php if ($success): ?>
                <div class="flash-message flash-message--success" style="margin-bottom:20px; padding:12px; border-radius:var(--radius-md);">
                    <?= e($success) ?>
                </div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="flash-message flash-message--error" style="margin-bottom:20px; padding:12px; border-radius:var(--radius-md);">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form action="/contacts.php" method="POST" id="feedback-form">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="fb-name" class="form-label form-label--required">Ваше имя</label>
                    <input type="text" id="fb-name" name="name" class="form-input" value="<?= e($name) ?>" required>
                </div>

                <div class="form-group">
                    <label for="fb-email" class="form-label form-label--required">E-mail для ответа</label>
                    <input type="email" id="fb-email" name="email" class="form-input" value="<?= e($email) ?>" required>
                </div>

                <div class="form-group">
                    <label for="fb-phone" class="form-label">Телефон</label>
                    <input type="tel" id="fb-phone" name="phone" class="form-input" value="<?= e($phone) ?>" placeholder="+7 (999) 000-00-00">
                </div>

                <div class="form-group">
                    <label for="fb-subject" class="form-label form-label--required">Тема обращения</label>
                    <select id="fb-subject" name="subject" class="form-select">
                        <option value="Вопрос по тарифам">Вопрос по тарифам и бронированию</option>
                        <option value="Участие в турнире">Участие в турнирах клуба</option>
                        <option value="Буткемп и аренда">Аренда буткемпа для команды</option>
                        <option value="Отзыв или предложение">Отзыв или предложение</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="fb-message" class="form-label form-label--required">Сообщение</label>
                    <textarea id="fb-message" name="message" class="form-textarea" rows="4" required placeholder="Напишите ваш вопрос..."><?= e($message) ?></textarea>
                </div>

                <button type="submit" class="btn btn--primary btn--block">Отправить обращение</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>