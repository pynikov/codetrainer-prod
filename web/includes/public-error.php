<?php
declare(strict_types=1);
function ctPublicError(int $status,string $title,string $message):never{
 http_response_code($status);header('X-Robots-Tag: noindex, nofollow');
 $pageTitle=$title;$pageCanonical=APP_URL.'/materials.php';$pageStyles=['/assets/css/ui-components.css?v=20261108-1'];
 include __DIR__.'/original_header.php';
 echo '<main id="main" class="container py-5 ct-public-error"><section class="card p-4 p-md-5"><p class="text-primary fw-semibold mb-2">'.e($status).'</p><h1>'.e($title).'</h1><p class="lead">'.e($message).'</p><div class="d-flex flex-wrap gap-3 mt-3"><a class="btn btn-primary" href="/practice.php">К тренажёрам</a><a class="btn btn-outline-primary" href="/materials.php">Учебные материалы</a></div></section></main>';
 include __DIR__.'/original_footer.php';exit;
}
