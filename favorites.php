<?php
$page_title = 'Избранное';
$page_description = 'Список избранных тарифов и позиций в CyberZone.';
$breadcrumbs = [
    ['title' => 'Личный кабинет', 'url' => '/profile.php'],
    ['title' => 'Избранное']
];
require_once __DIR__ . '/init.php';

require_login();

$user_id = get_current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $return_url = local_return_url($_POST['return_url'] ?? null, '/favorites.php');
    $product_id = (int)($_POST['product_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if (!verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        set_flash_message('error', 'Обновите страницу и повторите действие.');
    } elseif ($action === 'remove') {
        query("DELETE FROM favorites WHERE user_id = ? AND product_id = ?", [$user_id, $product_id]);
        set_flash_message('info', 'Позиция удалена из избранного.');
    } elseif ($action === 'add') {
        query("
            INSERT INTO favorites (user_id, product_id)
            SELECT ?, id FROM products WHERE id = ? AND is_available = 1
            ON DUPLICATE KEY UPDATE user_id = favorites.user_id
        ", [$user_id, $product_id]);
    }
    redirect($return_url);
}

$long_only = ($_GET['long'] ?? '') === '1';
$duration_filter = $long_only ? 'AND p.duration_hours > 1' : '';
$favorites = queryAll("
    SELECT p.*, c.name AS category_name 
    FROM favorites f 
    JOIN products p ON f.product_id = p.id 
    JOIN categories c ON p.category_id = c.id 
    WHERE f.user_id = ? $duration_filter
    ORDER BY f.id DESC
", [$user_id]);

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section">
    <div class="section__header" style="text-align:left; margin-bottom:32px;">
        <h1 class="section__title" style="margin-bottom:8px;">Избранные тарифы</h1>
        <p class="section__subtitle">Тарифы и предложения, которые вы добавили в закладки</p>
        <div style="margin-top:16px;">
            <a href="/favorites.php" class="btn <?= $long_only ? 'btn--outline' : 'btn--primary' ?>" <?= $long_only ? '' : 'aria-current="page"' ?>>Всё избранное</a>
            <a href="/favorites.php?long=1" class="btn <?= $long_only ? 'btn--primary' : 'btn--outline' ?>" <?= $long_only ? 'aria-current="page"' : '' ?>>Больше часа</a>
        </div>
    </div>

    <?php if (empty($favorites)): ?>
        <div class="empty-state">
            <div class="empty-state__icon"><span class="icon icon--heart" aria-hidden="true"></span></div>
            <h2 class="empty-state__title"><?= $long_only ? 'В избранном нет тарифов дольше часа' : 'Список избранного пуст' ?></h2>
            <p class="empty-state__desc">Нажмите на сердечко рядом с тарифом, чтобы сохранить его.</p>
            <a href="/catalog.php" class="btn btn--primary">Перейти в каталог</a>
        </div>
    <?php else: ?>
        <div class="grid-cards">
            <?php foreach ($favorites as $item): ?>
                <article class="card">
                    <div class="card__image-wrap">
                        <img src="<?= e(get_product_image($item['image'])) ?>" alt="<?= e($item['name']) ?>" class="card__img" loading="lazy">
                        <?php render_favorite_button((int)$item['id'], true); ?>
                    </div>
                    <div class="card__body">
                        <span class="card__category"><?= e($item['category_name']) ?></span>
                        <h3 class="card__title">
                            <a href="/product.php?id=<?= (int)$item['id'] ?>"><?= e($item['name']) ?></a>
                        </h3>
                        <div class="card__footer" style="margin-top:auto;">
                            <span class="card__price"><?= e(format_price($item['price'])) ?></span>
                            <a href="/product.php?id=<?= (int)$item['id'] ?>" class="btn btn--primary btn--small">Подробнее</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
