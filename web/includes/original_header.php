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
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=e($pageTitle)?> - <?=e($siteName)?></title>
    <meta name="description" content="<?=e($pageDescription)?>">
    <!-- Bootstrap CSS -->
    <link href="/assets/vendor/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="/assets/vendor/fontawesome/css/all.min.css">
    <!-- Google Fonts -->
    
<link rel="stylesheet" href="/assets/vendor/fonts/fonts.css"><link rel="stylesheet" href="/assets/css/original-fonts.css"><link rel="stylesheet" href="/assets/css/original-home.css?v=20261108-1"><link rel="stylesheet" href="/assets/css/demo-access.css"><link rel="icon" href="/assets/img/logo.svg"><link rel="canonical" href="<?=e($pageCanonical??(APP_URL.'/'))?>"><link rel="stylesheet" href="/assets/css/demo-rail.css"><script src="/assets/js/demo-rail.js" defer></script><?php foreach(($pageStyles??[]) as $style): ?><link rel="stylesheet" href="<?=e($style)?>"><?php endforeach; ?></head>
<body><?php require_once __DIR__.'/demo_access.php'; ctDemoAccess(); ?>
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
