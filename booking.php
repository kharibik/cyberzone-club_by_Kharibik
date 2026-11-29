<?php
$page_title = 'Онлайн-бронирование игрового места';
$page_description = 'Бронируйте ПК и консоли в CyberZone онлайн: выбор зоны, времени и тарифа.';
$breadcrumbs = [
    ['title' => 'Бронирование']
];
require_once __DIR__ . '/init.php';

require_login();

$user = get_current_user_data();
$stations = queryAll("SELECT * FROM stations WHERE is_available = 1 ORDER BY zone, id");
$tariffs = queryAll("SELECT * FROM products WHERE is_available = 1 AND duration_hours IS NOT NULL ORDER BY price ASC");

$error = '';
$selected_station = (int)($_GET['station_id'] ?? 0);
$selected_tariff = (int)($_GET['tariff_id'] ?? 0);
$date = date('Y-m-d');
$time_start = '18:00';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $error = 'Ошибка безопасности (CSRF). Обновите страницу.';
    } else {
        $station_id = (int)($_POST['station_id'] ?? 0);
        $tariff_id = (int)($_POST['tariff_id'] ?? 0);
        $date = clean_input($_POST['date'] ?? '');
        $time_start = clean_input($_POST['time_start'] ?? '');

        if ($station_id <= 0) {
            $error = 'Выберите игровой компьютер или консоль.';
        } elseif ($tariff_id <= 0) {
            $error = 'Выберите желаемый тариф времени.';
        } elseif (empty($date) || $date < date('Y-m-d')) {
            $error = 'Выберите корректную дату бронирования (не ранее сегодня).';
        } elseif (empty($time_start)) {
            $error = 'Укажите время начала сессии.';
        } else {
            $tariff = queryOne("SELECT * FROM products WHERE id = ?", [$tariff_id]);
            $hours = (float)($tariff['duration_hours'] ?? 1);
            $start_dt = strtotime("$date $time_start:00");
            $end_dt = $start_dt + (int)($hours * 3600);
            $time_end = date('H:i:s', $end_dt);

            // Проверка занятости места на выбранное время
            $conflict = queryOne("
                SELECT id FROM bookings 
                WHERE station_number = ? AND date = ? AND status IN ('pending', 'confirmed') 
                AND ((time_start <= ? AND time_end > ?) OR (time_start < ? AND time_end >= ?))
            ", [$station_id, $date, "$time_start:00", "$time_start:00", $time_end, $time_end]);

            if ($conflict) {
                $error = 'Выбранное место уже забронировано на этот временной интервал. Выберите другое место или время.';
            } else {
                insertAndGetId("
                    INSERT INTO bookings (user_id, station_number, date, time_start, time_end, tariff_id, status, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, 'confirmed', NOW())
                ", [
                    get_current_user_id(),
                    $station_id,
                    $date,
                    "$time_start:00",
                    $time_end,
                    $tariff_id
                ]);

                set_flash_message('success', 'Игровое место успешно забронировано!');
                redirect('/my-bookings.php');
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section" style="max-width:680px;">
    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:36px;">
        <h1 style="font-size:2rem; font-weight:800; margin-bottom:8px; text-align:center;">Онлайн-бронирование</h1>
        <p style="color:var(--text-secondary); text-align:center; margin-bottom:28px;">Выберите удобную зону, тариф и время игры</p>

        <?php if ($error): ?>
            <div class="flash-message flash-message--error" style="margin-bottom:20px; padding:12px; border-radius:var(--radius-md);">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form action="/booking.php" method="POST" id="booking-form">
            <?= csrf_field() ?>

            <!-- Выбор места / станции -->
            <div class="form-group">
                <label for="book-station" class="form-label form-label--required">Игровое место (ПК / Консоль)</label>
                <select name="station_id" id="book-station" class="form-select" required>
                    <option value="">-- Выберите игровое место --</option>
                    <?php foreach ($stations as $st): ?>
                        <option value="<?= (int)$st['id'] ?>" <?= $selected_station === (int)$st['id'] ? 'selected' : '' ?>>
                            <?= e($st['name']) ?> (Зона <?= e($st['zone']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Выбор тарифа -->
            <div class="form-group">
                <label for="book-tariff" class="form-label form-label--required">Тариф времени</label>
                <select name="tariff_id" id="book-tariff" class="form-select" required>
                    <option value="">-- Выберите тариф --</option>
                    <?php foreach ($tariffs as $tr): ?>
                        <option value="<?= (int)$tr['id'] ?>" <?= $selected_tariff === (int)$tr['id'] ? 'selected' : '' ?>>
                            <?= e($tr['name']) ?> — <?= e(format_price($tr['price'])) ?> (<?= e(format_duration($tr['duration_hours'])) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                <!-- Дата -->
                <div class="form-group">
                    <label for="book-date" class="form-label form-label--required">Дата посещения</label>
                    <input type="date" name="date" id="book-date" class="form-input" min="<?= date('Y-m-d') ?>" value="<?= e($date) ?>" required>
                </div>

                <!-- Время начала -->
                <div class="form-group">
                    <label for="book-time" class="form-label form-label--required">Время начала</label>
                    <input type="time" name="time_start" id="book-time" class="form-input" value="<?= e($time_start) ?>" required>
                </div>
            </div>

            <div style="background:var(--bg-input); padding:16px; border-radius:var(--radius-md); margin-bottom:24px; font-size:0.9rem; color:var(--text-secondary);">
                ℹ️ Бронь держится в течение 15 минут от указанного времени начала сессии. Оплата производится на месте администратору или онлайн.
            </div>

            <button type="submit" class="btn btn--primary btn--large btn--block">
                Забронировать место
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>