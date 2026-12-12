<?php
$page_title = 'Главная';
$page_description = 'CyberZone — ультрасовременный компьютерный клуб с мощными ПК, видеокартами RTX 4080/4090, PS5 и VIP-комнатами. Бронируйте тарифы онлайн!';
require_once __DIR__ . '/init.php';

// Получаем популярные тарифы (4 позиции)
$popular_tariffs = queryAll("
    SELECT p.*, c.name AS category_name 
    FROM products p 
    JOIN categories c ON p.category_id = c.id 
    WHERE p.is_available = 1 AND p.duration_hours IS NOT NULL
    ORDER BY p.popularity DESC, p.id ASC
    LIMIT 4
");
$favorite_ids = favorite_product_ids();

// Получаем последние промодерированные отзывы (3 позиции)
$latest_reviews = queryAll("
    SELECT r.*, u.name AS user_name, p.name AS product_name 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    JOIN products p ON r.product_id = p.id 
    WHERE r.is_moderated = 1 
    ORDER BY r.created_at DESC 
    LIMIT 3
");

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero секция со слайдером -->
<section class="section hero" aria-label="Промо-акции">
    <div class="container">
        <div class="hero-slider" id="hero-slider">
            <div class="slider-track">
                <!-- Слайд 1 -->
                <div class="slider-slide">
                    <div class="hero__grid">
                        <div class="hero__content">
                            <span class="badge badge--new" style="margin-bottom: 16px; display: inline-block;">Новый сезон 2026</span>
                            <h1 class="hero__title">Играй на максимуме в <span class="hero__highlight">CyberZone</span></h1>
                            <p class="hero__desc">Топовое железо на базе Intel Core i7 и RTX 4080, мониторы 280Hz, эргономичные кресла Noblechairs и неповторимая киберспортивная атмосфера.</p>
                            <div class="hero__actions">
                                <a href="/booking.php" class="btn btn--primary btn--large"><span class="icon icon--bolt" aria-hidden="true"></span> Забронировать ПК</a>
                                <a href="/catalog.php" class="btn btn--outline btn--large">Смотреть тарифы</a>
                            </div>
                        </div>
                        <div class="hero__banner">
                            <img src="/assets/images/banners/slider_vip.svg" alt="Игровая станция CyberZone с подсветкой и RTX 4090" class="card__img" style="position:static; height:340px; border-radius:12px;">
                        </div>
                    </div>
                </div>
                <!-- Слайд 2 -->
                <div class="slider-slide">
                    <div class="hero__grid">
                        <div class="hero__content">
                            <span class="badge badge--vip" style="margin-bottom: 16px; display: inline-block;">Выгода до 40%</span>
                            <h2 class="hero__title">Ночной пакет <span class="hero__highlight">CyberNight</span></h2>
                            <p class="hero__desc">Нон-стоп катки с 22:00 до 08:00 по суперцене от 500 рублей. Заряжайся энергетиками и побеждай до самого утра!</p>
                            <div class="hero__actions">
                                <a href="/catalog.php?category=1&amp;long=1" class="btn btn--secondary btn--large">Посмотреть длительные тарифы</a>
                            </div>
                        </div>
                        <div class="hero__banner">
                            <img src="/assets/images/banners/slider_night.svg" alt="Ночная атмосфера компьютерного клуба CyberZone" class="card__img" style="position:static; height:340px; border-radius:12px;">
                        </div>
                    </div>
                </div>
                <!-- Слайд 3 -->
                <div class="slider-slide">
                    <div class="hero__grid">
                        <div class="hero__content">
                            <span class="badge badge--popular" style="margin-bottom: 16px; display: inline-block;">Призовой фонд 50 000 ₽</span>
                            <h2 class="hero__title">Турнир по <span class="hero__highlight">Counter-Strike 2</span></h2>
                            <p class="hero__desc">Регистрируйся соло или в составе команды 5x5. Проверь свой скилл на LAN-турнире в нашем клубе уже в эту субботу.</p>
                            <div class="hero__actions">
                                <a href="/product.php?id=22" class="btn btn--primary btn--large">Регистрация на турнир</a>
                            </div>
                        </div>
                        <div class="hero__banner">
                            <img src="/assets/images/banners/slider_cs2.svg" alt="Турниры по киберспорту в клубе CyberZone" class="card__img" style="position:static; height:340px; border-radius:12px;">
                        </div>
                    </div>
                </div>
            </div>
            <!-- Навигация слайдера -->
            <button class="slider-prev" aria-label="Предыдущий слайд">‹</button>
            <button class="slider-next" aria-label="Следующий слайд">›</button>
            <div class="slider-dots"></div>
        </div>
    </div>
</section>

<!-- Преимущества -->
<section class="section section--darker" aria-labelledby="features-title">
    <div class="container">
        <div class="section__header">
            <h2 id="features-title" class="section__title">Почему выбирают нас</h2>
            <p class="section__subtitle">Мы создали идеальные условия как для казуальных игроков, так и для профессиональных киберспортсменов</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-card__icon" aria-hidden="true"><span class="icon icon--monitor" aria-hidden="true"></span></div>
                <h3 class="feature-card__title">Топовое железо</h3>
                <p class="feature-card__desc">ПК на базе процессоров Intel Core i7 14-го поколения, видеокарт NVIDIA GeForce RTX 4080/4090 и 32 ГБ быстрой DDR5 памяти.</p>
            </div>
            <div class="feature-card">
                <div class="feature-card__icon" aria-hidden="true"><span class="icon icon--bolt" aria-hidden="true"></span></div>
                <h3 class="feature-card__title">Оптоволокно 1 Гбит/с</h3>
                <p class="feature-card__desc">Выделенный стабильный интернет-канал с минимальным пингом до европейских и российских игровых серверов (ping &lt; 5 ms).</p>
            </div>
            <div class="feature-card">
                <div class="feature-card__icon" aria-hidden="true"><span class="icon icon--headphones" aria-hidden="true"></span></div>
                <h3 class="feature-card__title">Про-периферия</h3>
                <p class="feature-card__desc">Механические клавиатуры Dark Project, сверхточные мыши Logitech G Pro X Superlight и наушники HyperX Cloud II.</p>
            </div>
            <div class="feature-card">
                <div class="feature-card__icon" aria-hidden="true"><span class="icon icon--crown" aria-hidden="true"></span></div>
                <h3 class="feature-card__title">Изолированные VIP-залы</h3>
                <p class="feature-card__desc">Отдельные шумоизолированные буткемп-комнаты на 5 ПК для тренировок команд и стримов с климат-контролем.</p>
            </div>
            <div class="feature-card">
                <div class="feature-card__icon" aria-hidden="true"><span class="icon icon--game" aria-hidden="true"></span></div>
                <h3 class="feature-card__title">Зона PlayStation 5</h3>
                <p class="feature-card__desc">Огромные 4K OLED панели 65 дюймов, консоли PS5 и топовые игры: EA FC 26, Mortal Kombat 1, UFC 5 и Gran Turismo.</p>
            </div>
            <div class="feature-card">
                <div class="feature-card__icon" aria-hidden="true"><span class="icon icon--burger" aria-hidden="true"></span></div>
                <h3 class="feature-card__title">Снек-бар и кухня</h3>
                <p class="feature-card__desc">Горячая пицца, сэндвичи, кофе свежей обжарки и широкий ассортимент бодрящих энергетических напитков.</p>
            </div>
        </div>
    </div>
</section>

<!-- Популярные тарифы -->
<section class="section" aria-labelledby="tariffs-title">
    <div class="container">
        <div class="section__header">
            <h2 id="tariffs-title" class="section__title">Популярные тарифы</h2>
            <p class="section__subtitle">Выбирай удобный формат времени: от одиночной часовой сессии до клубного ночного пакета</p>
        </div>
        <div class="grid-cards">
            <?php foreach ($popular_tariffs as $tariff): ?>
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
        <div style="text-align: center; margin-top: 40px;">
            <a href="/catalog.php" class="btn btn--outline btn--large">Смотреть все тарифы и услуги →</a>
        </div>
    </div>
</section>

<!-- Отзывы гостей -->
<section id="reviews" class="section section--darker" aria-labelledby="reviews-title">
    <div class="container">
        <div class="section__header">
            <h2 id="reviews-title" class="section__title">Отзывы наших игроков</h2>
            <p class="section__subtitle">Честные мнения гостей, которые регулярно выбирают CyberZone для каток и турниров</p>
        </div>
        <?php if (!$latest_reviews): ?>
            <p>Пока нет опубликованных отзывов.</p>
        <?php endif; ?>
        <div class="grid-cards">
            <?php foreach ($latest_reviews as $rev): ?>
                <div class="card" style="padding: 24px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                        <strong style="color:var(--text-primary); font-size:1.05rem;"><?= e($rev['user_name']) ?></strong>
                        <span style="color:#FFD700;"><?= render_stars($rev['rating']) ?></span>
                    </div>
                    <span style="color:var(--secondary); font-size:0.85rem; margin-bottom:8px; display:block;">
                        <a href="/product.php?id=<?= (int)$rev['product_id'] ?>#review-form"><?= e($rev['product_name']) ?></a>
                    </span>
                    <p style="color:var(--text-secondary); font-size:0.95rem; font-style:italic; line-height:1.6; margin-bottom:14px;">
                        "<?= e($rev['text']) ?>"
                    </p>
                    <span style="color:var(--text-muted); font-size:0.8rem; margin-top:auto;">
                        <?= e(format_date($rev['created_at'])) ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
        <p style="margin-top:24px;"><a href="/catalog.php" class="btn btn--outline">Выбрать тариф для отзыва</a></p>
    </div>
</section>

<!-- Аккордеон FAQ -->
<section class="section" aria-labelledby="faq-title">
    <div class="container">
        <div class="section__header">
            <h2 id="faq-title" class="section__title">Часто задаваемые вопросы</h2>
            <p class="section__subtitle">Ответы на самые популярные вопросы о посещении клуба, правилах и бронировании</p>
        </div>
        <div class="accordion" data-single="true">
            <div class="accordion-item">
                <button class="accordion-header" aria-expanded="false">
                    <span>Со скольки лет можно посещать клуб?</span>
                    <span class="accordion-arrow" aria-hidden="true">▼</span>
                </button>
                <div class="accordion-body">
                    <p>Клуб открыт для всех желающих! Однако лицам до 18 лет в соответствии с законодательством РФ запрещено находиться в клубе в ночное время с 22:00 до 06:00 без сопровождения родителей или законных представителей.</p>
                </div>
            </div>
            <div class="accordion-item">
                <button class="accordion-header" aria-expanded="false">
                    <span>Можно ли установить свою игру или софт?</span>
                    <span class="accordion-arrow" aria-hidden="true">▼</span>
                </button>
                <div class="accordion-body">
                    <p>Да! Все популярные платформы (Steam, Epic Games, Battle.net, Riot Client) установлены. Вы можете авторизоваться под своим аккаунтом и запустить любую игру. При необходимости администратор поможет установить дополнительный проект.</p>
                </div>
            </div>
            <div class="accordion-item">
                <button class="accordion-header" aria-expanded="false">
                    <span>Можно ли приходить со своими девайсами?</span>
                    <span class="accordion-arrow" aria-hidden="true">▼</span>
                </button>
                <div class="accordion-body">
                    <p>Конечно! Вы можете подключить собственную мышь, клавиатуру или гарнитуру. Все столы оборудованы удобными USB-хабами для быстрого подключения устройств.</p>
                </div>
            </div>
            <div class="accordion-item">
                <button class="accordion-header" aria-expanded="false">
                    <span>Как забронировать ПК заранее?</span>
                    <span class="accordion-arrow" aria-hidden="true">▼</span>
                </button>
                <div class="accordion-body">
                    <p>Вы можете оформить бронирование онлайн на нашем сайте через раздел «Бронирование», выбрав нужную зону, дату и время, либо позвонить администратору по телефону +7 (495) 123-45-67.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Призыв к действию (CTA) -->
<section class="section section--darker" style="text-align:center; padding: 70px 0;">
    <div class="container" style="max-width: 720px;">
        <h2 class="section__title" style="margin-bottom: 20px;">Готов ворваться в игру?</h2>
        <p class="section__subtitle" style="margin-bottom: 32px;">Забронируй ПК в зале Standard или VIP прямо сейчас и получи приветственный энергетик в подарок при первом посещении!</p>
        <a href="/booking.php" class="btn btn--primary btn--large">Забронировать игровое место</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
