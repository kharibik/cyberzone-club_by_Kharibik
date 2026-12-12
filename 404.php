<?php
if (!headers_sent()) {
    http_response_code(404);
}
$page_title = '404 — Страница не найдена';
$page_description = 'Запрашиваемая страница не существует или была перемещена.';
require_once __DIR__ . '/init.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container section" style="text-align:center; padding:80px 20px;">
    <div style="font-size:6rem; font-weight:800; color:var(--primary); text-shadow:var(--shadow-neon); margin-bottom:12px; line-height:1;">404</div>
    <h1 style="font-size:2rem; font-weight:800; margin-bottom:16px;">Раунд проигран: страница не найдена</h1>
    <p style="color:var(--text-secondary); max-width:540px; margin:0 auto 32px; font-size:1.05rem;">
        Похоже, данный URL-адрес был перемещен, удален или никогда не существовал в нашем клубе. Не расстраивайтесь, возвращайтесь на главную!
    </p>
    <div style="display:flex; justify-content:center; gap:16px;">
        <a href="/" class="btn btn--primary btn--large"><span class="icon icon--game" aria-hidden="true"></span> На главную</a>
        <a href="/catalog.php" class="btn btn--outline btn--large">Каталог тарифов</a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>