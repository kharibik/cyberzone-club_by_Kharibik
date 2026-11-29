<?php
require_once __DIR__ . '/init.php';

require_login();

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($order_id <= 0) {
    redirect('/orders.php');
}

// Защита от подмены ID (IDOR): обычный пользователь может просматривать ТОЛЬКО свои заказы, админ — любые
if (is_admin()) {
    $order = queryOne("SELECT * FROM orders WHERE id = ?", [$order_id]);
} else {
    $order = queryOne("SELECT * FROM orders WHERE id = ? AND user_id = ?", [$order_id, get_current_user_id()]);
}

if (!$order) {
    http_response_code(404);
    $page_title = 'Заказ не найден';
    require_once __DIR__ . '/404.php';
    exit;
}

$items = queryAll("
    SELECT oi.*, p.name AS product_name, p.image 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
", [$order_id]);

$page_title = 'Заказ №' . $order['id'];
$page_description = 'Подробная информация о заказе №' . $order['id'];
$breadcrumbs = [
    ['title' => 'Личный кабинет', 'url' => '/profile.php'],
    ['title' => 'Мои заказы', 'url' => '/orders.php'],
    ['title' => 'Заказ №' . $order['id']]
];

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section" style="max-width:800px;">
    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:36px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
            <h1 style="font-size:1.8rem; font-weight:800; margin:0;">Заказ №<?= (int)$order['id'] ?></h1>
            <div>
                <?php if ($order['status'] === 'new'): ?>
                    <span class="badge" style="background:var(--info); color:#000; font-size:0.85rem; padding:6px 12px;">Новый</span>
                <?php elseif ($order['status'] === 'confirmed'): ?>
                    <span class="badge" style="background:var(--warning); color:#000; font-size:0.85rem; padding:6px 12px;">Оплачен</span>
                <?php elseif ($order['status'] === 'completed'): ?>
                    <span class="badge" style="background:var(--success); color:#000; font-size:0.85rem; padding:6px 12px;">Выполнен</span>
                <?php else: ?>
                    <span class="badge" style="background:var(--danger); color:#fff; font-size:0.85rem; padding:6px 12px;">Отменен</span>
                <?php endif; ?>
            </div>
        </div>

        <div style="background:var(--bg-input); border-radius:var(--radius-md); padding:20px; margin-bottom:28px;">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; font-size:0.95rem;">
                <div><span style="color:var(--text-muted);">Дата:</span> <strong><?= e(format_date($order['created_at'])) ?></strong></div>
                <div><span style="color:var(--text-muted);">Имя:</span> <strong><?= e($order['name']) ?></strong></div>
                <div><span style="color:var(--text-muted);">Телефон:</span> <strong><?= e($order['phone']) ?></strong></div>
                <div><span style="color:var(--text-muted);">Способ оплаты:</span> <strong><?= e($order['delivery_method'] === 'online' ? 'Онлайн-оплата' : 'Оплата в клубе') ?></strong></div>
            </div>
        </div>

        <h2 style="font-size:1.25rem; font-weight:700; margin-bottom:16px;">Состав заказа</h2>
        <table class="cart-table" style="margin-bottom:24px;" aria-label="Состав заказа">
            <thead>
                <tr>
                    <th>Наименование</th>
                    <th>Цена</th>
                    <th>Кол-во</th>
                    <th>Итого</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): 
                    $subtotal = $item['price_at_order'] * $item['quantity'];
                ?>
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:12px;">
                                <img src="<?= e(get_product_image($item['image'])) ?>" alt="<?= e($item['product_name']) ?>" style="width:48px; height:48px; object-fit:cover; border-radius:var(--radius-sm);">
                                <strong><?= e($item['product_name']) ?></strong>
                            </div>
                        </td>
                        <td><?= e(format_price($item['price_at_order'])) ?></td>
                        <td><?= (int)$item['quantity'] ?> шт.</td>
                        <td style="font-weight:700; color:var(--secondary);"><?= e(format_price($subtotal)) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="display:flex; justify-content:space-between; align-items:center; font-size:1.3rem; border-top:1px solid var(--border-color); padding-top:20px;">
            <span>Итого к оплате:</span>
            <strong style="color:var(--secondary); font-size:1.6rem;"><?= e(format_price($order['total_sum'])) ?></strong>
        </div>

        <div style="margin-top:32px;">
            <a href="/orders.php" class="btn btn--outline">← Вернуться к списку заказов</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>