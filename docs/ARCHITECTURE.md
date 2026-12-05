# 🏛️ Архитектура системы: Компьютерный клуб «CyberZone»

Документ описывает структуру информационных потоков, пользовательские сценарии (User Flow), карту сайта и реляционную модель базы данных.

---

## 1. Карта сайта (Sitemap)

```
[Главная страница (index.php)]
├── [Каталог тарифов и услуг (catalog.php)]
│   └── [Карточка тарифа (product.php?id=X)]
│       └── [Оставить отзыв]
├── [Поиск по сайту (search.php?q=...)]
├── [Залы и оборудование (stations.php)]
├── [Онлайн-бронирование места (booking.php)]
├── [О клубе (about.php)]
├── [Контакты и обратная связь (contacts.php)]
├── [Часто задаваемые вопросы (faq.php)]
├── [Политика конфиденциальности (privacy.php)]
│
├── [Корзина покупок (cart.php)]
│   └── [Оформление заказа (checkout.php)]
│       └── [Подтверждение заказа (order-success.php?id=X)]
│
├── [Авторизация и безопасность]
│   ├── [Регистрация (register.php)]
│   ├── [Вход в аккаунт (login.php)]
│   ├── [Восстановление пароля (reset-password.php)]
│   └── [Выход (logout.php)]
│
├── [Личный кабинет игрока (profile.php)]
│   ├── [Мои заказы (orders.php)]
│   │   └── [Детали заказа (order-detail.php?id=X)]
│   ├── [Мои бронирования (my-bookings.php)]
│   └── [Избранное (favorites.php)]
│
└── [Панель администратора (/admin/)] (Доступ только роль admin)
    ├── [Дашборд и сводка (index.php)]
    ├── [Управление товарами (products.php, product_edit.php)]
    ├── [Управление категориями (categories.php)]
    ├── [Управление заказами (orders.php, order_detail.php)]
    ├── [Пользователи и блокировка (users.php)]
    ├── [Модерация отзывов (reviews.php)]
    └── [Заявки обратной связи (feedback.php)]
```

---

## 2. Основные пользовательские сценарии (User Flow)

### Сценарий 1: «Выбор тарифа → Корзина → Оформление заказа»
1. Пользователь заходит на главную страницу или в каталог (`/catalog.php`).
2. Настраивает фильтр по категории («Тарифы») и предельной стоимости.
3. Открывает карточку «Пакет Ночь 10 часов» (`/product.php?id=4`).
4. Нажимает «Добавить в корзину».
5. Переходит в корзину (`/cart.php`), проверяет состав и нажимает «Оформить заказ».
6. Заполняет имя, телефон, e-mail и выбирает способ оплаты (онлайн картой / СБП).
7. Сервер валидирует поля, создает транзакцию в БД (`orders` + `order_items`), очищает корзину.
8. Клиент перенаправляется на экран `/order-success.php?id=...` с номером брони.

### Сценарий 2: «Онлайн-бронирование игрового места в зале»
1. Авторизованный игрок переходит на страницу `/booking.php`.
2. Выбирает ПК в зале «VIP Bootcamp» (станция #6).
3. Выбирает тариф «VIP День 12 часов», дату и желаемое время старта.
4. Сервер проверяет отсутствие временных пересечений в таблице `bookings`.
5. Бронирование сохраняется со статусом `confirmed`.
6. Пользователь переходит в личный кабинет `/my-bookings.php`, где видит статус и имеет возможность отменить бронь при необходимости.

### Сценарий 3: «Администрирование и модерация»
1. Администратор логинится через `/login.php` (`admin@cyberzone.ru`).
2. Автоматически перенаправляется в `/admin/`.
3. Видит сводку новых заказов и непрочитанных обращений.
4. В разделе `/admin/reviews.php` просматривает свежие отзывы клиентов и в один клик утверждает их публикацию.
5. При необходимости блокирует нарушителя правил в `/admin/users.php`.

---

## 3. Реляционная схема базы данных (таблицы)

1. `users` (id, name, email, phone, password_hash, role, is_blocked, created_at)
2. `categories` (id, name, slug, description, image)
3. `products` (id, category_id, name, description, price, duration_hours, image, is_available, popularity, created_at)
4. `stations` (id, name, zone, specs, is_available, image)
5. `bookings` (id, user_id, station_number, date, time_start, time_end, tariff_id, status, created_at)
6. `orders` (id, user_id, total_sum, status, delivery_method, phone, name, created_at)
7. `order_items` (id, order_id, product_id, quantity, price_at_order)
8. `reviews` (id, user_id, product_id, rating, text, is_moderated, created_at)
9. `feedback` (id, name, email, phone, subject, message, is_read, created_at)
10. `favorites` (id, user_id, product_id)

---

## 4. Автономная фронтенд-витрина (`frontend.html`)

Для демонстрации UI/UX-редизайна без развёртывания локального сервера PHP/MySQL рядом с `index.php` предусмотрена автономная точка входа **`frontend.html`**:
* Файл вынесен под отдельным именем `frontend.html`, чтобы при работе на Apache/OpenServer/XAMPP корневой маршрут `/` продолжал без конфликтов обслуживать динамический **`index.php`** (`DirectoryIndex`), а файлы `includes/header.php`, `includes/footer.php`, `catalog.php` и база MySQL оставались полностью нетронутыми.
* Визуальный слой подключается через `assets/css/home.css` в новой палитре техно-лаунжа (`#0D0F14`, `#13161E`, `#C8F946`, `#8A7CFF`), локальная графика хранится в `assets/images/*.svg`, а интерактивность (фильтры форматов, поиск, избранное, модальная корзина в `localStorage` и калькулятор бронирования) обслуживается модулем `assets/js/frontend.js` совместно с `assets/js/main.js`.
* Эта же структура и дизайн-система синхронизированы с макетом Figma ([CyberZoneByKharibik](https://www.figma.com/design/Q2IVPMfyonyETsX4T2tnnE/CyberZoneByKharibik?node-id=0-1&t=9zH43ajItxtNbxI5-1)): фреймы **UI-Kit — CyberZone Studio**, **Desktop 1440px** и **Mobile 375px**.

*Архитектор и разработчик: Артур Маркосян*
*Репозиторий проекта: [https://github.com/kharibik/cyberzone-club_by_Kharibik](https://github.com/kharibik/cyberzone-club_by_Kharibik)*