<?php
/**
 * Подключение к базе данных через PDO
 * Компьютерный клуб CyberZone
 *
 * Безопасное подключение:
 * - Подготовленные запросы (защита от SQL-инъекций)
 * - Отключение эмуляции подготовленных выражений
 * - Безопасная обработка исключений без утечки путей и структуры БД
 */

require_once __DIR__ . '/config.php';

/**
 * Получить экземпляр PDO (паттерн Singleton)
 *
 * @return PDO
 */
function getDB(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            handle_db_error($e);
        }
    }

    return $pdo;
}

/**
 * Безопасный обработчик ошибок базы данных
 * Не раскрывает пути к файлам и структуру БД наружу (требование безопасности ТЗ)
 *
 * @param Throwable $e Исключение
 */
function handle_db_error(Throwable $e): void
{
    // Логирование ошибки в файл
    if (!is_dir(ROOT_DIR . '/logs')) {
        @mkdir(ROOT_DIR . '/logs', 0755, true);
    }
    $log_message = sprintf(
        "[%s] DB Error: %s in %s:%d\n",
        date('Y-m-d H:i:s'),
        $e->getMessage(),
        $e->getFile(),
        $e->getLine()
    );
    @file_put_contents(ROOT_DIR . '/logs/db_errors.log', $log_message, FILE_APPEND);

    if (defined('DEBUG_MODE') && DEBUG_MODE) {
        die('Ошибка базы данных: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
    }

    // В обычном режиме отдаем безопасную 500 ошибку
    http_response_code(500);
    if (file_exists(ROOT_DIR . '/500.php')) {
        require_once ROOT_DIR . '/500.php';
        exit;
    }
    die('Произошла внутренняя ошибка сервера при работе с данными. Пожалуйста, попробуйте позже.');
}

/**
 * Выполнить SQL-запрос с подготовленными параметрами
 *
 * @param string $sql    SQL-запрос с плейсхолдерами
 * @param array  $params Параметры для подстановки
 * @return PDOStatement
 */
function query(string $sql, array $params = []): PDOStatement
{
    try {
        $stmt = getDB()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        handle_db_error($e);
        throw $e;
    }
}

/**
 * Получить одну запись
 *
 * @param string $sql
 * @param array $params
 * @return array|false
 */
function queryOne(string $sql, array $params = []): array|false
{
    return query($sql, $params)->fetch();
}

/**
 * Получить все записи
 *
 * @param string $sql
 * @param array $params
 * @return array
 */
function queryAll(string $sql, array $params = []): array
{
    return query($sql, $params)->fetchAll();
}

/**
 * Получить значение одного поля
 *
 * @param string $sql
 * @param array $params
 * @param int $column
 * @return mixed
 */
function queryColumn(string $sql, array $params = [], int $column = 0): mixed
{
    return query($sql, $params)->fetchColumn($column);
}

/**
 * Выполнить INSERT и вернуть ID новой записи
 *
 * @param string $sql
 * @param array $params
 * @return int
 */
function insertAndGetId(string $sql, array $params = []): int
{
    query($sql, $params);
    return (int) getDB()->lastInsertId();
}
