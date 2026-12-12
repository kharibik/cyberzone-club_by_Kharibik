<?php
require_once __DIR__ . '/init.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($product_id <= 0) {
    redirect('/catalog.php');
}

// Запрос тарифа/товара
$product = queryOne("
    SELECT p.*, c.name AS category_name, c.slug AS category_slug 
    FROM products p 
    JOIN categories c ON p.category_id = c.id 
    WHERE p.id = ? AND p.is_available = 1
", [$product_id]);

if (!$product) {
    http_response_code(404);
    $page_title = 'Тариф не найден';
    require_once __DIR__ . '/404.php';
    exit;
}

// Обработка добавления отзыва
$review_error = '';
$rating = 5;
$review_text = '';
$review_url = '/product.php?id=' . $product_id . '#review-form';
$favorite_ids = favorite_product_ids();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_review') {
    require_login();
    if (!verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $review_error = 'Ошибка безопасности (неверный CSRF токен). Пожалуйста, обновите страницу.';
    } else {
        $rating = filter_var($_POST['rating'] ?? '', FILTER_VALIDATE_INT);
        $review_text = clean_input($_POST['text'] ?? '');

        if ($rating === false || $rating < 1 || $rating > 5) {
            $review_error = 'Укажите оценку от 1 до 5 звезд.';
        } elseif (mb_strlen($review_text) < 5 || mb_strlen($review_text) > 1000) {
            $review_error = 'Текст отзыва должен содержать от 5 до 1000 символов.';
        } else {
            // Сохранение в БД с флагом is_moderated = 0 (на модерацию)
            insertAndGetId("
                INSERT INTO reviews (user_id, product_id, rating, text, is_moderated, created_at) 
                VALUES (?, ?, ?, ?, 0, NOW())
            ", [get_current_user_id(), $product_id, $rating, $review_text]);
            
            set_flash_message('success', 'Спасибо! Ваш отзыв появится на сайте после проверки администратором.');
            redirect('/product.php?id=' . $product_id);
        }
    }
}

// Отзывы к тарифу
$reviews = queryAll("
    SELECT r.*, u.name AS user_name 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.product_id = ? AND r.is_moderated = 1 
    ORDER BY r.created_at DESC
", [$product_id]);

// Похожие тарифы из этой же категории
$related = queryAll("
    SELECT p.*, c.name AS category_name 
    FROM products p 
    JOIN categories c ON p.category_id = c.id 
    WHERE p.category_id = ? AND p.id != ? AND p.is_available = 1 
    LIMIT 3
", [$product['category_id'], $product_id]);

$page_title = $product['name'];
$page_description = 'Тариф ' . $product['name'] . ' в компьютерном клубе CyberZone. ' . mb_substr($product['description'], 0, 150) . '...';
$breadcrumbs = [
    ['title' => 'Каталог', 'url' => '/catalog.php'],
    ['title' => $product['category_name'], 'url' => '/catalog.php?category=' . (int)$product['category_id']],
    ['title' => $product['name']]
];

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section">
    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:48px; align-items:start; margin-bottom:60px;">
        <!-- Изображение -->
        <div style="position:relative; background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); overflow:hidden; padding:20px;">
            <img src="<?= e(get_product_image($product['image'])) ?>" alt="<?= e($product['name']) ?>" style="width:100%; height:auto; max-height:420px; object-fit:cover; border-radius:var(--radius-md);">
            <?php render_favorite_button($product_id, in_array($product_id, $favorite_ids, true)); ?>
        </div>

        <!-- Описание и покупка -->
        <div>
            <span class="card__category" style="font-size:0.9rem; margin-bottom:10px; display:inline-block;"><?= e($product['category_name']) ?></span>
            <h1 style="font-size:2.4rem; font-weight:800; margin-bottom:16px; color:var(--text-primary);"><?= e($product['name']) ?></h1>
            
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="display:flex; align-items:center; gap:6px; color:#FFD700; font-size:1.1rem;">
                    <?= render_stars(get_product_rating($product['id'])) ?>
                    <span style="color:var(--text-secondary); font-size:0.9rem;">(<?= count($reviews) ?> отзывов)</span>
                </div>
                <?php if ($product['duration_hours']): ?>
                    <span class="card__duration" style="font-size:0.95rem;"><span class="icon icon--clock" aria-hidden="true"></span> Длительность: <?= e(format_duration($product['duration_hours'])) ?></span>
                <?php endif; ?>
            </div>

            <div style="font-size:2.2rem; font-weight:800; color:var(--secondary); margin-bottom:24px;">
                <?= e(format_price($product['price'])) ?>
            </div>

            <p style="color:var(--text-secondary); font-size:1.05rem; line-height:1.7; margin-bottom:32px;">
                <?= nl2br(e($product['description'])) ?>
            </p>

            <!-- Форма добавления в корзину -->
            <form action="/cart.php" method="POST" style="display:flex; gap:16px; align-items:center; margin-bottom:32px;">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                
                <div class="quantity-control">
                    <button type="button" class="quantity-minus" aria-label="Уменьшить">-</button>
                    <input type="number" name="quantity" class="quantity-input" value="1" min="1" max="99" aria-label="Количество">
                    <button type="button" class="quantity-plus" aria-label="Увеличить">+</button>
                </div>

                <button type="submit" class="btn btn--primary btn--large" style="flex:1;">
                    <span class="icon icon--cart" aria-hidden="true"></span> Добавить в корзину
                </button>
            </form>

            <a href="/booking.php?tariff_id=<?= (int)$product['id'] ?>" class="btn btn--secondary btn--block">
                <span class="icon icon--bolt" aria-hidden="true"></span> Забронировать место под этот тариф онлайн
            </a>
        </div>
    </div>

    <!-- Блок отзывов -->
    <section id="review-form" class="section section--darker" style="border-radius:var(--radius-lg); padding:40px; margin-bottom:60px;">
        <h2 style="font-size:1.8rem; font-weight:800; margin-bottom:24px;">Отзывы об услуге (<?= count($reviews) ?>)</h2>

        <?php if ($review_error): ?>
            <div class="flash-message flash-message--error" style="margin-bottom:24px; border-radius:var(--radius-md); padding:16px;">
                <?= e($review_error) ?>
            </div>
        <?php endif; ?>

        <!-- Форма отправки отзыва -->
        <?php if (is_logged_in()): ?>
            <form action="<?= e($review_url) ?>" method="POST" style="background:var(--bg-card); padding:24px; border-radius:var(--radius-md); margin-bottom:32px; border:1px solid var(--border-color);">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add_review">
                <h3 style="font-size:1.2rem; margin-bottom:16px;">Оставить свой отзыв</h3>
                
                <div class="form-group">
                    <label class="form-label form-label--required" for="review-rating">Ваша оценка</label>
                    <select name="rating" id="review-rating" class="form-select" style="max-width:200px;">
                        <?php for ($value = 5; $value >= 1; $value--): ?>
                            <option value="<?= $value ?>" <?= $rating === $value ? 'selected' : '' ?>><?= $value ?> из 5</option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label form-label--required" for="review-text">Текст отзыва</label>
                    <textarea name="text" id="review-text" class="form-textarea" rows="4" minlength="5" maxlength="1000" required><?= e($review_text) ?></textarea>
                </div>

                <button type="submit" class="btn btn--primary">Отправить отзыв</button>
            </form>
        <?php else: ?>
            <p style="color:var(--text-secondary); margin-bottom:32px; padding:16px; background:var(--bg-card); border-radius:var(--radius-md);">
                Чтобы оставить отзыв, <a href="/login.php?redirect=<?= urlencode($review_url) ?>">войдите</a> или <a href="/register.php?redirect=<?= urlencode($review_url) ?>">зарегистрируйтесь</a>.
            </p>
        <?php endif; ?>

        <!-- Список существующих отзывов -->
        <?php if (empty($reviews)): ?>
            <p style="color:var(--text-muted); font-style:italic;">Отзывов к данному тарифу пока нет. Будьте первым, кто оставит впечатление!</p>
        <?php else: ?>
            <div style="display:flex; flex-direction:column; gap:20px;">
                <?php foreach ($reviews as $rev): ?>
                    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:20px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                            <strong style="color:var(--text-primary); font-size:1.05rem;"><?= e($rev['user_name']) ?></strong>
                            <span style="color:#FFD700;"><?= render_stars($rev['rating']) ?></span>
                        </div>
                        <p style="color:var(--text-secondary); line-height:1.6; margin-bottom:10px;">
                            <?= e($rev['text']) ?>
                        </p>
                        <span style="color:var(--text-muted); font-size:0.8rem;">
                            <?= e(format_date($rev['created_at'])) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Похожие тарифы -->
    <?php if (!empty($related)): ?>
        <section>
            <h2 style="font-size:1.8rem; font-weight:800; margin-bottom:28px;">Похожие тарифы</h2>
            <div class="grid-cards">
                <?php foreach ($related as $rel): ?>
                    <article class="card">
                        <div class="card__image-wrap">
                            <img src="<?= e(get_product_image($rel['image'])) ?>" alt="<?= e($rel['name']) ?>" class="card__img" loading="lazy">
                        </div>
                        <div class="card__body">
                            <span class="card__category"><?= e($rel['category_name']) ?></span>
                            <h3 class="card__title">
                                <a href="/product.php?id=<?= (int)$rel['id'] ?>"><?= e($rel['name']) ?></a>
                            </h3>
                            <div class="card__footer" style="margin-top:auto;">
                                <span class="card__price"><?= e(format_price($rel['price'])) ?></span>
                                <a href="/product.php?id=<?= (int)$rel['id'] ?>" class="btn btn--outline btn--small">Подробнее</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
