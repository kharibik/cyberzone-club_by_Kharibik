<?php
require_once __DIR__ . '/init.php';

if (is_logged_in()) {
    // Очищаем сессионные переменные пользователя
    unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_role'], $_SESSION['user_email']);
    set_flash_message('info', 'Вы успешно вышли из учетной записи.');
}

redirect('/');