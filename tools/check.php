<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

$root = dirname(__DIR__);
require $root . '/web/includes/environment.php';
try {
    if (version_compare(PHP_VERSION, '8.3.0', '<')) throw new RuntimeException('Требуется PHP 8.3 или новее.');
    foreach (['pdo_mysql', 'mbstring', 'session', 'json'] as $extension) {
        if (!extension_loaded($extension)) throw new RuntimeException('Отсутствует расширение: ' . $extension);
    }
    $path = getenv('CODETRAINER_PRIVATE_CONFIG') ?: $root . '/private/config.php';
    if (!is_file($path)) throw new RuntimeException('Подготовьте private/config.php или CODETRAINER_PRIVATE_CONFIG.');
    $raw = require $path;
    $sessions = $root . '/runtime/sessions';
    if (is_array($raw) && ($raw['session_path'] ?? '') === $sessions && !is_dir($sessions) && !mkdir($sessions, 0700, true) && !is_dir($sessions)) throw new RuntimeException('Не удалось создать каталог сессий.');
    $config = ctConfiguration(is_array($raw) ? $raw : []);
    $pdo = new PDO('mysql:host=' . $config['db_host'] . ';port=' . $config['db_port'] . ';dbname=' . $config['db_name'] . ';charset=utf8mb4', $config['db_user'], $config['db_password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec('SET SESSION TRANSACTION READ ONLY');
    $tables = [];
    foreach (['categories', 'questions', 'settings', 'user_knowledge', 'user_progress', 'users'] as $table) $tables[$table] = (int) $pdo->query('SELECT COUNT(*) FROM `' . $table . '`')->fetchColumn();
    $catalog = json_decode(file_get_contents($root . '/database/catalog.json'), true, 512, JSON_THROW_ON_ERROR);
    $actualTables = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")->fetchAll(PDO::FETCH_COLUMN);
    $expectedTables = array_column($catalog['tables'], 'name');
    sort($actualTables); sort($expectedTables);
    if ($actualTables !== $expectedTables) throw new RuntimeException('Состав таблиц не соответствует схеме.');
    foreach ($catalog['tables'] as $table) if (($tables[$table['name']] ?? null) !== $table['rows']) throw new RuntimeException('Неполное учебное наполнение.');
    foreach ($catalog['tables'] as $table) {
        $actualColumns = $pdo->query('SHOW COLUMNS FROM `' . $table['name'] . '`')->fetchAll(PDO::FETCH_ASSOC);
        if (array_column($actualColumns, 'Field') !== array_column($table['columns'], 'column')) throw new RuntimeException('Состав столбцов не соответствует схеме.');
        foreach ($actualColumns as $index => $column) {
            $expected = $table['columns'][$index];
            if (strtolower($column['Type']) !== strtolower($expected['type']) || $column['Null'] !== $expected['nullable']) throw new RuntimeException('Тип столбца не соответствует схеме.');
        }
    }
    $columns = (int) $pdo->query('SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE()')->fetchColumn();
    $foreignKeys = (int) $pdo->query('SELECT COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE()')->fetchColumn();
    if ($columns !== $catalog['columns'] || $foreignKeys !== 6) throw new RuntimeException('Структура базы не соответствует схеме.');
    $roles = $pdo->query('SELECT id,role FROM users WHERE id IN (1,2) ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    if (count($roles) !== 2 || $roles[0]['role'] !== 'user' || $roles[1]['role'] !== 'admin') throw new RuntimeException('В базе отсутствуют учебные роли.');
    echo json_encode(['status' => 'ok', 'php' => PHP_VERSION, 'tables' => $tables, 'columns' => $columns, 'foreign_keys' => $foreignKeys, 'demo_roles' => ['student', 'admin']], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, "Проверка установки не пройдена. Проверьте PHP, закрытую конфигурацию, права сессий и подключение к отдельной базе.\n");
    exit(1);
}
