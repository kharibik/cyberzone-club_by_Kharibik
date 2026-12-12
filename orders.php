<?php
$page_title = 'Мои заказы';
$page_description = 'История покупок и заказов в компьютерном клубе CyberZone.';
$breadcrumbs = [
    ['title' => 'Личный кабинет', 'url' => '/profile.php'],
    ['title' => 'Мои заказы']
];
require_once __DIR__ . '/init.php';

require_login();

$user_id = get_current_user_id();

// Выборка заказов пользователя
$orders = queryAll("
    SELECT o.*, COUNT(oi.id) AS items_count 
    FROM orders o 
    LEFT JOIN order_items oi ON o.id = oi.order_id 
    WHERE o.user_id = ? 
    GROUP BY o.id 
    ORDER BY o.created_at DESC
", [$user_id]);

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section">
    <div class="section__header" style="text-align:left; margin-bottom:32px;">
        <h1 class="section__title" style="margin-bottom:8px;">История заказов</h1>
        <p class="section__subtitle">Здесь отображаются все оформленные вами покупки и тарифы</p>
    </div>

    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <div class="empty-state__icon"><span class="icon icon--cart" aria-hidden="true"></span></div>
            <h2 class="empty-state__title">У вас пока нет заказов</h2>
            <p class="empty-state__desc">Вы еще не приобретали услуги в нашем клубе. Ознакомьтесь с актуальными тарифами в каталоге!</p>
            <a href="/catalog.php" class="btn btn--primary">Перейти в каталог</a>
        </div>
    <?php else: ?>
        <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); overflow:hidden;">
            <table class="cart-table" style="margin-bottom:0;" aria-label="История заказов">
                <thead>
                    <tr>
                        <th>№ Заказа</th>
                        <th>Дата</th>
                        <th>Позиций</th>
                        <th>Сумма</th>
                        <th>Оплата</th>
                        <th>Статус</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $ord): ?>
                        <tr>
                            <td><strong>#<?= (int)$ord['id'] ?></strong></td>
                            <td><?= e(format_date($ord['created_at'])) ?></td>
                            <td><?= (int)$ord['items_count'] ?> шт.</td>
                            <td style="font-weight:700; color:var(--secondary);"><?= e(format_price($ord['total_sum'])) ?></td>
                            <td><?= e($ord['delivery_method'] === 'online' ? 'Онлайн' : 'В клубе') ?></td>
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
                            <td>
                                <a href="/order-detail.php?id=<?= (int)$ord['id'] ?>" class="btn btn--outline btn--small">Детали</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>