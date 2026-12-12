<?php
$page_title = 'Корзина';
$page_description = 'Корзина выбранных тарифов и услуг в компьютерном клубе CyberZone.';
$breadcrumbs = [
    ['title' => 'Корзина']
];
require_once __DIR__ . '/init.php';

// Обработка действий с корзиной (POST-запросы с CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        set_flash_message('error', 'Ошибка безопасности: недействительный CSRF-токен.');
        redirect('/cart.php');
    }

    $action = clean_input($_POST['action'] ?? '');
    $product_id = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 1);

    if ($action === 'add' && $product_id > 0) {
        if (add_to_cart($product_id, $quantity)) {
            set_flash_message('success', 'Товар успешно добавлен в корзину.');
        } else {
            set_flash_message('error', 'Не удалось добавить товар: позиция недоступна.');
        }
    } elseif ($action === 'update' && $product_id > 0) {
        update_cart_quantity($product_id, $quantity);
        set_flash_message('info', 'Количество позиций обновлено.');
    } elseif ($action === 'remove' && $product_id > 0) {
        remove_from_cart($product_id);
        set_flash_message('warning', 'Товар удален из корзины.');
    } elseif ($action === 'clear') {
        clear_cart();
        set_flash_message('warning', 'Корзина очищена.');
    }

    redirect('/cart.php');
}

$cart = get_cart();
$total_sum = get_cart_total();
$total_items = get_cart_count();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container section">
    <div class="section__header" style="text-align:left; margin-bottom:32px;">
        <h1 class="section__title" style="margin-bottom:8px;">Ваша корзина</h1>
        <p class="section__subtitle">Проверьте выбранные тарифы и услуги перед оформлением заказа</p>
    </div>

    <?php if (empty($cart)): ?>
        <div class="empty-state">
            <div class="empty-state__icon"><span class="icon icon--cart" aria-hidden="true"></span></div>
            <h2 class="empty-state__title">Ваша корзина пуста</h2>
            <p class="empty-state__desc">Вы пока не выбрали ни одного тарифа или услуги. Перейдите в каталог, чтобы добавить игровые часы, снеки или участие в турнирах.</p>
            <a href="/catalog.php" class="btn btn--primary btn--large">Перейти в каталог</a>
        </div>
    <?php else: ?>
        <div style="display:grid; grid-template-columns: 1fr 360px; gap:40px; align-items:start;">
            <!-- Таблица товаров -->
            <div>
                <table class="cart-table" aria-label="Товары в корзине">
                    <thead>
                        <tr>
                            <th>Наименование</th>
                            <th>Цена</th>
                            <th>Количество</th>
                            <th>Сумма</th>
                            <th>Действие</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $id => $item): 
                            $line_total = (float)$item['price'] * (int)$item['quantity'];
                        ?>
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:16px;">
                                        <img src="<?= e(get_product_image($item['image'])) ?>" alt="<?= e($item['name']) ?>" style="width:64px; height:64px; object-fit:cover; border-radius:var(--radius-sm);">
                                        <div>
                                            <a href="/product.php?id=<?= (int)$id ?>" style="font-weight:700; color:var(--text-primary); font-size:1.05rem;">
                                                <?= e($item['name']) ?>
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                <td><?= e(format_price($item['price'])) ?></td>
                                <td>
                                    <!-- Форма изменения количества -->
                                    <form action="/cart.php" method="POST" style="display:inline-flex; align-items:center; gap:6px; margin:0;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="product_id" value="<?= (int)$id ?>">
                                        <div class="quantity-control">
                                            <button type="submit" name="quantity" value="<?= max(1, $item['quantity'] - 1) ?>" class="quantity-minus" aria-label="Уменьшить">-</button>
                                            <input type="text" class="quantity-input" value="<?= (int)$item['quantity'] ?>" readonly aria-label="Количество">
                                            <button type="submit" name="quantity" value="<?= min(99, $item['quantity'] + 1) ?>" class="quantity-plus" aria-label="Увеличить">+</button>
                                        </div>
                                    </form>
                                </td>
                                <td style="font-weight:700; color:var(--secondary);"><?= e(format_price($line_total)) ?></td>
                                <td>
                                    <!-- Форма удаления -->
                                    <form action="/cart.php" method="POST" style="margin:0;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="product_id" value="<?= (int)$id ?>">
                                        <button type="submit" class="btn btn--outline btn--small" style="color:var(--danger); border-color:transparent;" title="Удалить" aria-label="Удалить позицию">✕</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <a href="/catalog.php" class="btn btn--outline">← Продолжить покупки</a>
                    <form action="/cart.php" method="POST" style="margin:0;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="clear">
                        <button type="submit" class="btn btn--outline" style="color:var(--danger);" onclick="return confirm('Вы уверены, что хотите полностью очистить корзину?');">
                            Очистить корзину
                        </button>
                    </form>
                </div>
            </div>

            <!-- Итоговый блок -->
            <aside class="cart-summary">
                <h2 style="font-size:1.3rem; font-weight:800; margin-bottom:20px; color:var(--text-primary);">Итого к оплате</h2>
                <div class="cart-summary__row">
                    <span>Всего позиций:</span>
                    <strong><?= $total_items ?> шт.</strong>
                </div>
                <div class="cart-summary__row">
                    <span>Скидка постоянного гостя:</span>
                    <strong style="color:var(--success);">0 ₽</strong>
                </div>
                <div class="cart-summary__total">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span>Итого:</span>
                        <span><?= e(format_price($total_sum)) ?></span>
                    </div>
                </div>
                <div style="margin-top:24px;">
                    <a href="/checkout.php" class="btn btn--primary btn--large btn--block">
                        Оформить заказ →
                    </a>
                </div>
            </aside>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>