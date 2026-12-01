<?php
// Подключаем необходимые файлы
require_once __DIR__ . '/config.php';

// Убедимся, что базовые настройки определены
if (!isset($siteName)) {
    $siteName = "CodeTrainer";
}
if (!isset($pageTitle)) {
    $pageTitle = "Интерактивная платформа для обучения программированию";
}
if (!isset($pageDescription)) {
    $pageDescription = 'CodeTrainer: учебные материалы, вопросы и интерактивная практика программирования с объяснениями и личным прогрессом в браузере.';
}

$presentationHome=in_array(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/',['/','/index.php'],true)&&(http_response_code()?:200)===200;
$presentationName='CodeTrainer';
$presentationTitle='CodeTrainer — тренажёры программирования · демоверсия';
$presentationDescription='Демонстрация CodeTrainer: тренажёры по 12 направлениям, учебные материалы и разборы. Ранний прототип 2024–2025 годов; кабинеты доступны для просмотра.';
$presentationKeywords='CodeTrainer, программирование, тренажёры, учебные материалы, демоверсия, портфолио';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=e($presentationHome?$presentationTitle:($pageTitle.' - '.$siteName))?></title>
    <meta name="description" content="<?=e($presentationHome?$presentationDescription:$pageDescription)?>">
    <?php if($presentationHome): ?><meta name="keywords" content="<?=e($presentationKeywords)?>"><?php endif; ?>
    <!-- Bootstrap CSS -->
    <link href="/assets/vendor/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="/assets/vendor/fontawesome/css/all.min.css">
    <!-- Google Fonts -->
    
<link rel="stylesheet" href="/assets/vendor/fonts/fonts.css"><link rel="stylesheet" href="/assets/css/original-fonts.css"><link rel="stylesheet" href="/assets/css/original-home.css?v=20261108-1"><link rel="stylesheet" href="/assets/css/demo-access.css"><link rel="icon" href="/assets/img/logo.svg"><link rel="canonical" href="<?=e($pageCanonical??(APP_URL.'/'))?>"><link rel="stylesheet" href="/assets/css/demo-rail.css"><script src="/assets/js/demo-rail.js" defer></script><?php foreach(($pageStyles??[]) as $style): ?><link rel="stylesheet" href="<?=e($style)?>"><?php endforeach; ?><?php if($presentationHome): ?>
<meta name="robots" content="index, follow, max-image-preview:large">
<meta property="og:type" content="website"><meta property="og:locale" content="ru_RU">
<meta property="og:site_name" content="<?=e($presentationName)?>">
<meta property="og:title" content="<?=e($presentationTitle)?>">
<meta property="og:description" content="<?=e($presentationDescription)?>">
<meta property="og:url" content="<?=e(APP_URL.'/')?>">
<link rel="stylesheet" href="/assets/css/demo-presentation.css?v=20261108-1">
<script src="/assets/js/demo-presentation.js?v=20261201-notice" defer></script>
<?php endif; ?>
</head>
<body>
<?php if($presentationHome): ?>
<dialog id="demo-presentation" aria-modal="false" aria-labelledby="presentation-title" aria-describedby="presentation-description">
 <button type="button" class="presentation-close" data-presentation-close aria-label="Закрыть окно"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
 <p class="presentation-eyebrow">Ранний прототип · 2024–2025</p>
 <h2 id="presentation-title">CodeTrainer</h2>
 <p class="presentation-description" id="presentation-description">Сайт сохранён для презентации интерфейсов и возможностей проекта в портфолио.</p>
 <div class="presentation-mode"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg><div><strong>Только просмотр</strong><p>Сохранение, удаление и отправка данных отключены. Задания решаются локально в браузере.</p></div></div>
 <div class="presentation-actions"><button type="button" class="presentation-action" data-presentation-close>Смотреть сайт</button><a class="presentation-action presentation-secondary" href="/login.php">Кабинеты</a></div>
</dialog>
<?php endif; ?>
<?php require_once __DIR__.'/demo_access.php'; ctDemoAccess(); ?>
    <nav class="navbar navbar-expand-xl navbar-light bg-white">
        <div class="container">
            <a class="navbar-brand" href="/">
                <span class="ct-original-style-1">Code</span>Trainer
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Открыть меню">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Главная</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/#languages">Языки</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/practice.php">Тренажеры</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/#plans">Форматы обучения</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/about.php">О нас</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/#contacts">Контакты</a>
                    </li>
                </ul>
                <div class="ms-auto d-flex">
                    <?php if (isLoggedIn()): ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-primary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <?=e($_SESSION['username'])?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="/profile.php">Профиль</a></li>
                                <li><a class="dropdown-item" href="/knowledge_base.php">Моя база знаний</a></li>
                                <?php if (isAdmin()): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="/admin/">Панель администратора</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><form method="post" action="/logout.php"><input type="hidden" name="csrf_token" value="<?=e(generateCsrfToken())?>"><button class="dropdown-item" type="submit">Выйти</button></form></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="/login.php" class="btn btn-outline-primary me-2">Войти</a>
                        <a href="/practice.php" class="btn btn-primary">Начать практику</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
