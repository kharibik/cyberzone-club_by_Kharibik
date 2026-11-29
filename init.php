<?php
/**
 * Инициализация приложения CyberZone (Компьютерный клуб)
 * Подключается в начале каждого исполняемого файла
 */

// Установка внутренней кодировки UTF-8
mb_internal_encoding('UTF-8');

// Подключение файла конфигурации
require_once __DIR__ . '/config.php';

// Безопасные заголовки HTTP (защита от Clickjacking, XSS и MIME-sniffing)
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');

// Настройка вывода ошибок
if (defined('DEBUG_MODE') && DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Старт сессии с безопасными параметрами
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    session_start();
}

// Подключение базы данных и функций
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

// Проверка актуального статуса пользователя (блокировка is_blocked)
check_user_status();

// Генерация CSRF-токена для текущей сессии
generate_csrf_token();
