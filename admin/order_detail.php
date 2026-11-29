<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
require_once __DIR__ . '/../init.php';
require_admin();

$order = queryOne("SELECT * FROM orders WHERE id = ?", [$id]);
if (!$order) {
    set_flash_message('error', 'Заказ не найден.');
    redirect('/admin/orders.php');
}

$items = queryAll("
    SELECT oi.*, p.name AS product_name, p.image 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
", [$id]);

$admin_title = 'Заказ #' . $order['id'];
require_once __DIR__ . '/admin_header.php';
?>

<div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:32px; max-width:800px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 style="font-size:1.4rem; font-weight:800;">Информация о заказе #<?= (int)$order['id'] ?></h2>
        <a href="/admin/orders.php" class="btn btn--outline btn--small">← К списку заказов</a>
    </div>

    <div style="background:var(--bg-input); padding:20px; border-radius:var(--radius-md); margin-bottom:28px; display:grid; grid-template-columns:1fr 1fr; gap:16px;">
        <div>Клиент: <strong><?= e($order['name']) ?></strong></div>
        <div>Телефон: <strong><?= e($order['phone']) ?></strong></div>
        <div>Дата: <strong><?= e(format_date($order['created_at'])) ?></strong></div>
        <div>Оплата: <strong><?= e($order['delivery_method'] === 'online' ? 'Онлайн-оплата' : 'В клубе') ?></strong></div>
    </div>

    <h3 style="font-size:1.15rem; margin-bottom:16px;">Позиции заказа</h3>
    <table class="cart-table" style="margin-bottom:24px;" aria-label="Позиции заказа">
        <thead>
            <tr>
                <th>Товар</th>
                <th>Цена</th>
                <th>Кол-во</th>
                <th>Итого</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td><?= e($it['product_name']) ?></td>
                    <td><?= e(format_price($it['price_at_order'])) ?></td>
                    <td><?= (int)$it['quantity'] ?> шт.</td>
                    <td style="color:var(--secondary); font-weight:700;"><?= e(format_price($it['price_at_order'] * $it['quantity'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border-color); padding-top:20px; font-size:1.3rem;">
        <span>Общая сумма:</span>
        <strong style="color:var(--secondary); font-size:1.6rem;"><?= e(format_price($order['total_sum'])) ?></strong>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>