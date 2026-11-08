<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__) . '/web/includes/environment.php';

$base = ['db_host' => '127.0.0.1', 'db_port' => 3306, 'db_name' => 'codetrainer_example', 'db_user' => 'viewer', 'db_password' => 'fixture-not-a-credential', 'base_url' => 'http://127.0.0.1:8080', 'session_path' => sys_get_temp_dir()];
$checks = 0;
$assert = static function (bool $condition) use (&$checks): void { ++$checks; if (!$condition) throw new RuntimeException('Configuration assertion failed'); };
foreach (['http://127.0.0.1:8080', 'http://localhost:8080/', 'http://[::1]:8080', 'https://example.org', 'https://EXAMPLE.org:443/'] as $url) {
    $assert(ctConfiguration(array_replace($base, ['base_url' => $url]))['db_name'] === 'codetrainer_example');
}
foreach (['http://example.org', 'http://localhost.evil.test', 'https://user@example.org', 'https://example.org/path', 'https://example.org?x=1', "https://example.org\r\n", 'https://example.org#part', 'file:///tmp/file', '//example.org', 'null'] as $url) {
    try { ctConfiguration(array_replace($base, ['base_url' => $url])); $assert(false); } catch (InvalidArgumentException $error) { $assert(true); }
}
foreach (['db_name' => ['bad;DROP', '../name', '', [], str_repeat('a', 65)], 'db_host' => ['127.0.0.1;port=1', '../mysql', []], 'db_port' => [0, 65536, '3;4', [], ''], 'db_password' => ['', null, []], 'session_path' => ['/a/directory/which/does/not/exist']] as $field => $values) {
    foreach ($values as $value) {
        try { ctConfiguration(array_replace($base, [$field => $value])); $assert(false); } catch (InvalidArgumentException $error) { $assert(true); }
    }
}
foreach (['db_name', 'db_user', 'db_password', 'base_url'] as $field) {
    $missing = $base; unset($missing[$field]);
    try { ctConfiguration($missing); $assert(false); } catch (InvalidArgumentException $error) { $assert(true); }
}
$assert(ctOriginTuple('https://EXAMPLE.org:443') === ctOriginTuple('https://example.org'));
$assert(ctOriginTuple('http://localhost:8080') !== ctOriginTuple('http://localhost:8081'));
$assert(ctOriginTuple('http://localhost.evil.test') !== ctOriginTuple('http://localhost'));
$assert(ctOriginTuple('https://example.org/path') === null);
$assert(ctOriginTuple('https://example.org@evil.test') === null);
define('APP_URL', 'http://127.0.0.1:8080');
foreach (['127.0.0.1:8080' => true, '127.0.0.1:8081' => false, 'localhost:8080' => false, '127.0.0.1.evil.test:8080' => false, '127.0.0.1:8080/path' => false] as $host => $expected) {
    $_SERVER['HTTP_HOST'] = $host; $assert(ctRequestHostAllowed() === $expected);
}
echo json_encode(['status' => 'ok', 'assertions' => $checks, 'database_access' => false], JSON_PRETTY_PRINT) . PHP_EOL;
