<?php
declare(strict_types=1);

function wdsr_attribution_html(): string {
    static $resourcesRendered = false;
    $stylesheet = $resourcesRendered ? '' : '<link rel="stylesheet" href="/assets/css/wdsr-attribution.css?v=20261201b">';
    $resourcesRendered = true;
    $year = max(2026, (int)date('Y'));
    $years = $year === 2026 ? '2026' : '2026–'.$year;

    return $stylesheet . <<<HTML
<div id="wdsr-attribution" data-attribution="WDSR.RU">
  <p><strong>© {$year} CodeTrainer.</strong> Все права защищены.</p>
  <p>© {$years} ООО «Веб Девелопмент Систем Рус» <span class="ct-sep">·</span> <a href="https://wdsr.ru/">Создание сайтов wdsr.ru</a></p>
  <p>Разработчик — Дмитрий Пыников <span class="ct-sep">·</span> <a href="https://pynikov.ru/">pynikov.ru</a></p>
  <small>ИНН 5043091883 · КПП 504301001 · ОГРН 1255000092995</small>
</div>
HTML;
}
