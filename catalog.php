<?php
$page_title = 'Каталог тарифов и услуг';
$page_description = 'Каталог тарифов компьютерного клуба CyberZone: почасовые абонементы, ночные пакеты, аренда VIP-комнат, консолей PS5, снеки и турниры.';
$breadcrumbs = [
    ['title' => 'Каталог тарифов']
];
require_once __DIR__ . '/init.php';

// Категории для фильтра
$categories = queryAll("SELECT * FROM categories ORDER BY id ASC");

// Обработка параметров фильтрации и сортировки
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$min_price = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (float)$_GET['max_price'] : 0;
$sort = clean_input($_GET['sort'] ?? 'popularity');
$long_only = ($_GET['long'] ?? '') === '1';

// Пагинация
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 9;
$offset = ($page - 1) * $limit;

// Формирование условий запроса
$where = ["p.is_available = 1"];
$params = [];

if ($category_id > 0) {
    $where[] = "p.category_id = ?";
    $params[] = $category_id;
}
if ($min_price > 0) {
    $where[] = "p.price >= ?";
    $params[] = $min_price;
}
if ($max_price > 0) {
    $where[] = "p.price <= ?";
    $params[] = $max_price;
}
if ($long_only) {
    $where[] = "p.duration_hours > 1";
}

$where_clause = implode(" AND ", $where);

// Сортировка
$order_clause = "p.popularity DESC";
switch ($sort) {
    case 'price_asc':
        $order_clause = "p.price ASC";
        break;
    case 'price_desc':
        $order_clause = "p.price DESC";
        break;
    case 'newest':
        $order_clause = "p.created_at DESC";
        break;
    case 'popularity':
    default:
        $order_clause = "p.popularity DESC";
        break;
}

// Подсчет общего количества позиций
$count_params = $params;
$total_items = (int)queryColumn("
    SELECT COUNT(*) 
    FROM products p 
    WHERE $where_clause
", $count_params);

$total_pages = max(1, (int)ceil($total_items / $limit));

// Выборка позиций
$data_params = $params;
$sql = "
    SELECT p.*, c.name AS category_name 
    FROM products p 
    JOIN categories c ON p.category_id = c.id 
    WHERE $where_clause 
    ORDER BY $order_clause, p.id ASC
    LIMIT $limit OFFSET $offset
";
$products = queryAll($sql, $data_params);
$favorite_ids = favorite_product_ids();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section">
    <div class="section__header" style="text-align: left; margin-bottom: 32px;">
        <h1 class="section__title" style="margin-bottom: 8px;">Каталог тарифов и услуг</h1>
        <p class="section__subtitle">Найдено позиций: <?= $total_items ?></p>
    </div>

    <div class="catalog-layout">
        <!-- Сайдбар фильтров -->
        <aside class="catalog-filters" style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:24px;">
            <form action="/catalog.php" method="GET" id="filter-form" class="filter-form">
                <h2 style="font-size:1.15rem; font-weight:700; margin-bottom:20px; color:var(--text-primary);">Фильтры</h2>

                <!-- Категории -->
                <div class="form-group">
                    <label class="form-label">Категория</label>
                    <select name="category" class="form-select">
                        <option value="0">Все категории</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>" <?= $category_id === (int)$cat['id'] ? 'selected' : '' ?>>
                                <?= e($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Диапазон цен -->
                <div class="form-group">
                    <label class="form-label">Цена (₽)</label>
                    <div style="display:flex; gap:10px;">
                        <input type="number" name="min_price" class="form-input" placeholder="От" min="0" value="<?= $min_price > 0 ? (int)$min_price : '' ?>" aria-label="Минимальная цена">
                        <input type="number" name="max_price" class="form-input" placeholder="До" min="0" value="<?= $max_price > 0 ? (int)$max_price : '' ?>" aria-label="Максимальная цена">
                    </div>
                </div>

                <!-- Сортировка -->
                <div class="form-group">
                    <label class="form-checkbox">
                        <input type="checkbox" name="long" value="1" <?= $long_only ? 'checked' : '' ?>>
                        <span>Больше часа</span>
                    </label>
                </div>
                <div class="form-group">
                    <label class="form-label" for="catalog-sort">Сортировка</label>
                    <select name="sort" id="catalog-sort" class="form-select">
                        <option value="popularity" <?= $sort === 'popularity' ? 'selected' : '' ?>>По популярности</option>
                        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Сначала дешевле</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Сначала дороже</option>
                        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Сначала новые</option>
                    </select>
                </div>

                <div style="display:flex; flex-direction:column; gap:10px; margin-top:24px;">
                    <button type="submit" class="btn btn--primary btn--block">Применить</button>
                    <a href="/catalog.php" class="btn btn--outline btn--block">Сбросить</a>
                </div>
            </form>
        </aside>

        <!-- Список товаров / тарифов -->
        <div>
            <?php if (empty($products)): ?>
                <div class="empty-state">
                    <div class="empty-state__icon"><span class="icon icon--search" aria-hidden="true"></span></div>
                    <h2 class="empty-state__title">Ничего не найдено</h2>
                    <p class="empty-state__desc">По заданным параметрам фильтрации позиции отсутствуют. Попробуйте изменить параметры или сбросить фильтры.</p>
                    <a href="/catalog.php" class="btn btn--primary">Сбросить фильтры</a>
                </div>
            <?php else: ?>
                <div class="grid-cards">
                    <?php foreach ($products as $tariff): ?>
                        <article class="card">
                            <div class="card__image-wrap">
                                <img src="<?= e(get_product_image($tariff['image'])) ?>" alt="<?= e($tariff['name']) ?>" class="card__img" loading="lazy">
                                <?php if ($tariff['duration_hours'] >= 8): ?>
                                    <span class="card__badge badge--vip">Ночь</span>
                                <?php elseif ($tariff['popularity'] >= 100): ?>
                                    <span class="card__badge badge--popular">Хит</span>
                                <?php endif; ?>
                                <?php render_favorite_button((int)$tariff['id'], in_array((int)$tariff['id'], $favorite_ids, true)); ?>
                            </div>
                            <div class="card__body">
                                <span class="card__category"><?= e($tariff['category_name']) ?></span>
                                <h3 class="card__title">
                                    <a href="/product.php?id=<?= (int)$tariff['id'] ?>"><?= e($tariff['name']) ?></a>
                                </h3>
                                <p class="card__desc"><?= e($tariff['description']) ?></p>
                                <div class="card__meta">
                                    <div class="card__rating">
                                        <?= render_stars(get_product_rating($tariff['id'])) ?>
                                    </div>
                                    <?php if ($tariff['duration_hours']): ?>
                                        <span class="card__duration"><span class="icon icon--clock" aria-hidden="true"></span> <?= e(format_duration($tariff['duration_hours'])) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="card__footer">
                                    <span class="card__price"><?= e(format_price($tariff['price'])) ?></span>
                                    <form action="/cart.php" method="POST" style="margin:0;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="add">
                                        <input type="hidden" name="product_id" value="<?= (int)$tariff['id'] ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn--primary btn--small">В корзину</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Пагинация -->
                <?php if ($total_pages > 1): ?>
                    <nav class="pagination" aria-label="Навигация по каталогу">
                        <?php 
                        $query_params = $_GET;
                        for ($i = 1; $i <= $total_pages; $i++): 
                            $query_params['page'] = $i;
                            $page_url = '/catalog.php?' . http_build_query($query_params);
                        ?>
                            <a href="<?= e($page_url) ?>" class="pagination__item <?= $page === $i ? 'pagination__item--active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
