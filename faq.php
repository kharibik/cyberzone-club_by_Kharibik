<?php
$page_title = 'Вопросы и ответы (FAQ)';
$page_description = 'Часто задаваемые вопросы о компьютерном клубе CyberZone: правила, бронирование, девайсы, возрастные ограничения.';
$breadcrumbs = [
    ['title' => 'FAQ']
];
require_once __DIR__ . '/init.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container section">
    <div class="section__header" style="max-width:760px; margin-bottom:48px;">
        <h1 class="section__title" style="margin-bottom:12px;">Вопросы и ответы</h1>
        <p class="section__subtitle">Здесь собраны подробные ответы на популярные вопросы о посещении, бронировании и правилах клуба</p>
    </div>

    <div class="accordion" data-single="true">
        <div class="accordion-item">
            <button class="accordion-header" aria-expanded="false">
                <span>1. Какие возрастные ограничения действуют в клубе?</span>
                <span class="accordion-arrow">▼</span>
            </button>
            <div class="accordion-body">
                <p>Клуб открыт для гостей любого возраста в дневное время. Однако с 22:00 до 06:00 несовершеннолетние лица (до 18 лет) могут находиться в клубе только в сопровождении родителей или законных представителей в соответствии с законодательством РФ.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header" aria-expanded="false">
                <span>2. Как работает онлайн-бронирование игровых мест?</span>
                <span class="accordion-arrow">▼</span>
            </button>
            <div class="accordion-body">
                <p>Вы можете выбрать интересующую зону (Standard, VIP Bootcamp или PS5 Lounge), дату, время начала сессии и тариф на странице «Бронирование». Забронированное место закрепляется за вами на 15 минут от указанного времени.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header" aria-expanded="false">
                <span>3. Можно ли приходить со своей клавиатурой, мышкой или наушниками?</span>
                <span class="accordion-arrow">▼</span>
            </button>
            <div class="accordion-body">
                <p>Да, конечно! Мы приветствуем игроков со своими девайсами. На каждом игровом столе предусмотрены удобные USB-хабы для быстрого подключения мышек, клавиатур и гарнитур без необходимости двигать системный блок.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header" aria-expanded="false">
                <span>4. Какие игры установлены на компьютерах?</span>
                <span class="accordion-arrow">▼</span>
            </button>
            <div class="accordion-body">
                <p>На всех станциях предустановлены и обновлены CS2, Dota 2, Valorant, Apex Legends, PUBG, GTA V, Fortnite, Rust, Call of Duty: Warzone, Rainbow Six Siege, а также клиенты Steam, Epic Games, Riot, Battle.net и VK Play.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header" aria-expanded="false">
                <span>5. Можно ли приносить с собой еду и напитки?</span>
                <span class="accordion-arrow">▼</span>
            </button>
            <div class="accordion-body">
                <p>В клубе работает снек-бар с горячими блюдами, сэндвичами, кофе и энергетиками. Приносить с собой горячую пахучую еду (фастфуд) запрещено во избежание порчи оборудования и дискомфорта других игроков.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header" aria-expanded="false">
                <span>6. Что делать, если не успел отыграть всё оплаченное время?</span>
                <span class="accordion-arrow">▼</span>
            </button>
            <div class="accordion-body">
                <p>Если вы играете по почасовому тарифу, неизрасходованный баланс времени сохраняется на вашем клубном аккаунте и вы можете использовать его в следующее посещение. Пакетные тарифы (например, «Пакет Ночь») действуют строго в рамках своего интервала.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header" aria-expanded="false">
                <span>7. Как зарегистрироваться на регулярные клубные турниры?</span>
                <span class="accordion-arrow">▼</span>
            </button>
            <div class="accordion-body">
                <p>Анонсы турниров публикуются на главной странице и в каталоге в категории «Турниры». Вы можете оплатить билет участника онлайн через сайт и присоединиться к сетке соревнования.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header" aria-expanded="false">
                <span>8. Какие способы оплаты принимаются?</span>
                <span class="accordion-arrow">▼</span>
            </button>
            <div class="accordion-body">
                <p>Мы принимаем оплату онлайн через СБП, банковские карты (МИР, Visa, Mastercard), а также наличные и безналичные платежи на ресепшн клуба.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>