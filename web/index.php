<?php
header('X-Robots-Tag: index, follow, max-image-preview:large');
// Подключаем необходимые файлы
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/materials.php';
$homeLanguages=ctMaterials();$homeMaterialCount=array_sum(array_map(fn($l)=>count($l['lessons']),$homeLanguages));
$homeCounts=getDbConnection()->query('SELECT (SELECT COUNT(*) FROM questions) questions,(SELECT COUNT(*) FROM users) users')->fetch();

// Базовые настройки
$siteName = "CodeTrainer";
$pageTitle = "Интерактивная платформа для обучения программированию";
$pageDescription = 'CodeTrainer: 300 заданий по 12 направлениям, учебные материалы и понятные разборы. Изучайте программирование и сохраняйте личный прогресс в браузере.';

// Используем общий хедер
include __DIR__.'/includes/original_header.php';
?>
    

    <!-- Главный контент -->

    <!-- Главный баннер -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Изучайте программирование интерактивно</h1>
                    <p class="hero-subtitle">Материалы по программированию, теория и практика в персональном учебном кабинете</p>
                    <div class="d-flex flex-wrap">
                        <a href="/practice.php" class="btn btn-light btn-lg me-3 mb-3">Начать бесплатно</a>
                        <a href="#languages" class="btn btn-outline-light btn-lg mb-3">Узнать больше</a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <img src="/assets/original/original-photo-18.jpg" alt="Программирование" class="img-fluid rounded-3 shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Особенности платформы -->
    <section class="container mb-5">
        <div class="text-center mb-5">
            <h2 class="mb-3">Почему выбирают CodeTrainer</h2>
            <p class="lead text-muted">Наша платформа создана для эффективного обучения программированию</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card bg-white p-4">
                    <div class="feature-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3>Персональная база знаний</h3>
                    <p>Изучайте примеры сохранённых ответов и возвращайтесь к темам, которые хотите закрепить.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card bg-white p-4">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Детальная статистика</h3>
                    <p>Следите за количеством решённых заданий и продолжайте практику с сохранённого места.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card bg-white p-4">
                    <div class="feature-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h3>Разборы решений</h3>
                    <p>Проверяйте ответ и изучайте объяснение с примерами и ссылками на документацию.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card bg-white p-4">
                    <div class="feature-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h3>Темы по уровням</h3>
                    <p>Выбирайте начальный, средний или углублённый уровень и двигайтесь в своём темпе.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card bg-white p-4">
                    <div class="feature-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h3>Практические задания</h3>
                    <p>Решайте реальные задачи и получайте мгновенную обратную связь для закрепления навыков</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card bg-white p-4">
                    <div class="feature-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Теоретическая база</h3>
                    <p>Читайте конспекты, разбирайте код и закрепляйте каждую тему самостоятельной практикой.</p>
                </div>
            </div>
        </div>
    </section>

    <div id="languages"></div><!-- Языки программирования -->
    <section class="container mb-5">
        <div class="text-center mb-5">
            <h2 class="mb-3">Доступные языки программирования</h2>
            <p class="lead text-muted">Выбирайте из широкого спектра языков для изучения</p>
        </div>
        
        
        <div class="row g-4">
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <div class="language-badge bg-success text-white">Популярный</div>
                    <img src="/assets/original/python-original.svg" alt="Python" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=python">Python</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <img src="/assets/original/javascript-original.svg" alt="JavaScript" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=javascript">JavaScript</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <img src="/assets/original/php-original.svg" alt="PHP" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=php">PHP</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <img src="/assets/original/java-original.svg" alt="Java" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=java">Java</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <img src="/assets/original/csharp-original.svg" alt="C#" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=csharp">C#</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <img src="/assets/original/cplusplus-original.svg" alt="C++" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=cpp">C++</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <img src="/assets/original/html5-original.svg" alt="HTML" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=html">HTML</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <img src="/assets/original/css3-original.svg" alt="CSS" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=css">CSS</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <img src="/assets/original/ruby-original.svg" alt="Ruby" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=ruby">Ruby</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <img src="/assets/original/swift-original.svg" alt="Swift" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=swift">Swift</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <div class="language-badge bg-warning text-dark">Новый</div>
                    <div class="feature-icon">
                        <i class="fas fa-cogs text-warning"></i>
                    </div>
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=rust">Rust</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <img src="/assets/original/mysql-original.svg" alt="SQL" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=sql">SQL</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <img src="/assets/original/bash-original.svg" alt="Bash" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=bash">Bash</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <img src="/assets/original/go-original.svg" alt="Go" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=go">Go</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <img src="/assets/original/kotlin-original.svg" alt="Kotlin" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=kotlin">Kotlin</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <img src="/assets/original/typescript-original.svg" alt="TypeScript" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=typescript">TypeScript</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <div class="language-badge bg-warning text-dark">Новый</div>
                    <img src="/assets/original/dart-original.svg" alt="Dart" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=dart">Dart</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <img src="/assets/original/scala-original.svg" alt="Scala" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=scala">Scala</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
            
            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <div class="feature-icon"><i class="fas fa-cube text-danger"></i></div>
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=delphi">Delphi</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>

            <div class="col-5-custom">
                <div class="language-card bg-white p-4 text-center">
                    <div class="language-badge bg-warning text-dark">Новый</div>
                    <img src="/assets/original/linux-original.svg" alt="Linux" class="language-logo">
                    <h5><a class="text-decoration-none stretched-link" href="/materials.php?language=linux">Linux</a></h5>
                    <p class="small text-muted mb-0">Материалы и темы</p>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="/materials.php" class="btn btn-outline-primary">Посмотреть все языки</a>
        </div>
    </section>

    <!-- Статистика -->
    <section class="stats-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="mb-3">CodeTrainer в цифрах</h2>
                <p class="lead text-muted">Присоединяйтесь к растущему сообществу программистов</p>
            </div>
            
            <div class="row text-center">
                <div class="col-md-3 mb-4 mb-md-0">
                    <div class="stat-number"><?=count($homeLanguages)?></div>
                    <div class="stat-label">Языков программирования</div>
                </div>
                
                <div class="col-md-3 mb-4 mb-md-0">
                    <div class="stat-number"><?=e($homeCounts['questions'])?></div>
                    <div class="stat-label">Вопросов в каталоге</div>
                </div>
                
                <div class="col-md-3 mb-4 mb-md-0">
                    <div class="stat-number"><?=e($homeCounts['users'])?></div>
                    <div class="stat-label">Учебных профилей</div>
                </div>
                
                <div class="col-md-3">
                    <div class="stat-number"><?=e($homeMaterialCount)?></div>
                    <div class="stat-label">Материалов для изучения</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Как это работает -->
    <section class="container mb-5">
        <div class="text-center mb-5">
            <h2 class="mb-3">Как работает CodeTrainer</h2>
            <p class="lead text-muted">Простой путь к освоению программирования</p>
        </div>
        
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="/assets/original/original-photo-19.jpg" alt="Как это работает" class="img-fluid rounded-3 shadow">
            </div>
            
            <div class="col-lg-6">
                <div class="d-flex mb-4">
                    <div class="me-4">
                        <div class="ct-original-style-4 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                            <h4 class="mb-0">1</h4>
                        </div>
                    </div>
                    <div>
                        <h4>Выберите язык программирования</h4>
                        <p>Начните с выбора языка, который хотите изучить, из нашего обширного каталога</p>
                    </div>
                </div>
                
                <div class="d-flex mb-4">
                    <div class="me-4">
                        <div class="ct-original-style-5 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                            <h4 class="mb-0">2</h4>
                        </div>
                    </div>
                    <div>
                        <h4>Изучите теорию</h4>
                        <p>Ознакомьтесь с теоретическими материалами, адаптированными под ваш уровень знаний</p>
                    </div>
                </div>
                
                <div class="d-flex mb-4">
                    <div class="me-4">
                        <div class="ct-original-style-6 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                            <h4 class="mb-0">3</h4>
                        </div>
                    </div>
                    <div>
                        <h4>Решайте практические задания</h4>
                        <p>Закрепите полученные знания, решая реальные задачи с мгновенной обратной связью</p>
                    </div>
                </div>
                
                <div class="d-flex">
                    <div class="me-4">
                        <div class="ct-original-style-7 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                            <h4 class="mb-0">4</h4>
                        </div>
                    </div>
                    <div>
                        <h4>Отслеживайте свой прогресс</h4>
                        <p>Анализируйте свои достижения с помощью детальной статистики и графиков прогресса</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Отзывы пользователей -->
    <section class="container mb-5">
        <div class="text-center mb-5">
            <h2 class="mb-3">Что говорят наши пользователи</h2>
            <p class="lead text-muted">Вымышленные истории участников демонстрации</p>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="testimonial-card bg-white">
                    <div class="d-flex align-items-center mb-3">
                        <img src="/assets/original/original-photo-20.jpg" alt="Пользователь" class="testimonial-avatar">
                        <div>
                            <h5 class="mb-0">Алексей Петров</h5>
                            <p class="text-muted mb-0">Начинающий Python-разработчик</p>
                        </div>
                    </div>
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p>"Нравится разбирать небольшие примеры на Python. После ответа сразу видно объяснение, а к сложному заданию можно вернуться и попробовать ещё раз."</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="testimonial-card bg-white">
                    <div class="d-flex align-items-center mb-3">
                        <img src="/assets/original/original-photo-22.jpg" alt="Пользователь" class="testimonial-avatar">
                        <div>
                            <h5 class="mb-0">Мария Иванова</h5>
                            <p class="text-muted mb-0">Веб-разработчик</p>
                        </div>
                    </div>
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <p>"Отличная платформа для изучения JavaScript и CSS. Интерактивные тренажеры помогли мне быстро освоить верстку и начать создавать собственные проекты. Рекомендую всем начинающим!"</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="testimonial-card bg-white">
                    <div class="d-flex align-items-center mb-3">
                        <img src="/assets/original/original-photo-21.jpg" alt="Пользователь" class="testimonial-avatar">
                        <div>
                            <h5 class="mb-0">Дмитрий Сидоров</h5>
                            <p class="text-muted mb-0">Java-разработчик</p>
                        </div>
                    </div>
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p>"Удобно повторять Java небольшими блоками. В заданиях встречаются тонкие случаи, а разбор помогает понять правило и свериться с документацией."</p>
                </div>
            </div>
        </div>
    </section>

    <div id="plans"></div><!-- Форматы обучения -->
    <section class="container mb-5">
        <div class="text-center mb-5"><h2 class="mb-3">Выберите свой темп</h2><p class="lead text-muted">Начните с короткого задания или выберите последовательное изучение темы</p></div>
        <div class="row">
            <div class="col-lg-4 mb-4"><div class="pricing-card">
                <div class="pricing-header text-center"><h3>Первые шаги</h3><div class="pricing-price">Бесплатно<span class="pricing-period"> · без регистрации</span></div></div>
                <div class="pricing-features">
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Выбор из 12 направлений</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Небольшие фрагменты кода</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Варианты ответов</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Проверка решения</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Понятные объяснения</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Ссылки на документацию</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Возврат к любому заданию</span></div>
                    <div class="mt-4 text-center"><a href="/practice.php" class="btn btn-outline-primary btn-lg w-100">Начать практику</a></div>
                </div>
            </div></div>
            <div class="col-lg-4 mb-4"><div class="pricing-card pricing-popular">
                <div class="pricing-header text-center"><h3>Регулярная практика</h3><div class="pricing-price">25 заданий<span class="pricing-period"> · в каждом направлении</span></div></div>
                <div class="pricing-features">
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>От основ к сложным случаям</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Короткие учебные сессии</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Повторная попытка после ошибки</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Разбор каждого задания</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Прогресс в этом браузере</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Продолжение с сохранённого места</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Материалы по выбранному языку</span></div>
                    <div class="mt-4 text-center"><a href="/materials.php" class="btn btn-primary btn-lg w-100">Изучить материалы</a></div>
                </div>
            </div></div>
            <div class="col-lg-4 mb-4"><div class="pricing-card">
                <div class="pricing-header text-center"><h3>Системное обучение</h3><div class="pricing-price">300 заданий<span class="pricing-period"> · на 12 языках</span></div></div>
                <div class="pricing-features">
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Единый каталог тем</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Теория и практические примеры</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Начальный и углублённый уровни</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Учебная история занятий</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Примеры сохранённых ответов</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Обзор результатов по темам</span></div>
                    <div class="pricing-feature"><i class="fas fa-check" aria-hidden="true"></i><span>Демонстрационные кабинеты</span></div>
                    <div class="mt-4 text-center"><a href="/login.php" class="btn btn-outline-primary btn-lg w-100">Открыть кабинет</a></div>
                </div>
            </div></div>
        </div>
    </section>

    <!-- Призыв к действию -->
    <section class="container mb-5">
        <div class="bg-primary text-white p-5 rounded-3 text-center">
            <h2 class="mb-3">Готовы начать обучение?</h2>
            <p class="lead mb-4">Выберите язык, решайте задания и возвращайтесь к сохранённому прогрессу в удобном темпе.</p>
            <a href="/login.php" class="btn btn-light btn-lg me-3">Открыть кабинет</a>
            <a href="/about.php" class="btn btn-outline-light btn-lg">О проекте</a>
        </div>
    </section>

    <!-- Подвал -->
    <script src="/assets/project-notice.js" defer></script>
<?php include __DIR__.'/includes/original_footer.php'; ?>
