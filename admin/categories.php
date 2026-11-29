<?php
$admin_title = 'Управление категориями каталога';
require_once __DIR__ . '/admin_header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $error = 'Ошибка безопасности CSRF.';
    } else {
        $action = clean_input($_POST['action'] ?? '');

        if ($action === 'create') {
            $name = clean_input($_POST['name'] ?? '');
            $slug = clean_input($_POST['slug'] ?? '');
            $description = clean_input($_POST['description'] ?? '');

            if (mb_strlen($name) < 2) {
                $error = 'Укажите название категории.';
            } else {
                if (!$slug) {
                    $slug = 'cat-' . time();
                }
                insertAndGetId("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)", [$name, $slug, $description]);
                set_flash_message('success', 'Категория успешно создана.');
                redirect('/admin/categories.php');
            }
        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            $count = (int)queryColumn("SELECT COUNT(*) FROM products WHERE category_id = ?", [$id]);
            if ($count > 0) {
                set_flash_message('error', 'Нельзя удалить категорию: в ней содержатся товары (' . $count . ' шт.).');
            } else {
                query("DELETE FROM categories WHERE id = ?", [$id]);
                set_flash_message('warning', 'Категория удалена.');
            }
            redirect('/admin/categories.php');
        }
    }
}

$categories = queryAll("
    SELECT c.*, COUNT(p.id) AS products_count 
    FROM categories c 
    LEFT JOIN products p ON c.id = p.category_id 
    GROUP BY c.id 
    ORDER BY c.id ASC
");
?>

<div style="display:grid; grid-template-columns: 1fr 340px; gap:32px; align-items:start;">
    <!-- Список категорий -->
    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); overflow:hidden;">
        <table class="cart-table" style="margin-bottom:0;" aria-label="Категории каталога">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Slug</th>
                    <th>Товаров</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><strong>#<?= (int)$cat['id'] ?></strong></td>
                        <td><strong><?= e($cat['name']) ?></strong></td>
                        <td style="color:var(--text-muted); font-size:0.85rem;"><?= e($cat['slug']) ?></td>
                        <td><?= (int)$cat['products_count'] ?> шт.</td>
                        <td>
                            <form action="/admin/categories.php" method="POST" style="margin:0;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
                                <button type="submit" class="btn btn--outline btn--small" style="color:var(--danger);" onclick="return confirm('Удалить категорию?');">
                                    Удалить
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Форма добавления -->
    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:24px;">
        <h2 style="font-size:1.2rem; font-weight:700; margin-bottom:16px;">Добавить категорию</h2>
        <?php if ($error): ?>
            <div class="flash-message flash-message--error" style="margin-bottom:16px; padding:10px; border-radius:var(--radius-sm);">
                <?= e($error) ?>
            </div>
        <?php endif; ?>
        <form action="/admin/categories.php" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="create">

            <div class="form-group">
                <label for="c-name" class="form-label form-label--required">Название</label>
                <input type="text" id="c-name" name="name" class="form-input" required placeholder="Например: Снеки">
            </div>

            <div class="form-group">
                <label for="c-slug" class="form-label">Слаг (URL)</label>
                <input type="text" id="c-slug" name="slug" class="form-input" placeholder="snacks">
            </div>

            <div class="form-group">
                <label for="c-desc" class="form-label">Краткое описание</label>
                <textarea id="c-desc" name="description" class="form-textarea" rows="2"></textarea>
            </div>

            <button type="submit" class="btn btn--primary btn--block">Создать</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>