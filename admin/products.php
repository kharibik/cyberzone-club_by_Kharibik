<?php
$admin_title = 'Тарифы и товары каталога';
require_once __DIR__ . '/admin_header.php';

// Удаление товара (POST + CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    if (verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $id = (int)($_POST['id'] ?? 0);
        query("DELETE FROM products WHERE id = ?", [$id]);
        set_flash_message('warning', 'Позиция успешно удалена.');
        redirect('/admin/products.php');
    }
}

// Переключение доступности
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_availability') {
    if (verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $id = (int)($_POST['id'] ?? 0);
        query("UPDATE products SET is_available = NOT is_available WHERE id = ?", [$id]);
        set_flash_message('info', 'Статус доступности обновлен.');
        redirect('/admin/products.php');
    }
}

$products = queryAll("
    SELECT p.*, c.name AS category_name 
    FROM products p 
    JOIN categories c ON p.category_id = c.id 
    ORDER BY p.id DESC
");
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
    <p style="color:var(--text-secondary); margin:0;">Всего позиций в каталоге: <strong><?= count($products) ?></strong></p>
    <a href="/admin/product_edit.php" class="btn btn--primary">
        <span class="icon icon--plus" aria-hidden="true"></span> Добавить новый тариф / товар
    </a>
</div>

<div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); overflow:hidden;">
    <table class="cart-table" style="margin-bottom:0;" aria-label="Таблица товаров">
        <thead>
            <tr>
                <th>ID</th>
                <th>Фото</th>
                <th>Наименование</th>
                <th>Категория</th>
                <th>Цена</th>
                <th>Длительность</th>
                <th>Доступен</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><strong>#<?= (int)$p['id'] ?></strong></td>
                    <td>
                        <img src="<?= e(get_product_image($p['image'])) ?>" alt="<?= e($p['name']) ?>" style="width:48px; height:48px; object-fit:cover; border-radius:var(--radius-sm);">
                    </td>
                    <td>
                        <a href="/product.php?id=<?= (int)$p['id'] ?>" target="_blank" style="font-weight:700; color:var(--text-primary);">
                            <?= e($p['name']) ?>
                        </a>
                    </td>
                    <td><span class="badge badge--popular"><?= e($p['category_name']) ?></span></td>
                    <td style="font-weight:700; color:var(--secondary);"><?= e(format_price($p['price'])) ?></td>
                    <td><?= e(format_duration($p['duration_hours']) ?: '—') ?></td>
                    <td>
                        <form action="/admin/products.php" method="POST" style="margin:0;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="toggle_availability">
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <button type="submit" class="btn btn--outline btn--small" style="color:<?= $p['is_available'] ? 'var(--success)' : 'var(--danger)' ?>;">
                                <?= $p['is_available'] ? '● Да' : '○ Нет' ?>
                            </button>
                        </form>
                    </td>
                    <td>
                        <div style="display:flex; gap:8px;">
                            <a href="/admin/product_edit.php?id=<?= (int)$p['id'] ?>" class="btn btn--outline btn--small">Ред.</a>
                            <form action="/admin/products.php" method="POST" style="margin:0;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <button type="submit" class="btn btn--outline btn--small" style="color:var(--danger);" onclick="return confirm('Удалить эту позицию?');">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>