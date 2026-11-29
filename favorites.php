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

// Удаление из избранного
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'remove') {
    if (verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $prod_id = (int)($_POST['product_id'] ?? 0);
        query("DELETE FROM favorites WHERE user_id = ? AND product_id = ?", [$user_id, $prod_id]);
        set_flash_message('info', 'Позиция удалена из избранного.');
        redirect('/favorites.php');
    }
}

$favorites = queryAll("
    SELECT p.*, c.name AS category_name 
    FROM favorites f 
    JOIN products p ON f.product_id = p.id 
    JOIN categories c ON p.category_id = c.id 
    WHERE f.user_id = ? 
    ORDER BY f.id DESC
", [$user_id]);

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section">
    <div class="section__header" style="text-align:left; margin-bottom:32px;">
        <h1 class="section__title" style="margin-bottom:8px;">Избранные тарифы</h1>
        <p class="section__subtitle">Тарифы и предложения, которые вы добавили в закладки</p>
    </div>

    <?php if (empty($favorites)): ?>
        <div class="empty-state">
            <div class="empty-state__icon">🤍</div>
            <h2 class="empty-state__title">Список избранного пуст</h2>
            <p class="empty-state__desc">Вы пока не сохранили ни одного тарифа. Нажимайте на сердечко в каталоге, чтобы быстро находить любимые услуги!</p>
            <a href="/catalog.php" class="btn btn--primary">Перейти в каталог</a>
        </div>
    <?php else: ?>
        <div class="grid-cards">
            <?php foreach ($favorites as $item): ?>
                <article class="card">
                    <div class="card__image-wrap">
                        <img src="<?= e(get_product_image($item['image'])) ?>" alt="<?= e($item['name']) ?>" class="card__img" loading="lazy">
                        <!-- Форма удаления -->
                        <form action="/favorites.php" method="POST" style="margin:0;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                            <button type="submit" class="card__favorite-btn active" title="Удалить из избранного" aria-label="Удалить из избранного">❤️</button>
                        </form>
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