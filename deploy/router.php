<?php
declare(strict_types=1);

/** Router for PHP's local development server; production uses nginx.conf.example. */
$web = dirname(__DIR__) . '/web';
$path = rawurldecode((string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/'));

function ctRouterError(int $status): never
{
    $file = __DIR__ . '/errors/' . $status . '.html';
    $html = file_get_contents($file);
    $styles = [];
    preg_match_all('~<style[^>]*>(.*?)</style>~s', $html, $styles);
    $hashes = array_map(static fn(string $style): string => "'sha256-" . base64_encode(hash('sha256', $style, true)) . "'", $styles[1]);
    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Robots-Tag: noindex, nofollow');
    header("Content-Security-Policy: default-src 'none'; style-src " . implode(' ', $hashes) . "; base-uri 'none'; frame-ancestors 'none'");
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') echo $html;
    exit;
}

if (str_contains($path, '..') || str_contains($path, '\\') || str_contains($path, "\0") || preg_match('~(?:^|/)\.~', $path)) ctRouterError(404);

if (str_starts_with($path, '/assets/') && preg_match('~\.(?:css|js|svg|png|jpg|jpeg|woff2?|ttf|ico)$~D', $path) && is_file($web . $path)) {
    if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) ctRouterError(405);
    return false;
}
if (in_array($path, ['/robots.txt', '/sitemap.xml'], true) && is_file($web . $path)) return false;

$entries = [
    '/' => 'index.php', '/index.php' => 'index.php', '/about.php' => 'about.php',
    '/categories.php' => 'categories.php', '/questions.php' => 'questions.php',
    '/question.php' => 'question.php', '/materials.php' => 'materials.php',
    '/practice.php' => 'practice.php', '/login.php' => 'login.php',
    '/logout' => 'logout.php', '/logout.php' => 'logout.php',
    '/register.php' => 'register.php', '/profile.php' => 'profile.php',
    '/knowledge_base.php' => 'knowledge_base.php', '/admin/' => 'admin/index.php',
    '/admin/index.php' => 'admin/index.php', '/admin/categories.php' => 'admin/categories.php',
    '/admin/questions.php' => 'admin/questions.php', '/admin/users.php' => 'admin/users.php',
    '/admin/settings.php' => 'admin/settings.php',
];
if (!isset($entries[$path])) ctRouterError(404);
$_SERVER['SCRIPT_FILENAME'] = $web . '/' . $entries[$path];
require $_SERVER['SCRIPT_FILENAME'];
