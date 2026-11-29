-- ============================================================
-- База данных для сайта "Компьютерный клуб CyberZone"
-- Кодировка: UTF-8 (utf8mb4)
-- ============================================================

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET collation_connection = 'utf8mb4_unicode_ci';

-- Удаляем базу, если существует, и создаём заново
DROP DATABASE IF EXISTS `computer_club`;
CREATE DATABASE `computer_club`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `computer_club`;

-- ============================================================
-- Таблица пользователей
-- ============================================================
CREATE TABLE `users` (
  `id`            INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `name`          VARCHAR(100)    NOT NULL,
  `email`         VARCHAR(255)    NOT NULL,
  `phone`         VARCHAR(20)     DEFAULT NULL,
  `password_hash` VARCHAR(255)    NOT NULL,
  `role`          ENUM('guest','user','admin') NOT NULL DEFAULT 'user',
  `is_blocked`    TINYINT(1)      NOT NULL DEFAULT 0,
  `created_at`    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Категории товаров / услуг
-- ============================================================
CREATE TABLE `categories` (
  `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(100)    NOT NULL,
  `slug`        VARCHAR(100)    NOT NULL,
  `description` TEXT            DEFAULT NULL,
  `image`       VARCHAR(255)    DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Товары / услуги / тарифы
-- ============================================================
CREATE TABLE `products` (
  `id`             INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `category_id`    INT UNSIGNED    NOT NULL,
  `name`           VARCHAR(200)    NOT NULL,
  `description`    TEXT            DEFAULT NULL,
  `price`          DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  `duration_hours` DECIMAL(4,1)    DEFAULT NULL COMMENT 'Длительность в часах (для тарифов)',
  `image`          VARCHAR(255)    DEFAULT NULL,
  `is_available`   TINYINT(1)      NOT NULL DEFAULT 1,
  `popularity`     INT UNSIGNED    NOT NULL DEFAULT 0,
  `created_at`     DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_popularity` (`popularity` DESC),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`)
    REFERENCES `categories`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Игровые станции
-- ============================================================
CREATE TABLE `stations` (
  `id`           INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(50)    NOT NULL,
  `zone`         ENUM('Standard','VIP','Console') NOT NULL DEFAULT 'Standard',
  `specs`        TEXT           DEFAULT NULL COMMENT 'Характеристики ПК',
  `is_available` TINYINT(1)     NOT NULL DEFAULT 1,
  `image`        VARCHAR(255)   DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Заказы
-- ============================================================
CREATE TABLE `orders` (
  `id`              INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `user_id`         INT UNSIGNED   NOT NULL,
  `total_sum`       DECIMAL(10,2)  NOT NULL DEFAULT 0.00,
  `status`          ENUM('new','confirmed','completed','cancelled') NOT NULL DEFAULT 'new',
  `delivery_method` VARCHAR(50)    DEFAULT NULL COMMENT 'Способ получения: на месте / доставка',
  `address`         VARCHAR(500)   DEFAULT NULL,
  `phone`           VARCHAR(20)    DEFAULT NULL,
  `name`            VARCHAR(100)   DEFAULT NULL,
  `created_at`      DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_orders_user` (`user_id`),
  KEY `idx_orders_status` (`status`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`)
    REFERENCES `users`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Позиции заказа
-- ============================================================
CREATE TABLE `order_items` (
  `id`             INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `order_id`       INT UNSIGNED   NOT NULL,
  `product_id`     INT UNSIGNED   NOT NULL,
  `quantity`        INT UNSIGNED   NOT NULL DEFAULT 1,
  `price_at_order` DECIMAL(10,2)  NOT NULL COMMENT 'Цена на момент заказа',
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order` (`order_id`),
  KEY `idx_order_items_product` (`product_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`)
    REFERENCES `orders`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`)
    REFERENCES `products`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Отзывы
-- ============================================================
CREATE TABLE `reviews` (
  `id`           INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `user_id`      INT UNSIGNED   NOT NULL,
  `product_id`   INT UNSIGNED   NOT NULL,
  `rating`       TINYINT UNSIGNED NOT NULL COMMENT 'Оценка от 1 до 5',
  `text`         TEXT           DEFAULT NULL,
  `is_moderated` TINYINT(1)     NOT NULL DEFAULT 0,
  `created_at`   DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_reviews_product` (`product_id`),
  KEY `idx_reviews_user` (`user_id`),
  CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`)
    REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`)
    REFERENCES `products`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_reviews_rating` CHECK (`rating` BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Обратная связь (форма «Связаться с нами»)
-- ============================================================
CREATE TABLE `feedback` (
  `id`         INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100)   NOT NULL,
  `email`      VARCHAR(255)   DEFAULT NULL,
  `phone`      VARCHAR(20)    DEFAULT NULL,
  `subject`    VARCHAR(255)   DEFAULT NULL,
  `message`    TEXT           NOT NULL,
  `is_read`    TINYINT(1)     NOT NULL DEFAULT 0,
  `created_at` DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Избранное
-- ============================================================
CREATE TABLE `favorites` (
  `id`         INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `user_id`    INT UNSIGNED   NOT NULL,
  `product_id` INT UNSIGNED   NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_favorites_user_product` (`user_id`, `product_id`),
  KEY `idx_favorites_product` (`product_id`),
  CONSTRAINT `fk_favorites_user` FOREIGN KEY (`user_id`)
    REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_favorites_product` FOREIGN KEY (`product_id`)
    REFERENCES `products`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Бронирования
-- ============================================================
CREATE TABLE `bookings` (
  `id`             INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `user_id`        INT UNSIGNED   NOT NULL,
  `station_number` INT UNSIGNED   NOT NULL COMMENT 'ID станции',
  `date`           DATE           NOT NULL,
  `time_start`     TIME           NOT NULL,
  `time_end`       TIME           NOT NULL,
  `tariff_id`      INT UNSIGNED   DEFAULT NULL COMMENT 'ID выбранного тарифа (product)',
  `status`         ENUM('pending','confirmed','active','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at`     DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_bookings_user` (`user_id`),
  KEY `idx_bookings_station` (`station_number`),
  KEY `idx_bookings_date` (`date`),
  CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`)
    REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_bookings_station` FOREIGN KEY (`station_number`)
    REFERENCES `stations`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_bookings_tariff` FOREIGN KEY (`tariff_id`)
    REFERENCES `products`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- НАЧАЛЬНЫЕ ДАННЫЕ (seed)
-- ============================================================

-- ------------------------------------------------------------
-- Тестовые пользователи
-- Пароли хешированы через password_hash() в PHP (bcrypt)
-- Admin123! => $2y$10$...  User123! => $2y$10$...
-- ------------------------------------------------------------
INSERT INTO `users` (`name`, `email`, `phone`, `password_hash`, `role`, `is_blocked`) VALUES
-- admin@cyberzone.ru / Admin123!
('Администратор', 'admin@cyberzone.ru', '+7 (900) 123-45-67',
 '$2y$10$YEqSCy9MBwzMiMq0kS2bYONJGHeRNRMNFfxHCMHGO2QfVzIR5qAWe', 'admin', 0),
-- user@mail.ru / User123!
('Иван Петров', 'user@mail.ru', '+7 (912) 345-67-89',
 '$2y$10$WPcVB.LE0bFvGKw3jJlgXeaFdS9TS8JEPvhTCMG/JfGnH2uDz.1Rm', 'user', 0),
-- blocked@mail.ru / Blocked123!
('Заблокированный Пользователь', 'blocked@mail.ru', '+7 (999) 000-00-00',
 '$2y$10$JIKgs3xyFYVCVS.JScNaruZSXV7mTFjZxERZ0rZ0dBRxzgLCTDVFm', 'user', 1);

-- ------------------------------------------------------------
-- Категории
-- ------------------------------------------------------------
INSERT INTO `categories` (`name`, `slug`, `description`, `image`) VALUES
('Тарифы', 'tariffs', 'Игровые тарифы и абонементы для посещения клуба', 'categories/tariffs.jpg'),
('Еда и напитки', 'food-drinks', 'Снеки, энергетики, кофе и другие напитки', 'categories/food.jpg'),
('Аренда периферии', 'peripherals', 'Аренда премиальных игровых устройств', 'categories/peripherals.jpg'),
('Турниры', 'tournaments', 'Участие в киберспортивных турнирах', 'categories/tournaments.jpg'),
('Дополнительные услуги', 'extras', 'Печать, сканирование и прочие услуги', 'categories/extras.jpg');

-- ------------------------------------------------------------
-- Товары / Услуги / Тарифы (25 позиций)
-- ------------------------------------------------------------
INSERT INTO `products` (`category_id`, `name`, `description`, `price`, `duration_hours`, `image`, `is_available`, `popularity`) VALUES
-- Тарифы (category_id = 1)
(1, 'Стандарт — 1 час',       'Один час игры за стандартным ПК. Доступ ко всем играм из библиотеки клуба.', 150.00, 1.0,  'products/tariff_1h.jpg',       1, 95),
(1, 'Стандарт — 3 часа',      'Три часа за стандартным ПК. Выгоднее почасового тарифа!',                    400.00, 3.0,  'products/tariff_3h.jpg',       1, 82),
(1, 'Стандарт — 5 часов',     'Пять часов непрерывной игры. Идеально для длинных сессий.',                  600.00, 5.0,  'products/tariff_5h.jpg',       1, 70),
(1, 'Ночной тариф',           'С 22:00 до 08:00. 10 часов игры по сниженной цене!',                        700.00, 10.0, 'products/tariff_night.jpg',    1, 88),
(1, 'Весь день',              'Безлимитный доступ с 10:00 до 22:00. Играй сколько хочешь!',                 900.00, 12.0, 'products/tariff_allday.jpg',   1, 65),
(1, 'VIP — 1 час',            'Час игры в VIP-зоне: мощный ПК, кресло Herman Miller, 240Hz монитор.',       300.00, 1.0,  'products/tariff_vip_1h.jpg',   1, 75),
(1, 'VIP — 3 часа',           'Три часа в VIP-зоне с максимальным комфортом.',                              800.00, 3.0,  'products/tariff_vip_3h.jpg',   1, 60),
(1, 'VIP — Ночной',           'Ночь в VIP-зоне (22:00–08:00). Премиум-комфорт.',                          1200.00, 10.0, 'products/tariff_vip_night.jpg',1, 50),
(1, 'Консоль — 1 час',        'Час на PlayStation 5 или Xbox Series X. До 4 игроков.',                      250.00, 1.0,  'products/tariff_console_1h.jpg', 1, 55),
(1, 'Абонемент — 10 часов',   'Пакет из 10 часов. Используйте в любое время в течение месяца.',            1200.00, 10.0, 'products/tariff_10h.jpg',      1, 40),

-- Еда и напитки (category_id = 2)
(2, 'Энергетик Red Bull',     'Red Bull 250 мл. Крылья для победы!',                                       150.00, NULL, 'products/redbull.jpg',         1, 90),
(2, 'Кофе Американо',         'Свежесваренный американо, 300 мл.',                                         120.00, NULL, 'products/coffee.jpg',          1, 85),
(2, 'Кофе Капучино',          'Нежный капучино с молочной пенкой, 350 мл.',                                 150.00, NULL, 'products/cappuccino.jpg',      1, 78),
(2, 'Пицца Пепперони',        'Мини-пицца пепперони, 25 см. Горячая и сытная.',                             350.00, NULL, 'products/pizza.jpg',           1, 72),
(2, 'Чипсы Lays',             'Чипсы Lays в ассортименте, 150 г.',                                         100.00, NULL, 'products/chips.jpg',           1, 68),
(2, 'Вода',                   'Бутилированная вода 0.5 л.',                                                  60.00, NULL, 'products/water.jpg',           1, 50),
(2, 'Сэндвич с курицей',      'Горячий сэндвич с куриной грудкой, сыром и овощами.',                        250.00, NULL, 'products/sandwich.jpg',        1, 62),
(2, 'Энергетик Monster',      'Monster Energy 500 мл. Заряд на всю ночь!',                                 180.00, NULL, 'products/monster.jpg',         1, 80),

-- Аренда периферии (category_id = 3)
(3, 'Гарнитура HyperX Cloud II', 'Игровая гарнитура HyperX Cloud II. Объёмный звук 7.1.',                  100.00, NULL, 'products/headset.jpg',         1, 45),
(3, 'Мышь Logitech G Pro',       'Беспроводная игровая мышь Logitech G Pro X Superlight.',                  80.00,  NULL, 'products/mouse.jpg',           1, 38),
(3, 'Коврик XXL',                'Игровой коврик 900×400 мм для комфортной игры.',                           50.00,  NULL, 'products/mousepad.jpg',        1, 25),

-- Турниры (category_id = 4)
(4, 'Турнир CS2 — Регистрация',          'Вступительный взнос на еженедельный турнир по CS2. Призовой фонд 10 000 ₽.',    500.00,  NULL, 'products/tournament_cs2.jpg',    1, 92),
(4, 'Турнир Dota 2 — Регистрация',       'Вступительный взнос на турнир по Dota 2. Призовой фонд 15 000 ₽.',              500.00,  NULL, 'products/tournament_dota.jpg',   1, 85),
(4, 'Турнир FIFA — Регистрация',         'Участие в турнире FIFA на консолях. Призовой фонд 5 000 ₽.',                    300.00,  NULL, 'products/tournament_fifa.jpg',   1, 55),

-- Дополнительные услуги (category_id = 5)
(5, 'Печать документов (ч/б, 1 стр.)',   'Черно-белая печать, формат А4.',                                               10.00,   NULL, 'products/print.jpg',            1, 15);

-- ------------------------------------------------------------
-- Игровые станции (10 шт.)
-- ------------------------------------------------------------
INSERT INTO `stations` (`name`, `zone`, `specs`, `is_available`, `image`) VALUES
('PC-01', 'Standard', 'Intel i5-13400F, RTX 4060, 16 ГБ ОЗУ, 165Hz монитор',               1, 'stations/pc01.jpg'),
('PC-02', 'Standard', 'Intel i5-13400F, RTX 4060, 16 ГБ ОЗУ, 165Hz монитор',               1, 'stations/pc02.jpg'),
('PC-03', 'Standard', 'Intel i5-13400F, RTX 4060, 16 ГБ ОЗУ, 165Hz монитор',               1, 'stations/pc03.jpg'),
('PC-04', 'Standard', 'AMD Ryzen 5 7600, RTX 4060 Ti, 16 ГБ ОЗУ, 165Hz монитор',           1, 'stations/pc04.jpg'),
('PC-05', 'Standard', 'AMD Ryzen 5 7600, RTX 4060 Ti, 16 ГБ ОЗУ, 165Hz монитор',           0, 'stations/pc05.jpg'),
('VIP-01', 'VIP',     'Intel i7-14700K, RTX 4080, 32 ГБ ОЗУ, 240Hz OLED монитор, кресло Herman Miller', 1, 'stations/vip01.jpg'),
('VIP-02', 'VIP',     'Intel i9-14900K, RTX 4090, 32 ГБ ОЗУ, 240Hz OLED монитор, кресло Herman Miller', 1, 'stations/vip02.jpg'),
('VIP-03', 'VIP',     'AMD Ryzen 9 7950X, RTX 4090, 64 ГБ ОЗУ, 4K 240Hz монитор, кресло Secretlab',    1, 'stations/vip03.jpg'),
('Console-01', 'Console', 'PlayStation 5, 65\" 4K TV, DualSense контроллер ×4',                1, 'stations/console01.jpg'),
('Console-02', 'Console', 'Xbox Series X, 55\" 4K TV, контроллер ×4, Game Pass Ultimate',     1, 'stations/console02.jpg');

-- ------------------------------------------------------------
-- Тестовые заказы
-- ------------------------------------------------------------
INSERT INTO `orders` (`user_id`, `total_sum`, `status`, `delivery_method`, `phone`, `name`, `created_at`) VALUES
(2, 550.00,  'completed', 'на месте', '+7 (912) 345-67-89', 'Иван Петров',  '2026-11-20 14:30:00'),
(2, 1050.00, 'confirmed', 'на месте', '+7 (912) 345-67-89', 'Иван Петров',  '2026-11-25 18:00:00'),
(2, 300.00,  'new',       'на месте', '+7 (912) 345-67-89', 'Иван Петров',  '2026-11-28 10:15:00'),
(1, 150.00,  'completed', 'на месте', '+7 (900) 123-45-67', 'Администратор','2026-11-15 12:00:00');

-- Позиции заказов
INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `price_at_order`) VALUES
-- Заказ 1: Стандарт 3 часа + энергетик
(1, 2,  1, 400.00),
(1, 11, 1, 150.00),
-- Заказ 2: VIP 3 часа + пицца + кофе
(2, 7,  1, 800.00),
(2, 14, 1, 350.00),  -- пицца ценой на момент заказа, допустим скидка была
-- Заказ 3: Турнир FIFA
(3, 24, 1, 300.00),
-- Заказ 4: Стандарт 1 час
(4, 1,  1, 150.00);

-- ------------------------------------------------------------
-- Тестовые отзывы
-- ------------------------------------------------------------
INSERT INTO `reviews` (`user_id`, `product_id`, `rating`, `text`, `is_moderated`, `created_at`) VALUES
(2, 1, 5, 'Отличный клуб! Компьютеры мощные, интернет быстрый. Приду ещё!',           1, '2026-11-20 16:00:00'),
(2, 4, 4, 'Ночной тариф — огонь! Единственное — хотелось бы более удобные кресла в стандартной зоне.', 1, '2026-11-21 09:30:00'),
(2, 7, 5, 'VIP-зона просто космос. 4090 тянет всё на ультрах. Кресло супер комфортное.', 1, '2026-11-25 20:00:00'),
(2, 14, 4, 'Пицца вкусная, но маловата для своей цены. В целом норм.',                   1, '2026-11-25 19:00:00'),
(2, 11, 5, 'Ред булл всегда холодный, как и должно быть.',                                0, '2026-11-28 11:00:00'),
(1, 22, 5, 'Турнир по CS2 был организован отлично! Призы выдали сразу. Ждём следующий!', 1, '2026-11-16 10:00:00');

-- ------------------------------------------------------------
-- Тестовые бронирования
-- ------------------------------------------------------------
INSERT INTO `bookings` (`user_id`, `station_number`, `date`, `time_start`, `time_end`, `tariff_id`, `status`, `created_at`) VALUES
(2, 1, '2026-11-29', '14:00:00', '17:00:00', 2, 'confirmed', '2026-11-28 20:00:00'),
(2, 6, '2026-11-30', '18:00:00', '21:00:00', 7, 'pending',   '2026-11-29 10:00:00'),
(1, 9, '2026-11-30', '15:00:00', '16:00:00', 9, 'confirmed', '2026-11-29 09:00:00'),
(2, 3, '2026-12-01', '22:00:00', '08:00:00', 4, 'pending',   '2026-11-29 12:00:00');

-- ------------------------------------------------------------
-- Тестовые обращения обратной связи
-- ------------------------------------------------------------
INSERT INTO `feedback` (`name`, `email`, `phone`, `subject`, `message`, `is_read`, `created_at`) VALUES
('Мария Сидорова', 'maria@yandex.ru', '+7 (905) 111-22-33', 'Вопрос о турнирах',
 'Здравствуйте! Подскажите, когда следующий турнир по Valorant? И можно ли участвовать командой из 3 человек?', 0, '2026-11-27 15:30:00'),
('Алексей Козлов', 'alex.k@gmail.com', NULL, 'Предложение',
 'Было бы здорово добавить зону с VR-шлемами! Думаю, многие бы оценили.', 1, '2026-11-25 11:00:00');

-- ------------------------------------------------------------
-- Тестовое избранное
-- ------------------------------------------------------------
INSERT INTO `favorites` (`user_id`, `product_id`) VALUES
(2, 1),
(2, 4),
(2, 7),
(2, 11),
(2, 22);
