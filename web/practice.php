<?php
declare(strict_types=1);
require_once __DIR__.'/includes/config.php';
require_once __DIR__.'/includes/public-error.php';
$curriculum=json_decode(file_get_contents(__DIR__.'/includes/exercise-curriculum.json'),true,512,JSON_THROW_ON_ERROR);
$languages=$curriculum['languages'];
$language=$_GET['language']??'python';
$question=$_GET['question']??null;
if(!is_string($language)||!isset($languages[$language]))ctPublicError(404,'Тренажёр не найден','Выберите доступное направление обучения.');
$initial=0;
if($question!==null&&(!is_string($question)||!preg_match('/^[1-9][0-9]{0,3}$/D',$question)))ctPublicError(400,'Некорректное задание','Откройте задание из каталога тренажёра.');
if($question!==null){
 foreach($curriculum['exercises'] as $exercise)if($exercise['id']===(int)$question&&$exercise['language']===$language)$initial=$exercise['id'];
 if(!$initial)ctPublicError(404,'Задание не найдено','Такого задания нет в выбранном направлении.');
}
$counts=array_count_values(array_column($curriculum['exercises'],'language'));
$pageTitle='Тренажёр '.$languages[$language]['name'];$siteName='CodeTrainer';
$pageDescription='Практика '.$languages[$language]['name'].': 25 заданий с примерами кода, проверкой ответа и объяснениями. Личный прогресс в вашем браузере.';
$pageStyles=['/assets/css/practice.css?v=20261108-1'];
$pageCanonical=APP_URL.'/practice.php?language='.$language;
header('X-Robots-Tag: index, follow');
include __DIR__.'/includes/original_header.php';
?>
<main class="practice-page" id="practice-main" data-language="<?=e($language)?>" data-initial="<?=$initial?>">
 <div class="container">
  <div class="practice-heading"><div><p class="practice-eyebrow">Практика программирования</p><h1>Тренажёры по языкам</h1><p>Читайте код, выбирайте решение и разбирайте результат. От коротких примеров — к уверенной работе с языком.</p></div><div class="practice-summary"><strong>300</strong><span>заданий · 12 направлений</span></div></div>
  <div class="practice-layout">
   <aside class="practice-sidebar" aria-label="Языки и прогресс">
    <h2>Выберите направление</h2>
    <nav class="practice-languages" aria-label="Направления обучения">
     <?php foreach($languages as $key=>$details):?><a href="/practice.php?language=<?=e($key)?>" class="practice-language <?=$key===$language?'is-active':''?>" <?=$key===$language?'aria-current="page"':''?>><span class="practice-language-mark language-<?=e($key)?>"><?=e($details['mark'])?></span><span><strong><?=e($details['name'])?></strong><small><?=$counts[$key]??0?> заданий</small></span><span class="practice-language-progress" data-language-progress="<?=e($key)?>">0/<?=$counts[$key]??0?></span></a><?php endforeach;?>
    </nav>
    <p class="practice-save-note" id="practice-save-note">Ваш прогресс сохраняется в этом браузере. Можно вернуться к любому заданию.</p>
   </aside>
   <section class="practice-workspace" aria-labelledby="practice-language-title">
    <div class="practice-course-head"><div><span class="practice-eyebrow"><?=e($languages[$language]['version'])?></span><h2 id="practice-language-title"><?=e($languages[$language]['name'])?></h2></div><span id="practice-count" class="practice-count">25 заданий</span></div>
    <div class="practice-progress-track" role="progressbar" aria-label="Решено в направлении" aria-valuemin="0" aria-valuemax="25" aria-valuenow="0"><span id="practice-progress-fill"></span></div>
    <nav class="practice-question-nav" id="practice-question-nav" aria-label="Задания направления"></nav>
    <article class="practice-question" id="practice-question">
     <div class="practice-question-meta"><span id="practice-position"></span><span id="practice-level" class="practice-level"></span></div>
     <h3 id="practice-title"></h3>
     <pre class="practice-code" id="practice-code-wrap"><code id="practice-code"></code></pre>
     <form id="practice-form"><fieldset><legend id="practice-prompt"></legend><div class="practice-choices" id="practice-choices"></div></fieldset><div class="practice-submit-row"><button type="submit" class="btn btn-primary" id="practice-check">Проверить ответ</button><button type="button" class="practice-text-button" id="practice-reveal">Посмотреть разбор</button></div></form>
     <p class="practice-storage-warning" id="practice-storage-warning" role="status" aria-live="polite" aria-atomic="true" hidden></p>
     <section class="practice-feedback" id="practice-feedback" role="status" aria-live="polite" hidden><h4 id="practice-feedback-title"></h4><p id="practice-correct"></p><p id="practice-explanation"></p><a id="practice-source" target="_blank" rel="noopener noreferrer">Открыть документацию языка <span aria-hidden="true">↗</span></a></section>
     <div class="practice-bottom"><button type="button" class="btn btn-outline-primary" id="practice-prev">← Предыдущее</button><span id="practice-completed"></span><button type="button" class="btn btn-primary" id="practice-next">Следующее →</button></div>
    </article>
    <noscript><p class="alert alert-info">Для проверки ответов включите JavaScript. Конспекты и примеры доступны в разделе <a href="/materials.php">«Материалы»</a>.</p></noscript>
   </section>
  </div>
 </div>
</main>
<script src="/assets/js/practice-bank.js" defer></script>
<script src="/assets/js/practice.js" defer></script>
<?php include __DIR__.'/includes/original_footer.php'; ?>
