<?php
$page_title = 'Онлайн-бронирование игрового места';
$page_description = 'Бронируйте ПК и консоли в CyberZone онлайн: выбор зоны, времени и тарифа.';
$breadcrumbs = [
    ['title' => 'Бронирование']
];
require_once __DIR__ . '/init.php';

require_login();

$user_id = get_current_user_id();
$extra_js = '/assets/js/booking-draft.js';
$stations = queryAll("SELECT * FROM stations WHERE is_available = 1 ORDER BY zone, id");
$tariffs = queryAll("SELECT * FROM products WHERE is_available = 1 AND duration_hours IS NOT NULL ORDER BY price ASC");

$error = '';
$selected_station = (int)($_GET['station_id'] ?? 0);
$selected_tariff = (int)($_GET['tariff_id'] ?? 0);
$club_timezone = new DateTimeZone('Europe/Moscow');
$now = new DateTimeImmutable('now', $club_timezone);
$today = $now->format('Y-m-d');
$date = $today;
$time_start = '18:00';
$is_post = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($is_post) {
    if (!verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $error = 'Ошибка безопасности (CSRF). Обновите страницу.';
    } else {
        $selected_station = (int)($_POST['station_id'] ?? 0);
        $selected_tariff = (int)($_POST['tariff_id'] ?? 0);
        $date = clean_input($_POST['date'] ?? '');
        $time_start = clean_input($_POST['time_start'] ?? '');

        $start = preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/D', "$date $time_start")
            ? DateTimeImmutable::createFromFormat('!Y-m-d H:i', "$date $time_start", $club_timezone)
            : false;
        if ($selected_station <= 0) {
            $error = 'Выберите игровой компьютер или консоль.';
        } elseif ($selected_tariff <= 0) {
            $error = 'Выберите желаемый тариф времени.';
        } elseif (!$start || $start->format('Y-m-d H:i') !== "$date $time_start" || $start <= $now) {
            $error = 'Выберите корректную дату и время в будущем.';
        } else {
            $db = getDB();
            try {
                $db->beginTransaction();
                // Запросы на одно место проверяют интервалы по очереди.
                $station = $db->prepare('SELECT id FROM stations WHERE id = ? AND is_available = 1 FOR UPDATE');
                $station->execute([$selected_station]);
                $tariff = $db->prepare('SELECT duration_hours FROM products WHERE id = ? AND is_available = 1');
                $tariff->execute([$selected_tariff]);
                $minutes = (int) round((float)$tariff->fetchColumn() * 60);
                if (!$station->fetchColumn()) {
                    $error = 'Выбранное место недоступно.';
                } elseif ($minutes < 1 || $minutes > 24 * 60) {
                    $error = 'Выбранный тариф недоступен для бронирования.';
                } else {
                    $end = $start->add(new DateInterval('PT' . $minutes . 'M'));
                    $conflict = $db->prepare("
                        SELECT id FROM bookings
                        WHERE station_number = ?
                          AND date BETWEEN ? AND ?
                          AND status IN ('pending', 'confirmed', 'active')
                          AND TIMESTAMP(date, time_start) < ?
                          AND TIMESTAMP(
                              CASE WHEN time_end <= time_start THEN DATE_ADD(date, INTERVAL 1 DAY) ELSE date END,
                              time_end
                          ) > ?
                        LIMIT 1 FOR UPDATE
                    ");
                    $conflict->execute([
                        $selected_station,
                        $start->modify('-1 day')->format('Y-m-d'),
                        $end->format('Y-m-d'),
                        $end->format('Y-m-d H:i:s'),
                        $start->format('Y-m-d H:i:s')
                    ]);

                    if ($conflict->fetchColumn()) {
                        $error = 'Место уже занято на это время. Выберите другое место или время.';
                    } else {
                        $insert = $db->prepare("
                            INSERT INTO bookings (user_id, station_number, date, time_start, time_end, tariff_id, status)
                            VALUES (?, ?, ?, ?, ?, ?, 'confirmed')
                        ");
                        $insert->execute([
                            $user_id, $selected_station, $date, $start->format('H:i:s'),
                            $end->format('H:i:s'), $selected_tariff
                        ]);
                    }
                }
                if ($error) {
                    $db->rollBack();
                } else {
                    $db->commit();
                }
            } catch (PDOException $exception) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                handle_db_error($exception);
            }

            if (!$error) {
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

        <form action="/booking.php" method="POST" id="booking-form"
              data-draft-user="<?= $user_id ?>" data-restore-draft="<?= $is_post ? 'false' : 'true' ?>">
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
                    <input type="date" name="date" id="book-date" class="form-input" min="<?= $today ?>" value="<?= e($date) ?>" required>
                </div>

                <!-- Время начала -->
                <div class="form-group">
                    <label for="book-time" class="form-label form-label--required">Время начала</label>
                    <input type="time" name="time_start" id="book-time" class="form-input" value="<?= e($time_start) ?>" required>
                </div>
            </div>

            <div style="background:var(--bg-input); padding:16px; border-radius:var(--radius-md); margin-bottom:24px; font-size:0.9rem; color:var(--text-secondary);">
                <span class="icon icon--info" aria-hidden="true"></span> Бронь держится в течение 15 минут от указанного времени начала сессии. Оплата производится на месте администратору или онлайн.
            </div>

            <button type="submit" class="btn btn--primary btn--large btn--block">
                Забронировать место
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
