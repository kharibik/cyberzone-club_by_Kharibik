<?php
$page_title = 'Заказ успешно оформлен';
$page_description = 'Благодарим за оформление заказа в компьютерном клубе CyberZone!';
require_once __DIR__ . '/init.php';

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($order_id <= 0) {
    redirect('/');
}

$order = queryOne("SELECT * FROM orders WHERE id = ?", [$order_id]);
if (!$order) {
    redirect('/');
}

$order_items = queryAll("
    SELECT oi.*, p.name AS product_name, p.image 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
", [$order_id]);

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section" style="max-width:760px;">
    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:48px 36px; text-align:center;">
        <div style="font-size:4rem; margin-bottom:16px;"><span class="icon icon--check" aria-hidden="true"></span></div>
        <h1 style="font-size:2.2rem; font-weight:800; margin-bottom:12px; color:var(--text-primary);">Заказ №<?= (int)$order['id'] ?> оформлен!</h1>
        <p style="color:var(--text-secondary); font-size:1.1rem; margin-bottom:32px;">
            Спасибо, <strong><?= e($order['name']) ?></strong>! Ваша заявка принята и зарегистрирована в клубе.
        </p>

        <div style="text-align:left; background:var(--bg-input); border-radius:var(--radius-md); padding:24px; margin-bottom:32px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                <span style="color:var(--text-muted);">Дата оформления:</span>
                <strong><?= e(format_date($order['created_at'])) ?></strong>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                <span style="color:var(--text-muted);">Способ оплаты:</span>
                <strong><?= e($order['delivery_method'] === 'online' ? 'Онлайн-оплата' : 'Оплата в клубе') ?></strong>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                <span style="color:var(--text-muted);">Контактный телефон:</span>
                <strong><?= e($order['phone']) ?></strong>
            </div>
            <div style="display:flex; justify-content:space-between; border-top:1px solid var(--border-color); padding-top:10px; margin-top:10px; font-size:1.2rem;">
                <span>Итоговая сумма:</span>
                <strong style="color:var(--secondary);"><?= e(format_price($order['total_sum'])) ?></strong>
            </div>
        </div>

        <h2 style="font-size:1.3rem; margin-bottom:16px; text-align:left;">Выбранные тарифы:</h2>
        <ul style="text-align:left; list-style:none; margin-bottom:36px; display:flex; flex-direction:column; gap:8px;">
            <?php foreach ($order_items as $item): ?>
                <li style="display:flex; justify-content:space-between; padding:10px; background:var(--bg-dark); border-radius:var(--radius-sm);">
                    <span><?= e($item['product_name']) ?> × <?= (int)$item['quantity'] ?></span>
                    <strong><?= e(format_price($item['price_at_order'] * $item['quantity'])) ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>

        <div style="display:flex; justify-content:center; gap:16px; flex-wrap:wrap;">
            <?php if (is_logged_in()): ?>
                <a href="/orders.php" class="btn btn--primary">Мои заказы</a>
            <?php endif; ?>
            <a href="/" class="btn btn--outline">На главную</a>
            <a href="/catalog.php" class="btn btn--secondary">В каталог тарифов</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>