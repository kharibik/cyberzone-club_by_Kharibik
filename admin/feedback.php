<?php
$admin_title = 'Обращения и заявки';
require_once __DIR__ . '/admin_header.php';

// Действия
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $action = clean_input($_POST['action'] ?? '');
        $fb_id = (int)($_POST['id'] ?? 0);

        if ($action === 'mark_read') {
            query("UPDATE feedback SET is_read = 1 WHERE id = ?", [$fb_id]);
            set_flash_message('info', 'Заявка отмечена как прочитанная.');
        } elseif ($action === 'delete') {
            query("DELETE FROM feedback WHERE id = ?", [$fb_id]);
            set_flash_message('warning', 'Заявка удалена.');
        }
        redirect('/admin/feedback.php');
    }
}

$feedback = queryAll("SELECT * FROM feedback ORDER BY is_read ASC, created_at DESC");
?>

<div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); overflow:hidden;">
    <table class="cart-table" style="margin-bottom:0;" aria-label="Обращения">
        <thead>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Контакты</th>
                <th>Тема</th>
                <th>Сообщение</th>
                <th>Дата</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($feedback as $fb): ?>
                <tr style="background:<?= $fb['is_read'] ? 'transparent' : 'rgba(108, 99, 255, 0.08)' ?>;">
                    <td><strong>#<?= (int)$fb['id'] ?></strong></td>
                    <td><strong><?= e($fb['name']) ?></strong></td>
                    <td style="font-size:0.85rem;">
                        <div><?= e($fb['email']) ?></div>
                        <div style="color:var(--text-muted);"><?= e($fb['phone'] ?: '') ?></div>
                    </td>
                    <td><span class="badge badge--popular"><?= e($fb['subject']) ?></span></td>
                    <td style="max-width:320px; font-size:0.9rem;"><?= nl2br(e($fb['message'])) ?></td>
                    <td><?= e(date('d.m.Y H:i', strtotime($fb['created_at']))) ?></td>
                    <td>
                        <?= $fb['is_read'] ? '<span style="color:var(--text-muted);">Прочитано</span>' : '<span style="color:var(--success); font-weight:700;">● Новое</span>' ?>
                    </td>
                    <td>
                        <div style="display:flex; gap:6px;">
                            <?php if (!$fb['is_read']): ?>
                                <form action="/admin/feedback.php" method="POST" style="margin:0;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="mark_read">
                                    <input type="hidden" name="id" value="<?= (int)$fb['id'] ?>">
                                    <button type="submit" class="btn btn--outline btn--small" title="Отметить прочитанным">✓</button>
                                </form>
                            <?php endif; ?>
                            <form action="/admin/feedback.php" method="POST" style="margin:0;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$fb['id'] ?>">
                                <button type="submit" class="btn btn--outline btn--small" style="color:var(--danger);" onclick="return confirm('Удалить обращение?');">✕</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>