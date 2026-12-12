<?php
$admin_title = 'Модерация отзывов';
require_once __DIR__ . '/../init.php';
require_admin();

// Одобрение или удаление отзыва
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $action = clean_input($_POST['action'] ?? '');
        $review_id = (int)($_POST['review_id'] ?? 0);

        if ($action === 'approve') {
            query("UPDATE reviews SET is_moderated = 1 WHERE id = ?", [$review_id]);
            set_flash_message('success', 'Отзыв одобрен и опубликован на сайте.');
        } elseif ($action === 'delete') {
            query("DELETE FROM reviews WHERE id = ?", [$review_id]);
            set_flash_message('warning', 'Отзыв удален.');
        }
        redirect('/admin/reviews.php');
    }
}

$reviews = queryAll("
    SELECT r.*, u.name AS user_name, p.name AS product_name 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    JOIN products p ON r.product_id = p.id 
    ORDER BY r.is_moderated ASC, r.created_at DESC
");
require_once __DIR__ . '/admin_header.php';
?>

<div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); overflow:hidden;">
    <table class="cart-table" style="margin-bottom:0;" aria-label="Модерация отзывов">
        <thead>
            <tr>
                <th>ID</th>
                <th>Пользователь</th>
                <th>Тариф</th>
                <th>Оценка</th>
                <th>Текст отзыва</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reviews as $rev): ?>
                <tr>
                    <td><strong>#<?= (int)$rev['id'] ?></strong></td>
                    <td><strong><?= e($rev['user_name']) ?></strong></td>
                    <td><?= e($rev['product_name']) ?></td>
                    <td style="color:#FFD700;"><?= render_stars($rev['rating']) ?></td>
                    <td style="max-width:300px; font-size:0.9rem;"><?= e($rev['text']) ?></td>
                    <td>
                        <?= $rev['is_moderated'] ? '<span class="badge" style="background:var(--success); color:#000;">Опубликован</span>' : '<span class="badge" style="background:var(--warning); color:#000;">На модерации</span>' ?>
                    </td>
                    <td>
                        <div style="display:flex; gap:8px;">
                            <?php if (!$rev['is_moderated']): ?>
                                <form action="/admin/reviews.php" method="POST" style="margin:0;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="approve">
                                    <input type="hidden" name="review_id" value="<?= (int)$rev['id'] ?>">
                                    <button type="submit" class="btn btn--primary btn--small">Одобрить</button>
                                </form>
                            <?php endif; ?>
                            <form action="/admin/reviews.php" method="POST" style="margin:0;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="review_id" value="<?= (int)$rev['id'] ?>">
                                <button type="submit" class="btn btn--outline btn--small" style="color:var(--danger);" onclick="return confirm('Удалить этот отзыв?');">✕</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
