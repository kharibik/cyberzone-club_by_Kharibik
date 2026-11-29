<?php
$page_title = 'Оформление заказа';
$page_description = 'Оформление заказа услуг и тарифов компьютерного клуба CyberZone.';
$breadcrumbs = [
    ['title' => 'Корзина', 'url' => '/cart.php'],
    ['title' => 'Оформление заказа']
];
require_once __DIR__ . '/init.php';

$cart = get_cart();
if (empty($cart)) {
    set_flash_message('warning', 'Ваша корзина пуста.');
    redirect('/cart.php');
}

$user = get_current_user_data();
$errors = [];
$name = $user['name'] ?? '';
$email = $user['email'] ?? '';
$phone = $user['phone'] ?? '';
$payment_method = 'online';
$comment = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $errors['csrf'] = 'Ошибка проверки CSRF-токена. Пожалуйста, отправьте форму повторно.';
    } else {
        $name = clean_input($_POST['name'] ?? '');
        $email = clean_input($_POST['email'] ?? '');
        $phone = clean_input($_POST['phone'] ?? '');
        $payment_method = clean_input($_POST['payment_method'] ?? 'online');
        $comment = clean_input($_POST['comment'] ?? '');

        if (mb_strlen($name) < 2) {
            $errors['name'] = 'Укажите ваше имя (не менее 2 символов).';
        }
        if (!validate_email($email)) {
            $errors['email'] = 'Введите корректный адрес электронной почты.';
        }
        if (!validate_phone($phone)) {
            $errors['phone'] = 'Введите корректный номер телефона (например, +7 (999) 123-45-67).';
        }
        if (!in_array($payment_method, ['online', 'cash', 'card_club'])) {
            $payment_method = 'online';
        }

        if (empty($errors)) {
            $total_sum = get_cart_total();
            $user_id = is_logged_in() ? get_current_user_id() : null;

            // Если не авторизован, попробуем привязать по e-mail
            if (!$user_id) {
                $existing_user = queryOne("SELECT id FROM users WHERE email = ?", [$email]);
                if ($existing_user) {
                    $user_id = (int)$existing_user['id'];
                }
            }

            try {
                $pdo = getDB();
                $pdo->beginTransaction();

                // 1. Создание заказа
                $order_id = insertAndGetId("
                    INSERT INTO orders (user_id, total_sum, status, delivery_method, phone, name, created_at) 
                    VALUES (?, ?, 'new', ?, ?, ?, NOW())
                ", [
                    $user_id,
                    $total_sum,
                    $payment_method,
                    $phone,
                    $name
                ]);

                // 2. Добавление состава заказа
                foreach ($cart as $item) {
                    query("
                        INSERT INTO order_items (order_id, product_id, quantity, price_at_order) 
                        VALUES (?, ?, ?, ?)
                    ", [
                        $order_id,
                        (int)$item['product_id'],
                        (int)$item['quantity'],
                        (float)$item['price']
                    ]);
                }

                $pdo->commit();

                // Очищаем корзину после успешного сохранения
                clear_cart();
                set_flash_message('success', 'Заказ №' . $order_id . ' успешно оформлен!');
                redirect('/order-success.php?id=' . $order_id);

            } catch (Exception $e) {
                if (isset($pdo) && $pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                handle_db_error($e);
            }
        }
    }
}

$total_sum = get_cart_total();
require_once __DIR__ . '/includes/header.php';
?>

<div class="container section">
    <div class="section__header" style="text-align:left; margin-bottom:32px;">
        <h1 class="section__title" style="margin-bottom:8px;">Оформление заказа</h1>
        <p class="section__subtitle">Заполните контактные данные для бронирования и оплаты выбранных услуг</p>
    </div>

    <?php if (!empty($errors['csrf'])): ?>
        <div class="flash-message flash-message--error" style="margin-bottom:24px; padding:16px; border-radius:var(--radius-md);">
            <?= e($errors['csrf']) ?>
        </div>
    <?php endif; ?>

    <div style="display:grid; grid-template-columns: 1fr 380px; gap:40px; align-items:start;">
        <!-- Форма оформления -->
        <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:32px;">
            <form action="/checkout.php" method="POST" id="checkout-form" novalidate>
                <?= csrf_field() ?>

                <h2 style="font-size:1.25rem; font-weight:700; margin-bottom:20px; color:var(--text-primary);">1. Контактные данные</h2>

                <div class="form-group">
                    <label for="order-name" class="form-label form-label--required">Ваше имя</label>
                    <input type="text" id="order-name" name="name" class="form-input <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= e($name) ?>" required>
                    <?php if (isset($errors['name'])): ?>
                        <span class="form-error"><?= e($errors['name']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="order-email" class="form-label form-label--required">Электронная почта (E-mail)</label>
                    <input type="email" id="order-email" name="email" class="form-input <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($email) ?>" required>
                    <?php if (isset($errors['email'])): ?>
                        <span class="form-error"><?= e($errors['email']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="order-phone" class="form-label form-label--required">Телефон</label>
                    <input type="tel" id="order-phone" name="phone" class="form-input <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" value="<?= e($phone) ?>" placeholder="+7 (999) 000-00-00" required>
                    <?php if (isset($errors['phone'])): ?>
                        <span class="form-error"><?= e($errors['phone']) ?></span>
                    <?php endif; ?>
                </div>

                <h2 style="font-size:1.25rem; font-weight:700; margin:28px 0 16px; color:var(--text-primary);">2. Способ оплаты</h2>
                <div style="display:flex; flex-direction:column; gap:12px; margin-bottom:24px;">
                    <label class="form-checkbox" style="padding:12px; background:var(--bg-input); border-radius:var(--radius-md); border:1px solid var(--border-color);">
                        <input type="radio" name="payment_method" value="online" <?= $payment_method === 'online' ? 'checked' : '' ?>>
                        <div>
                            <strong>Банковской картой онлайн (СБП, МИР, Visa, Mastercard)</strong>
                            <p style="color:var(--text-muted); font-size:0.85rem; margin-top:2px;">Моментальное зачисление часов на аккаунт клуба</p>
                        </div>
                    </label>

                    <label class="form-checkbox" style="padding:12px; background:var(--bg-input); border-radius:var(--radius-md); border:1px solid var(--border-color);">
                        <input type="radio" name="payment_method" value="card_club" <?= $payment_method === 'card_club' ? 'checked' : '' ?>>
                        <div>
                            <strong>Картой администратору на ресепшн</strong>
                            <p style="color:var(--text-muted); font-size:0.85rem; margin-top:2px;">Оплата при входе в клуб перед посадкой</p>
                        </div>
                    </label>

                    <label class="form-checkbox" style="padding:12px; background:var(--bg-input); border-radius:var(--radius-md); border:1px solid var(--border-color);">
                        <input type="radio" name="payment_method" value="cash" <?= $payment_method === 'cash' ? 'checked' : '' ?>>
                        <div>
                            <strong>Наличными в клубе</strong>
                            <p style="color:var(--text-muted); font-size:0.85rem; margin-top:2px;">Оплата администратору наличными</p>
                        </div>
                    </label>
                </div>

                <div class="form-group">
                    <label for="order-comment" class="form-label">Комментарий к заказу (необязательно)</label>
                    <textarea id="order-comment" name="comment" class="form-textarea" rows="3" placeholder="Укажите номер ПК или пожелания по посадке..."><?= e($comment) ?></textarea>
                </div>

                <button type="submit" class="btn btn--primary btn--large btn--block" style="margin-top:20px;">
                    Подтвердить и оплатить заказ
                </button>
            </form>
        </div>

        <!-- Сводка заказа -->
        <aside class="cart-summary">
            <h2 style="font-size:1.2rem; font-weight:800; margin-bottom:16px; color:var(--text-primary);">Состав заказа</h2>
            <ul style="display:flex; flex-direction:column; gap:12px; margin-bottom:20px;">
                <?php foreach ($cart as $item): ?>
                    <li style="display:flex; justify-content:space-between; font-size:0.9rem; color:var(--text-secondary); border-bottom:1px solid var(--border-color); padding-bottom:8px;">
                        <span><?= e($item['name']) ?> × <?= (int)$item['quantity'] ?></span>
                        <strong style="color:var(--text-primary);"><?= e(format_price($item['price'] * $item['quantity'])) ?></strong>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="cart-summary__total">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span>Итого:</span>
                    <span><?= e(format_price($total_sum)) ?></span>
                </div>
            </div>
        </aside>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>