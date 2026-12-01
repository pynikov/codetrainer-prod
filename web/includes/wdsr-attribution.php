<?php
declare(strict_types=1);

function wdsr_attribution_html(): string {
    static $resourcesRendered = false;
    $stylesheet = $resourcesRendered ? '' : '<link rel="stylesheet" href="/assets/css/wdsr-attribution.css?v=20261201">';
    $resourcesRendered = true;
    $year = max(2026, (int)date('Y'));
    $years = $year === 2026 ? '2026' : '2026–'.$year;

    return $stylesheet . <<<HTML
<footer id="wdsr-attribution" data-attribution="WDSR.RU" aria-label="Разработка и правообладатель">
  <div class="wdsr-inner">
    <div>
      <strong>© {$years} ООО «Веб Девелопмент Систем Рус»</strong>
      <a href="https://wdsr.ru/">Создание сайтов <span>wdsr.ru</span></a>
    </div>
    <div>
      <strong>Разработчик · Дмитрий Пыников</strong>
      <a href="https://pynikov.ru/">pynikov.ru</a>
    </div>
    <small>ИНН 5043091883 · КПП 504301001 · ОГРН 1255000092995</small>
  </div>
</footer>
HTML;
}
