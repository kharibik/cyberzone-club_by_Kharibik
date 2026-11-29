<?php
$admin_title = 'Управление пользователями';
require_once __DIR__ . '/admin_header.php';

// Блокировка / разблокировка
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_block') {
    if (verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $user_id = (int)($_POST['user_id'] ?? 0);
        // Нельзя заблокировать самого себя!
        if ($user_id === get_current_user_id()) {
            set_flash_message('error', 'Вы не можете заблокировать собственный аккаунт администратора.');
        } else {
            query("UPDATE users SET is_blocked = NOT is_blocked WHERE id = ?", [$user_id]);
            set_flash_message('warning', 'Статус блокировки пользователя обновлен.');
        }
        redirect('/admin/users.php');
    }
}

$users = queryAll("SELECT * FROM users ORDER BY id DESC");
?>

<div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); overflow:hidden;">
    <table class="cart-table" style="margin-bottom:0;" aria-label="Пользователи">
        <thead>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>E-mail</th>
                <th>Телефон</th>
                <th>Роль</th>
                <th>Статус</th>
                <th>Дата регистрации</th>
                <th>Действие</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><strong>#<?= (int)$u['id'] ?></strong></td>
                    <td><strong><?= e($u['name']) ?></strong></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e($u['phone'] ?: '—') ?></td>
                    <td>
                        <span class="badge <?= $u['role'] === 'admin' ? 'badge--vip' : 'badge--popular' ?>">
                            <?= e($u['role']) ?>
                        </span>
                    </td>
                    <td>
                        <span style="color:<?= $u['is_blocked'] ? 'var(--danger)' : 'var(--success)' ?>; font-weight:600;">
                            <?= $u['is_blocked'] ? '🚫 Заблокирован' : '● Активен' ?>
                        </span>
                    </td>
                    <td><?= e(date('d.m.Y', strtotime($u['created_at']))) ?></td>
                    <td>
                        <?php if ((int)$u['id'] !== get_current_user_id()): ?>
                            <form action="/admin/users.php" method="POST" style="margin:0;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="toggle_block">
                                <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                                <button type="submit" class="btn btn--outline btn--small" style="color:<?= $u['is_blocked'] ? 'var(--success)' : 'var(--danger)' ?>;">
                                    <?= $u['is_blocked'] ? 'Разблокировать' : 'Заблокировать' ?>
                                </button>
                            </form>
                        <?php else: ?>
                            <span style="color:var(--text-muted); font-size:0.85rem;">(Вы)</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>