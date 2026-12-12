<?php
require_once __DIR__ . '/init.php';

$query = clean_input($_GET['q'] ?? '');
$page_title = $query ? 'Поиск: ' . $query : 'Поиск по сайту';
$page_description = 'Результаты поиска по тарифам и услугам компьютерного клуба CyberZone.';
$breadcrumbs = [
    ['title' => 'Поиск']
];
$results = [];
if ($query !== '') {
    // Безопасный подготовленный запрос с защитой от SQL-инъекций
    $search_term = '%' . $query . '%';
    $results = queryAll("
        SELECT p.*, c.name AS category_name 
        FROM products p 
        JOIN categories c ON p.category_id = c.id 
        WHERE p.is_available = 1 AND (p.name LIKE ? OR p.description LIKE ?) 
        ORDER BY p.popularity DESC
    ", [$search_term, $search_term]);
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section">
    <div class="section__header" style="text-align:left; margin-bottom:32px;">
        <h1 class="section__title" style="margin-bottom:12px;">Поиск по сайту</h1>
        <form action="/search.php" method="GET" style="display:flex; gap:12px; max-width:600px;">
            <input type="search" name="q" class="form-input" placeholder="Название тарифа, услуги, игры..." value="<?= e($query) ?>" required aria-label="Поисковый запрос">
            <button type="submit" class="btn btn--primary">Найти</button>
        </form>
    </div>

    <?php if ($query === ''): ?>
        <p style="color:var(--text-secondary); font-size:1.1rem;">Введите поисковый запрос в поле выше, чтобы найти интересующий вас тариф, зал или услугу.</p>
    <?php elseif (empty($results)): ?>
        <div class="empty-state">
            <div class="empty-state__icon"><span class="icon icon--search" aria-hidden="true"></span></div>
            <h2 class="empty-state__title">Ничего не найдено</h2>
            <p class="empty-state__desc">По запросу «<strong style="color:var(--text-primary);"><?= e($query) ?></strong>» ничего не найдено. Проверьте правильность написания или ознакомьтесь со всеми предложениями в каталоге.</p>
            <a href="/catalog.php" class="btn btn--primary">Перейти в каталог</a>
        </div>
    <?php else: ?>
        <p style="color:var(--text-secondary); margin-bottom:24px;">По запросу «<strong style="color:var(--text-primary);"><?= e($query) ?></strong>» найдено: <strong><?= count($results) ?></strong></p>
        <div class="grid-cards">
            <?php foreach ($results as $item): ?>
                <article class="card">
                    <div class="card__image-wrap">
                        <img src="<?= e(get_product_image($item['image'])) ?>" alt="<?= e($item['name']) ?>" class="card__img" loading="lazy">
                    </div>
                    <div class="card__body">
                        <span class="card__category"><?= e($item['category_name']) ?></span>
                        <h3 class="card__title">
                            <a href="/product.php?id=<?= (int)$item['id'] ?>"><?= e($item['name']) ?></a>
                        </h3>
                        <p class="card__desc"><?= e($item['description']) ?></p>
                        <div class="card__footer" style="margin-top:auto;">
                            <span class="card__price"><?= e(format_price($item['price'])) ?></span>
                            <a href="/product.php?id=<?= (int)$item['id'] ?>" class="btn btn--outline btn--small">Подробнее</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
