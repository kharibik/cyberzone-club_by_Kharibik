<?php
$admin_title = 'Сводка и статистика';
require_once __DIR__ . '/admin_header.php';

// Метрики
$total_revenue = (float)queryColumn("SELECT SUM(total_sum) FROM orders WHERE status IN ('confirmed', 'completed')");
$total_orders = (int)queryColumn("SELECT COUNT(*) FROM orders");
$new_orders = (int)queryColumn("SELECT COUNT(*) FROM orders WHERE status = 'new'");
$total_users = (int)queryColumn("SELECT COUNT(*) FROM users");
$pending_reviews = (int)queryColumn("SELECT COUNT(*) FROM reviews WHERE is_moderated = 0");
$unread_feedback = (int)queryColumn("SELECT COUNT(*) FROM feedback WHERE is_read = 0");

// Последние заказы
$recent_orders = queryAll("
    SELECT o.*, u.name as customer_name 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC 
    LIMIT 5
");

// Последние обращения
$recent_feedback = queryAll("SELECT * FROM feedback ORDER BY created_at DESC LIMIT 5");
?>

<!-- Карточки ключевых показателей -->
<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:20px; margin-bottom:36px;">
    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:20px;">
        <span style="color:var(--text-muted); font-size:0.85rem; text-transform:uppercase;">Выручка клуба</span>
        <div style="font-size:1.8rem; font-weight:800; color:var(--success); margin:6px 0;"><?= e(format_price($total_revenue)) ?></div>
        <span style="color:var(--text-secondary); font-size:0.8rem;">По оплаченным заказам</span>
    </div>

    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:20px;">
        <span style="color:var(--text-muted); font-size:0.85rem; text-transform:uppercase;">Всего заказов</span>
        <div style="font-size:1.8rem; font-weight:800; color:var(--secondary); margin:6px 0;"><?= $total_orders ?></div>
        <span style="color:var(--warning); font-size:0.8rem;">Новых в обработке: <?= $new_orders ?></span>
    </div>

    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:20px;">
        <span style="color:var(--text-muted); font-size:0.85rem; text-transform:uppercase;">Пользователей в базе</span>
        <div style="font-size:1.8rem; font-weight:800; color:var(--primary); margin:6px 0;"><?= $total_users ?></div>
        <a href="/admin/users.php" style="font-size:0.8rem;">Управление аккаунтами →</a>
    </div>

    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:20px;">
        <span style="color:var(--text-muted); font-size:0.85rem; text-transform:uppercase;">Требуют внимания</span>
        <div style="font-size:1.8rem; font-weight:800; color:var(--danger); margin:6px 0;"><?= $pending_reviews + $unread_feedback ?></div>
        <span style="color:var(--text-secondary); font-size:0.8rem;">Отзывы: <?= $pending_reviews ?> | Заявки: <?= $unread_feedback ?></span>
    </div>
</div>

<!-- Таблицы активности -->
<div style="display:grid; grid-template-columns: 1.2fr 0.8fr; gap:32px; align-items:start;">
    <!-- Последние заказы -->
    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:24px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <h2 style="font-size:1.2rem; font-weight:700;">Последние заказы</h2>
            <a href="/admin/orders.php" class="btn btn--outline btn--small">Все заказы</a>
        </div>
        <table class="cart-table" style="font-size:0.9rem;" aria-label="Последние заказы">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Клиент</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Дата</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_orders as $ord): ?>
                    <tr>
                        <td><strong>#<?= (int)$ord['id'] ?></strong></td>
                        <td><?= e($ord['name'] ?: $ord['customer_name']) ?></td>
                        <td style="color:var(--secondary); font-weight:700;"><?= e(format_price($ord['total_sum'])) ?></td>
                        <td>
                            <?php if ($ord['status'] === 'new'): ?>
                                <span class="badge" style="background:var(--info); color:#000;">Новый</span>
                            <?php elseif ($ord['status'] === 'confirmed'): ?>
                                <span class="badge" style="background:var(--warning); color:#000;">Оплачен</span>
                            <?php elseif ($ord['status'] === 'completed'): ?>
                                <span class="badge" style="background:var(--success); color:#000;">Выполнен</span>
                            <?php else: ?>
                                <span class="badge" style="background:var(--danger); color:#fff;">Отменен</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e(date('d.m H:i', strtotime($ord['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Новые обращения -->
    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:24px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <h2 style="font-size:1.2rem; font-weight:700;">Свежие заявки</h2>
            <a href="/admin/feedback.php" class="btn btn--outline btn--small">Все заявки</a>
        </div>
        <div style="display:flex; flex-direction:column; gap:12px;">
            <?php foreach ($recent_feedback as $fb): ?>
                <div style="background:var(--bg-input); padding:12px 16px; border-radius:var(--radius-sm); border-left:3px solid <?= $fb['is_read'] ? 'var(--border-color)' : 'var(--primary)' ?>;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                        <strong style="font-size:0.9rem;"><?= e($fb['name']) ?></strong>
                        <span style="font-size:0.75rem; color:var(--text-muted);"><?= e(date('d.m H:i', strtotime($fb['created_at']))) ?></span>
                    </div>
                    <span style="color:var(--secondary); font-size:0.8rem; display:block; margin-bottom:4px;"><?= e($fb['subject']) ?></span>
                    <p style="color:var(--text-secondary); font-size:0.85rem; margin:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                        <?= e($fb['message']) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>