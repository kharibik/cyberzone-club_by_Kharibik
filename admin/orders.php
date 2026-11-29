<?php
$admin_title = 'Управление заказами';
require_once __DIR__ . '/admin_header.php';

// Смена статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    if (verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $order_id = (int)($_POST['order_id'] ?? 0);
        $new_status = clean_input($_POST['status'] ?? '');
        if (in_array($new_status, ['new', 'confirmed', 'completed', 'cancelled'])) {
            query("UPDATE orders SET status = ? WHERE id = ?", [$new_status, $order_id]);
            set_flash_message('success', 'Статус заказа #' . $order_id . ' изменен на «' . $new_status . '».');
        }
        redirect('/admin/orders.php');
    }
}

$orders = queryAll("
    SELECT o.*, COUNT(oi.id) AS items_count 
    FROM orders o 
    LEFT JOIN order_items oi ON o.id = oi.order_id 
    GROUP BY o.id 
    ORDER BY o.created_at DESC
");
?>

<div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); overflow:hidden;">
    <table class="cart-table" style="margin-bottom:0;" aria-label="Все заказы">
        <thead>
            <tr>
                <th>ID</th>
                <th>Клиент</th>
                <th>Телефон</th>
                <th>Сумма</th>
                <th>Оплата</th>
                <th>Статус</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $ord): ?>
                <tr>
                    <td><strong>#<?= (int)$ord['id'] ?></strong></td>
                    <td><strong><?= e($ord['name']) ?></strong></td>
                    <td><?= e($ord['phone']) ?></td>
                    <td style="font-weight:700; color:var(--secondary);"><?= e(format_price($ord['total_sum'])) ?></td>
                    <td><?= e($ord['delivery_method'] === 'online' ? 'Онлайн' : 'В клубе') ?></td>
                    <td>
                        <!-- Форма быстрой смены статуса -->
                        <form action="/admin/orders.php" method="POST" style="margin:0;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="order_id" value="<?= (int)$ord['id'] ?>">
                            <select name="status" class="form-select" onchange="this.form.submit()" style="padding:4px 8px; font-size:0.85rem; width:auto;">
                                <option value="new" <?= $ord['status'] === 'new' ? 'selected' : '' ?>>Новый</option>
                                <option value="confirmed" <?= $ord['status'] === 'confirmed' ? 'selected' : '' ?>>Оплачен</option>
                                <option value="completed" <?= $ord['status'] === 'completed' ? 'selected' : '' ?>>Выполнен</option>
                                <option value="cancelled" <?= $ord['status'] === 'cancelled' ? 'selected' : '' ?>>Отменен</option>
                            </select>
                        </form>
                    </td>
                    <td><?= e(date('d.m.Y H:i', strtotime($ord['created_at']))) ?></td>
                    <td>
                        <a href="/admin/order_detail.php?id=<?= (int)$ord['id'] ?>" class="btn btn--outline btn--small">
                            Детали
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>