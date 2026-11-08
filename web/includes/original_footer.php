<footer id="contacts" class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <div class="footer-logo">
                        <span>Code</span>Trainer
                    </div>
                    <p>Тренажёры по программированию, учебные материалы и персональная база знаний.</p>
                    <div class="footer-social">
                        <a href="/practice.php" aria-label="Тренажёры"><i class="fas fa-code" aria-hidden="true"></i></a>
                        <a href="/materials.php" aria-label="Учебные материалы"><i class="fas fa-book-open" aria-hidden="true"></i></a>
                        <a href="/categories.php" aria-label="Каталог тем"><i class="fas fa-layer-group" aria-hidden="true"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-5 mb-md-0">
                    <div class="footer-links">
                        <h5>Платформа</h5>
                        <ul>
                            <li><a href="/">Главная</a></li>
                            <li><a href="/#languages">Языки</a></li>
                            <li><a href="/practice.php">Тренажёры</a></li>
                            <li><a href="/#plans">Форматы обучения</a></li>
                            <li><a href="/about.php">О нас</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-5 mb-md-0">
                    <div class="footer-links">
                        <h5>Ресурсы</h5>
                        <ul>
                            <li><a href="/materials.php">Материалы</a></li>
                            <li><a href="/knowledge_base.php">База знаний</a></li>
                            <li><a href="/materials.php">Справочные материалы</a></li>
                            <li><a href="/about.php">Как учиться</a></li>
                            <li><a href="/login.php">Учебные кабинеты</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-4">
                    <div class="footer-links">
                        <h5>Учитесь в своём темпе</h5>
                        <ul>
                            <li><i class="fas fa-layer-group me-2" aria-hidden="true"></i> <a href="/categories.php">Темы по языкам и уровням</a></li>
                            <li><i class="fas fa-book-open me-2" aria-hidden="true"></i> <a href="/materials.php">Конспекты и практические материалы</a></li>
                            <li><i class="fas fa-chart-line me-2" aria-hidden="true"></i> <a href="/profile.php">Личный прогресс</a></li>
                        </ul>
                        <h5 class="mt-4">От теории к практике</h5>
                        <p class="small">Выберите тему, разберите примеры и закрепите знания задачами. Сохранённые ответы и материалы всегда под рукой в личной базе знаний.</p>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom text-center">
                <p class="mb-0">© <?=date('Y')?> CodeTrainer. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->

<script src="/assets/vendor/bootstrap.bundle.min.js" defer></script>
<?php require_once __DIR__.'/wdsr-attribution.php'; echo wdsr_attribution_html(); ?>
</body></html>
