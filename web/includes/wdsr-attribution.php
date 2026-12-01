<?php
declare(strict_types=1);

function wdsr_attribution_html(): string {
    static $resourcesRendered = false;
    $stylesheet = $resourcesRendered ? '' : '<link rel="stylesheet" href="/assets/css/wdsr-attribution.css?v=20261201d">';
    $resourcesRendered = true;
    $year = max(2026, (int)date('Y'));
    return $stylesheet . <<<HTML
<div id="wdsr-attribution" data-attribution="WDSR.RU">
  <strong>© {$year} CodeTrainer</strong>
  <span class="ct-company">ООО «Веб Девелопмент Систем Рус» · <a href="https://wdsr.ru/">wdsr.ru</a>
    <small>(ИНН 5043091883 · КПП 504301001 · ОГРН 1255000092995)</small></span>
  <span>Разработчик — <a href="https://pynikov.ru/">pynikov.ru</a></span>
</div>
HTML;
}
