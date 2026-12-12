<?php
/**
 * Вспомогательные функции для сайта CyberZone
 * Компьютерный клуб
 *
 * Безопасность (XSS, CSRF, роли), корзина, флеш-сообщения, валидация и форматирование
 */

/**
 * Экранирование вывода (защита от XSS-уязвимостей)
 *
 * @param string|null $str Исходная строка
 * @return string Безопасная строка
 */
function e(?string $str): string
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Очистка строковых входных данных
 *
 * @param mixed $data Входные данные
 * @return string Очищенная строка
 */
function clean_input(mixed $data): string
{
    return trim((string)($data ?? ''));
}

// ============================================================
// Аутентификация, проверка ролей и блокировки пользователей
// ============================================================

/**
 * Проверить, авторизован ли пользователь
 *
 * @return bool
 */
function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

/**
 * Получить роль текущего пользователя ('guest', 'user', 'admin')
 *
 * @return string
 */
function get_current_user_role(): string
{
    if (!is_logged_in()) {
        return 'guest';
    }
    return $_SESSION['user_role'] ?? 'user';
}

/**
 * Проверить, является ли текущий пользователь администратором
 *
 * @return bool
 */
function is_admin(): bool
{
    return is_logged_in() && get_current_user_role() === 'admin';
}

/**
 * Получить ID текущего пользователя
 *
 * @return int|null
 */
function get_current_user_id(): ?int
{
    return is_logged_in() ? (int)$_SESSION['user_id'] : null;
}

/**
 * Получить полные данные текущего пользователя из БД
 *
 * @return array|false
 */
function get_current_user_data(): array|false
{
    $id = get_current_user_id();
    if ($id === null) {
        return false;
    }
    return queryOne("SELECT id, name, email, phone, role, is_blocked, created_at FROM users WHERE id = ?", [$id]);
}

/**
 * Проверка актуального статуса пользователя в БД (проверка на блокировку is_blocked)
 * Если пользователь заблокирован, сессия сбрасывается с уведомлением
 */
function check_user_status(): void
{
    if (!is_logged_in()) {
        return;
    }

    $user = get_current_user_data();
    if (!$user || (int)$user['is_blocked'] === 1) {
        // Очищаем сессию пользователя
        unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_role'], $_SESSION['user_email']);
        set_flash_message('error', 'Ваш аккаунт был заблокирован администратором.');
        redirect('/login.php');
    }
}

/**
 * Ограничение доступа: только для авторизованных
 */
function require_login(): void
{
    if (!is_logged_in()) {
        set_flash_message('error', 'Для выполнения этого действия необходимо войти в систему.');
        redirect('/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    }
}

/**
 * Ограничение доступа: только для администраторов
 */
function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        set_flash_message('error', 'Доступ запрещён: требуются права администратора.');
        redirect('/');
    }
}

/**
 * Ограничение доступа: только для гостей (неавторизованных)
 */
function require_guest(): void
{
    if (is_logged_in()) {
        redirect('/profile.php');
    }
}

function local_return_url(mixed $value, string $fallback): string
{
    if (!is_string($value) || !preg_match('~^/(?!/)~', $value)
        || str_contains($value, '\\') || preg_match('/[\x00-\x20\x7f]/', $value)) {
        return $fallback;
    }

    return $value;
}

function favorite_product_ids(): array
{
    if (!is_logged_in()) {
        return [];
    }

    $rows = queryAll('SELECT product_id FROM favorites WHERE user_id = ?', [get_current_user_id()]);
    return array_map('intval', array_column($rows, 'product_id'));
}

function render_favorite_button(int $product_id, bool $is_favorite): void
{
    $return_url = local_return_url($_SERVER['REQUEST_URI'] ?? null, '/catalog.php');
    $label = $is_favorite ? 'Убрать из избранного' : 'Добавить в избранное';
    ?>
    <?php if (is_logged_in()): ?>
        <form action="/favorites.php" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= $product_id ?>">
            <input type="hidden" name="return_url" value="<?= e($return_url) ?>">
            <input type="hidden" name="action" value="<?= $is_favorite ? 'remove' : 'add' ?>">
            <button type="submit" class="card__favorite-btn" title="<?= e($label) ?>" aria-label="<?= e($label) ?>" aria-pressed="<?= $is_favorite ? 'true' : 'false' ?>">
                <span class="icon icon--heart" aria-hidden="true"></span>
            </button>
        </form>
    <?php else: ?>
        <a href="/login.php?redirect=<?= urlencode($return_url) ?>" class="card__favorite-btn" title="Войти, чтобы добавить в избранное" aria-label="Войти, чтобы добавить в избранное">
            <span class="icon icon--heart" aria-hidden="true"></span>
        </a>
    <?php endif;
}

// ============================================================
// Защита от межсайтовой подделки запроса (CSRF)
// ============================================================

/**
 * Сгенерировать или получить текущий CSRF-токен
 *
 * @return string
 */
function generate_csrf_token(): string
{
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Проверить валидность переданного CSRF-токена
 *
 * @param string|null $token Переданный токен
 * @return bool
 */
function verify_csrf_token(?string $token): bool
{
    if (empty($token) || empty($_SESSION[CSRF_TOKEN_NAME])) {
        return false;
    }
    return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Сгенерировать скрытое HTML-поле с CSRF-токеном для форм
 *
 * @return string
 */
function csrf_field(): string
{
    return sprintf(
        '<input type="hidden" name="%s" value="%s">',
        CSRF_TOKEN_NAME,
        e(generate_csrf_token())
    );
}

// ============================================================
// Флеш-сообщения (Flash notifications)
// ============================================================

/**
 * Установить одноразовое флеш-сообщение
 *
 * @param string $type    Тип ('success', 'error', 'warning', 'info')
 * @param string $message Текст сообщения
 */
function set_flash_message(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Получить и удалить флеш-сообщение
 *
 * @return array|null
 */
function get_flash_message(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Безопасный редирект
 *
 * @param string $url URL для перехода
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

// ============================================================
// Корзина заказов (на основе сессии)
// ============================================================

/**
 * Инициализация и получение корзины
 *
 * @return array
 */
function get_cart(): array
{
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    return $_SESSION['cart'];
}

/**
 * Добавить товар/тариф в корзину
 *
 * @param int $product_id ID товара
 * @param int $quantity Количество
 * @return bool
 */
function add_to_cart(int $product_id, int $quantity = 1): bool
{
    if ($quantity <= 0) {
        $quantity = 1;
    }

    $product = queryOne("SELECT id, name, price, image, is_available FROM products WHERE id = ?", [$product_id]);
    if (!$product || !(int)$product['is_available']) {
        return false;
    }

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = [
            'product_id' => (int)$product['id'],
            'name'       => $product['name'],
            'price'      => (float)$product['price'],
            'image'      => $product['image'],
            'quantity'   => $quantity
        ];
    }

    return true;
}

/**
 * Обновить количество товара в корзине
 *
 * @param int $product_id ID товара
 * @param int $quantity Новое количество
 * @return bool
 */
function update_cart_quantity(int $product_id, int $quantity): bool
{
    if (!isset($_SESSION['cart'][$product_id])) {
        return false;
    }

    if ($quantity <= 0) {
        remove_from_cart($product_id);
    } else {
        $_SESSION['cart'][$product_id]['quantity'] = min(99, $quantity);
    }

    return true;
}

/**
 * Удалить товар из корзины
 *
 * @param int $product_id ID товара
 */
function remove_from_cart(int $product_id): void
{
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

/**
 * Полная очистка корзины
 */
function clear_cart(): void
{
    $_SESSION['cart'] = [];
}

/**
 * Рассчитать общую стоимость товаров в корзине
 *
 * @return float
 */
function get_cart_total(): float
{
    $cart = get_cart();
    $total = 0.0;
    foreach ($cart as $item) {
        $total += (float)$item['price'] * (int)$item['quantity'];
    }
    return $total;
}

/**
 * Получить общее количество позиций в корзине
 *
 * @return int
 */
function get_cart_count(): int
{
    $cart = get_cart();
    $count = 0;
    foreach ($cart as $item) {
        $count += (int)$item['quantity'];
    }
    return $count;
}

// ============================================================
// Валидация входных данных
// ============================================================

/**
 * Валидация адреса электронной почты
 *
 * @param string $email
 * @return bool
 */
function validate_email(string $email): bool
{
    return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Валидация номера телефона
 *
 * @param string $phone
 * @return bool
 */
function validate_phone(string $phone): bool
{
    // Очистка от пробелов, скобок и дефисов
    $cleaned = preg_replace('/[^\d+]/', '', $phone);
    return strlen($cleaned) >= 10 && strlen($cleaned) <= 15;
}

/**
 * Валидация надёжности пароля (минимум 8 символов, заглавная буква и цифра)
 *
 * @param string $password
 * @return bool
 */
function validate_password(string $password): bool
{
    if (strlen($password) < 8) {
        return false;
    }
    if (!preg_match('/[A-ZА-Я]/u', $password)) {
        return false;
    }
    if (!preg_match('/[0-9]/', $password)) {
        return false;
    }
    return true;
}

// ============================================================
// Форматирование и вывод интерфейса
// ============================================================

/**
 * Форматировать цену в рублях
 *
 * @param float $price
 * @return string
 */
function format_price(float $price): string
{
    return number_format($price, 0, '.', ' ') . ' ₽';
}

/**
 * Форматировать длительность в часах
 *
 * @param float|null $hours
 * @return string
 */
function format_duration(?float $hours): string
{
    if ($hours === null) {
        return '';
    }
    $h = (int)$hours;
    if ($h === 1) {
        return '1 час';
    }
    if ($h >= 2 && $h <= 4) {
        return $h . ' часа';
    }
    return $h . ' часов';
}

/**
 * Форматировать дату и время
 *
 * @param string $datetime
 * @return string
 */
function format_date(string $datetime): string
{
    $time = strtotime($datetime);
    if (!$time) {
        return $datetime;
    }
    return date('d.m.Y H:i', $time);
}

/**
 * Получить средний рейтинг тарифа
 *
 * @param int $product_id
 * @return float
 */
function get_product_rating(int $product_id): float
{
    $avg = queryColumn(
        "SELECT AVG(rating) FROM reviews WHERE product_id = ? AND is_moderated = 1",
        [$product_id]
    );
    return $avg !== null ? round((float)$avg, 1) : 5.0;
}

/**
 * Отрендерить звездочки рейтинга
 *
 * @param float $rating
 * @return string
 */
function render_stars(float $rating): string
{
    $stars = '';
    $rounded = (int)round($rating);
    for ($i = 1; $i <= 5; $i++) {
        $stars .= ($i <= $rounded) ? '★' : '☆';
    }
    return sprintf('<span class="stars" title="Рейтинг: %0.1f из 5">%s</span>', $rating, $stars);
}

/**
 * Получить путь к изображению товара с фолбеком
 *
 * @param string|null $image
 * @return string
 */
function get_product_image(?string $image): string
{
    $filename = basename($image ?? '');
    if ($filename !== '' && is_file(ROOT_DIR . '/uploads/products/' . $filename)) {
        return '/uploads/products/' . rawurlencode($filename);
    }
    if ($filename !== '' && is_file(ROOT_DIR . '/assets/images/products/' . $filename)) {
        return '/assets/images/products/' . rawurlencode($filename);
    }

    $artwork = match (true) {
        str_starts_with($filename, 'tariff_vip') => 'vip',
        $filename === 'tariff_night.jpg' => 'night',
        $filename === 'tariff_console_1h.jpg' => 'ps5',
        str_starts_with($filename, 'tariff_') => 'standard',
        default => null,
    };
    return $artwork ? '/assets/images/products/tariff_' . $artwork . '.svg' : '/assets/images/icons/favicon.svg';
}
