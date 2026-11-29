<?php
if (!headers_sent()) {
    http_response_code(500);
}
$page_title = '500 — Ошибка сервера';
$page_description = 'Произошла внутренняя ошибка сервера.';
require_once __DIR__ . '/init.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container section" style="text-align:center; padding:80px 20px;">
    <div style="font-size:6rem; font-weight:800; color:var(--danger); text-shadow:0 0 20px rgba(255,59,48,0.5); margin-bottom:12px; line-height:1;">500</div>
    <h1 style="font-size:2rem; font-weight:800; margin-bottom:16px;">Технический перерыв в клубе</h1>
    <p style="color:var(--text-secondary); max-width:540px; margin:0 auto 32px; font-size:1.05rem;">
        На сервере произошла внутренняя ошибка. Наши системные администраторы уже работают над восстановлением соединения. Попробуйте обновить страницу через пару минут.
    </p>
    <div style="display:flex; justify-content:center; gap:16px;">
        <a href="/" class="btn btn--primary btn--large">Вернуться на главную</a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>