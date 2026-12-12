<?php
$page_title = 'Мои бронирования';
$page_description = 'История бронирований игровых мест в CyberZone.';
$breadcrumbs = [
    ['title' => 'Личный кабинет', 'url' => '/profile.php'],
    ['title' => 'Мои бронирования']
];
require_once __DIR__ . '/init.php';

require_login();

$user_id = get_current_user_id();

// Отмена брони
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cancel') {
    if (verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $booking_id = (int)($_POST['booking_id'] ?? 0);
        query("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_id = ?", [$booking_id, $user_id]);
        set_flash_message('warning', 'Бронирование отменено.');
        redirect('/my-bookings.php');
    }
}

$bookings = queryAll("
    SELECT b.*, s.name AS station_name, s.zone, p.name AS tariff_name, p.price 
    FROM bookings b 
    JOIN stations s ON b.station_number = s.id 
    LEFT JOIN products p ON b.tariff_id = p.id 
    WHERE b.user_id = ? 
    ORDER BY b.date DESC, b.time_start DESC
", [$user_id]);

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section">
    <div class="section__header" style="text-align:left; margin-bottom:32px;">
        <h1 class="section__title" style="margin-bottom:8px;">Мои бронирования мест</h1>
        <p class="section__subtitle">Управление активными и завершенными бронями игровых станций</p>
    </div>

    <?php if (empty($bookings)): ?>
        <div class="empty-state">
            <div class="empty-state__icon"><span class="icon icon--calendar" aria-hidden="true"></span></div>
            <h2 class="empty-state__title">Бронирований пока нет</h2>
            <p class="empty-state__desc">Забронируйте любимое игровое место заранее, чтобы оно гарантированно ждало вас!</p>
            <a href="/booking.php" class="btn btn--primary">Забронировать ПК</a>
        </div>
    <?php else: ?>
        <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); overflow:hidden;">
            <table class="cart-table" style="margin-bottom:0;" aria-label="Список бронирований">
                <thead>
                    <tr>
                        <th>№</th>
                        <th>Место</th>
                        <th>Зона</th>
                        <th>Дата</th>
                        <th>Интервал</th>
                        <th>Тариф</th>
                        <th>Статус</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><strong>#<?= (int)$b['id'] ?></strong></td>
                            <td><strong><?= e($b['station_name']) ?></strong></td>
                            <td><span class="badge badge--popular"><?= e($b['zone']) ?></span></td>
                            <td><?= e(date('d.m.Y', strtotime($b['date']))) ?></td>
                        <td>
                            <?= e(substr($b['time_start'], 0, 5)) ?> — <?= e(substr($b['time_end'], 0, 5)) ?>
                            <?= $b['time_end'] <= $b['time_start'] ? ' (следующий день)' : '' ?>
                        </td>
                            <td><?= e($b['tariff_name'] ?? 'Часовой') ?></td>
                            <td>
                                <?php if ($b['status'] === 'confirmed'): ?>
                                    <span class="badge" style="background:var(--success); color:#000;">Подтверждена</span>
                                <?php elseif ($b['status'] === 'pending'): ?>
                                    <span class="badge" style="background:var(--warning); color:#000;">Ожидает</span>
                                <?php elseif ($b['status'] === 'active'): ?>
                                    <span class="badge" style="background:var(--info); color:#000;">Идёт сессия</span>
                                <?php elseif ($b['status'] === 'completed'): ?>
                                    <span class="badge" style="background:var(--info); color:#000;">Завершена</span>
                                <?php else: ?>
                                    <span class="badge" style="background:var(--danger); color:#fff;">Отменена</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($b['status'] === 'pending' || $b['status'] === 'confirmed'): ?>
                                    <form action="/my-bookings.php" method="POST" style="margin:0;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="cancel">
                                        <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
                                        <button type="submit" class="btn btn--outline btn--small" style="color:var(--danger);" onclick="return confirm('Отменить данную бронь?');">
                                            Отменить
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span style="color:var(--text-muted); font-size:0.85rem;">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
