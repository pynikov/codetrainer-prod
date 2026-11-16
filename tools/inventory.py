#!/usr/bin/env python3
"""Generate complete release catalogues and LF-stable checksums."""
from table_layout import responsive_tables
from pathlib import Path
import argparse, collections, hashlib, html, json, re, subprocess, sys

ROOT = Path(__file__).resolve().parents[1]
OUTPUTS = ['docs/FILE_CATALOG.md','docs/FILE_CATALOG.json','docs/STRUCTURE.md','docs/REPO_INVENTORY.json','docs/SHA256SUMS.txt','docs/assets/readme-structure.svg']
BINARY = {'.png','.jpg','.jpeg','.gif','.ico','.woff','.woff2','.ttf','.otf','.pdf','.zip','.gz'}
def files():
    out = subprocess.check_output(['git','ls-files','--cached','--others','--exclude-standard','-z'],cwd=ROOT)
    return sorted(set(p.decode('utf-8') for p in out.split(b'\0') if p and (ROOT/p.decode('utf-8')).is_file()))
def purpose(p):
    if p=='tools/table_layout.py':return 'Ширина столбцов и перенос идентификаторов в справочных таблицах.'
    if '/menu/' in str(p).replace('\\','/') and str(p).endswith('.svg'):
        import xml.etree.ElementTree as ET
        _menu_title = ET.fromstring((ROOT/str(p)).read_bytes()).find('{http://www.w3.org/2000/svg}title')
        return ('Мобильная графическая кнопка: ' if str(p).endswith('-mobile.svg') else 'Графическая кнопка: ') + (_menu_title.text or '')
    if p.startswith('docs/assets/menu/'):return 'Локальная навигационная SVG-кнопка: иконка раздела, русская подпись и равная ширина.'
    additional={'.editorconfig': 'Единые кодировка, окончания строк и пробелы.', '.github/workflows/publication.yml': 'Проверка всей доступной истории и публикуемых файлов на секреты.', 'tools/check_publication.py': 'Проверка Gitleaks с подтверждением публичных хешей вместо исключения каталогов.', 'tools/security_public_values.json': 'Проверенные открытые отпечатки и идентификаторы; данные авторизации отсутствуют.'}
    if p in additional:return additional[p]
    exact = {
      'README.md':'Обзор приложения, меню разделов и основные экраны', 'LICENSE':'Условия использования и обязательная атрибуция WDSR.RU',
      'NOTICE':'Сведения правообладателя', 'VERSION':'Номер исходной поставки', 'CHANGELOG.md':'Подтверждённая история версий',
      'SECURITY.md':'Настройки доступа и сообщение об уязвимостях','THIRD_PARTY_NOTICES.md':'Условия сторонних компонентов и изображений',
      'web/assets/vendor/LICENSE-popper.txt':'Полное уведомление MIT встроенного Popper 2.11.8',
      '.editorconfig':'Единое форматирование текстовых файлов','.gitattributes':'LF для текста и бинарные типы Git','.gitignore':'Исключения локальной конфигурации и данных выполнения',
      'database/demo.sql':'Полная структура и 4 211 учебных записей шести таблиц','database/schema.sql':'Структура шести таблиц без наполнения','database/catalog.json':'Все 48 столбцов и шесть внешних ключей',
      'deploy/router.php':'Локальный HTTP-роутер с явным списком публичных обработчиков','deploy/private-config.example.php':'Образец закрытой конфигурации без пароля','deploy/nginx.conf.example':'Пример маршрутизации Nginx','deploy/php-fpm.conf.example':'Пример отдельного пула PHP-FPM',
      'web/includes/environment.php':'Чистая проверка конфигурации, Host и Origin','web/includes/security.php':'Инициализация PDO, сессий, CSRF и ограничений демонстрации',
      'web/includes/app.php':'Общий интерфейс кабинетов, фильтры и пагинация','web/includes/config.php':'Совместимый загрузчик настроек','web/includes/auth.php':'Совместимые функции авторизации','web/includes/openai.php':'Неактивный совместимый интерфейс прежнего обработчика',
      'web/includes/questions.php':'Функции учебного каталога вопросов','web/includes/materials.php':'Основные учебные материалы','web/includes/materials-extra.php':'Дополнительные учебные материалы','web/includes/exercise-curriculum.json':'Учебный банк: 12 направлений и 300 заданий',
      'web/includes/demo_access.php':'Обозначение доступа к демонстрационным кабинетам','web/includes/public-error.php':'Оформленные публичные ошибки','web/includes/wdsr-attribution.php':'Атрибуция разработчика на полных страницах',
      'web/includes/original_header.php':'Общая шапка публичных страниц','web/includes/original_footer.php':'Общий подвал публичных страниц','web/includes/common_header.php':'Совместимая шапка внутренних страниц','web/includes/common_footer.php':'Совместимый подвал внутренних страниц',
      'web/templates/header.php':'Шаблон совместимого заголовка','web/templates/footer.php':'Шаблон совместимого подвала','web/router.php':'Сохранённый внутренний вспомогательный роутер; для запуска используется deploy/router.php',
      'web/.htaccess':'Сохранённые ограничения Apache; основной пример развёртывания — Nginx','web/robots.txt':'Правила поискового обхода','web/sitemap.xml':'Публичные адреса для поискового обхода',
      'tools/check.php':'Проверка установки и полной восстановленной базы без записи в неё','tools/check-configuration.php':'Изолированные проверки допустимой конфигурации','tools/smoke.py':'Проверка публичных страниц, ролей и HTTP-ограничений','tools/check-docs.py':'Проверка ссылок, каталогов, схем и контрольных сумм','tools/inventory.py':'Полный каталог файлов, каталогов и контрольные суммы',
      '.github/workflows/checks.yml':'Проверки PHP, JavaScript, документации и полного импорта MySQL',
    }
    if p in exact:return exact[p]
    if p.startswith('docs/assets/wdsr/'):
      return 'Лицензия CC0 значков' if p.endswith('.txt') else ('Источники значков социальных сетей' if p.endswith('.json') else 'Значок социальной сети '+Path(p).stem)
    if p.endswith('/.htaccess'):return 'Запрет прямого доступа к внутреннему каталогу Apache'
    if p.startswith('screenshots/'):
      role={'public':'публичной части','student':'кабинета ученика','admin':'администратора'}.get(Path(p).parts[2],'приложения')
      return 'Снимок '+role+': '+Path(p).stem
    if p.startswith('deploy/errors/'):return 'Статическая страница ошибки HTTP '+Path(p).stem+' с атрибуцией'
    if p.startswith('docs/assets/readme-'):return {'readme-platform-architecture':'Схема устройства приложения','readme-server-architecture':'Схема серверного размещения','readme-technologies':'Оригинальные логотипы технологий','readme-er':'Схема физических связей базы','readme-structure':'Схема полного состава исходной поставки'}[Path(p).stem]
    if p.startswith('docs/assets/technology-logos/'):
      return 'Лицензия Devicon' if Path(p).name=='LICENSE' else ('Источники и контрольные суммы логотипов' if p.endswith('.json') else 'Оригинальный логотип '+Path(p).stem)
    if p.startswith('docs/licenses/'):return 'Лицензия или сведения об источнике: '+Path(p).name
    if p.startswith('docs/'):
      return {'INDEX':'Указатель документации','INSTALL':'Установка и восстановление','DEMO':'Роли и доступные действия','WORKFLOWS':'Сценарии занятий','UI_MAP':'Карта интерфейса','DATABASE':'Описание всех таблиц и столбцов','ROUTES':'Полный каталог HTTP-адресов и форм','MATERIALS':'Каталог всех учебных тем','SCREENSHOTS':'Полный каталог снимков','TECHNOLOGIES':'Версии и применение технологий','STRUCTURE':'Все каталоги и полный древовидный состав','FILE_CATALOG':'Назначение каждого файла','REPO_INVENTORY':'Состав поставки и количества','SHA256SUMS':'Контрольные суммы файлов поставки','ATTRIBUTION':'Сведения разработчика','ROUTE_CATALOG':'Машиночитаемый каталог адресов и форм','SCREENSHOT_CATALOG':'Машиночитаемый каталог снимков','ASSET_SOURCES':'Исходные фотографии и метаданные шрифтов'}.get(Path(p).stem,'Документ '+Path(p).name)
    if p.startswith('web/assets/'):
      if '/fontawesome/' in p:return 'Font Awesome Free: '+Path(p).name
      if Path(p).suffix in {'.woff2','.woff','.ttf'}:return 'Локальный веб-шрифт интерфейса'
      if p.endswith('.jpg'):return 'Фотографическая иллюстрация учебной страницы; источник в ASSET_SOURCES.json'
      if p.endswith('.svg'):return 'Локальный логотип '+Path(p).stem
      return {'practice.js':'Проверка ответов и личный прогресс браузера','practice-bank.js':'Программный учебный банк заданий','cabinet-ui.js':'Навигация и элементы кабинетов','demo-rail.js':'Открытие демонстрационных кабинетов','bootstrap.bundle.min.js':'Bootstrap и встроенные зависимости','bootstrap.min.css':'Оформление Bootstrap','original-home.css':'Оформление исходной главной','original-fonts.css':'Подключение шрифтов исходного оформления','portfolio.css':'Общие компоненты внутренних страниц','ui-components.css':'Согласованные элементы управления','practice.css':'Оформление практики','demo-access.css':'Оформление пояснения доступа','demo-rail.css':'Оформление переходов в кабинеты','wdsr-attribution.css':'Читаемая атрибуция разработчика','fonts.css':'Подключение локальных шрифтов'}.get(Path(p).name,'Локальный ресурс '+Path(p).name)
    pages={'index':'Главная страница','about':'Описание приложения','categories':'Каталог направлений','questions':'Вопросы, поиск и фильтры','question':'Карточка вопроса и разбор','materials':'Материалы и отдельные темы','practice':'Интерактивная браузерная практика','login':'Выбор демонстрационной роли','logout':'Выход только через защищённый POST','register':'Пояснение демонстрационного доступа','profile':'Профиль ученика','knowledge_base':'Подготовленная история ответов','settings':'Настройки','users':'Пользователи'}
    if p.startswith('web/admin/'):return 'Административный раздел: '+pages.get(Path(p).stem,Path(p).stem)
    if p.startswith('web/') and p.endswith('.php'):return pages.get(Path(p).stem,Path(p).stem)
    raise ValueError('Unclassified file: '+p)
def directory_purpose(d):
    if d=='docs/assets/menu':return 'Локальные кнопки единого меню разделов README.'
    exact={'.':'Корень поставки','.github':'Настройки GitHub','.github/workflows':'Автоматические проверки','web':'Публичный корень приложения','web/admin':'Пять разделов администратора','web/includes':'Внутренние обработчики, материалы и конфигурация','web/templates':'Совместимые шаблоны','web/assets':'Локальные ресурсы интерфейса','web/assets/css':'Стили приложения','web/assets/js':'Интерактивные компоненты','web/assets/fonts':'Шрифты исходного оформления','web/assets/img':'Логотип приложения','web/assets/original':'Исходные логотипы и иллюстрации','web/assets/vendor':'Локальные сторонние компоненты','web/assets/vendor/fonts':'Локальные шрифты и подключение','web/assets/vendor/fontawesome':'Иконки и лицензия Font Awesome','web/assets/vendor/fontawesome/css':'Стили иконок','web/assets/vendor/fontawesome/webfonts':'Шрифты иконок','database':'Полный учебный дамп, структура и каталог','deploy':'Образцы развёртывания','deploy/errors':'Оформленные серверные ошибки','tools':'Проверка установки и состава поставки','docs':'Документация и полные каталоги','docs/assets':'Пять схем приложения','docs/assets/technology-logos':'Оригинальные логотипы Devicon','docs/licenses':'Тексты лицензий','screenshots':'Снимки приложения','screenshots/1.0.0':'Каталог версии 1.0.0','screenshots/1.0.0/public':'Публичные экраны','screenshots/1.0.0/student':'Кабинет ученика','screenshots/1.0.0/admin':'Административные экраны'}
    if d=='docs/assets/wdsr':return 'Значки социальных ссылок и их лицензия'
    if d not in exact:raise ValueError('Unclassified directory: '+d)
    return exact[d]
def dump(obj):return json.dumps(obj,ensure_ascii=False,indent=2)+'\n'
def count_label(number,one,few,many):
    form=many if 11<=number%100<=14 else (one if number%10==1 else few if 2<=number%10<=4 else many)
    return str(number)+' '+form
def generated(paths):
    dirs={'.'}
    for p in paths:
      dirs.update(x.as_posix() for x in Path(p).parents if x.as_posix()!='.')
    drows=[{'path':d,'files':sum(d=='.' or p.startswith(d+'/') for p in paths),'direct_files':sum(Path(p).parent.as_posix()==d for p in paths),'direct_directories':sum(Path(x).parent.as_posix()==d for x in dirs if x!='.'),'description':directory_purpose(d)} for d in sorted(dirs)]
    rows=[{'path':p,'description':purpose(p)} for p in paths]
    result={}
    result['docs/FILE_CATALOG.json']=dump({'version':'1.0.0','files':rows})
    def table(rows,headers,widths=None):
        import html
        if len(headers)==2:
            widths=[330,670]
        elif len(headers)==3:
            widths=[250,250,500]
        else:
            widths=widths or [None]*len(headers)
        if headers in (['Файл','Назначение'],['Каталог','Назначение']):
            headers=['Путь','Назначение']
        cells=[]
        for label,width in zip(headers,widths):
            size=f' width="{width}"' if width else ''
            cells.append(f'<th{size} align="left">{html.escape(label)}</th>')
        lines=['<table width="100%"><thead><tr>'+''.join(cells)+'</tr></thead><tbody>']
        for row in rows:
            cells=[]
            for value in row:
                alignment='right' if value.strip().isdecimal() else 'left'
                cells.append(f'<td align="{alignment}" valign="top">{value}</td>')
            lines.append('<tr>'+''.join(cells)+'</tr>')
        lines.append('</tbody></table>')
        return '\n'.join(lines)+'\n'

    cat='# Полный каталог файлов CodeTrainer 1.0.0\n\n'+f'В поставке **{len(paths)} файлов**. Локальные настройки, сессии и пользовательские вложения в каталог не входят.\n\n'
    for section in sorted(set(p.split('/')[0] if '/' in p else 'Корень' for p in paths)):
      selection=[r for r in rows if (r['path'].split('/')[0] if '/' in r['path'] else 'Корень')==section]
      cat+=f'<details>\n<summary><strong>{html.escape(section)} — {len(selection)}</strong></summary>\n\n'+table([['<a href="../'+html.escape(r['path'])+'"><code>'+html.escape(r['path'])+'</code></a>',html.escape(r['description'])] for r in selection],['Файл','Назначение'])+'\n</details>\n\n'
    result['docs/FILE_CATALOG.md']=cat+'[Структура](STRUCTURE.md) · [Индекс](INDEX.md)\n'
    tree=['codetrainer-prod/']
    def branch(prefix,level):
      children=sorted({p[len(prefix):].split('/')[0] for p in paths if p.startswith(prefix)})
      for child in children:
        full=prefix+child;isdir=any(p.startswith(full+'/') for p in paths)
        tree.append('  '*level+child+('/' if isdir else ''))
        if isdir:branch(full+'/',level+1)
    branch('',1)
    dt=table([['<code>'+html.escape(d['path'])+'</code>',str(d['direct_files']),str(d['direct_directories']),str(d['files']),html.escape(d['description'])] for d in drows],['Каталог','Файлов напрямую','Подкаталогов напрямую','Файлов рекурсивно','Назначение'])
    result['docs/STRUCTURE.md']='# Полная структура CodeTrainer 1.0.0\n\n'+f'**{len(paths)} файлов · {len(dirs)-1} каталогов** (без корня и служебного `.git`).\n\n'+dt+'\n<details>\n<summary><strong>Полное дерево всех файлов</strong></summary>\n\n```text\n'+'\n'.join(tree)+'\n```\n\n</details>\n\n[Назначение каждого файла](FILE_CATALOG.md) · [Контрольные суммы](SHA256SUMS.txt) · [Индекс](INDEX.md)\n'
    result['docs/REPO_INVENTORY.json']=dump({'version':'1.0.0','date':'2026-11-08','file_count':len(paths),'directory_count':len(dirs)-1,'web_files':sum(p.startswith('web/') for p in paths),'screenshots':sum(p.startswith('screenshots/') for p in paths),'directories':drows})
    shots=json.loads((ROOT/'docs/SCREENSHOT_CATALOG.json').read_text(encoding='utf-8'))['screenshots']
    role_names={'public':'Гость','student':'Ученик','admin':'Администратор'}
    shot_rows=[]
    for s in shots:
        png=(ROOT/s['file']).read_bytes()
        if not png.startswith(b'\x89PNG\r\n\x1a\n'):raise ValueError('Expected PNG: '+s['file'])
        image_width=int.from_bytes(png[16:20],'big');image_height=int.from_bytes(png[20:24],'big')
        observed=html.escape(s['state'])
        if s.get('captureSource'):observed+='<br><small>Источник: '+html.escape(s['captureSource'])+'</small>'
        if s.get('captureMethod'):observed+='<br><small>Получение: '+html.escape(s['captureMethod'])+'</small>'
        shot_rows.append([html.escape(s['name']),html.escape(role_names[s['role']])+f'<br>{image_width} × {image_height} px',observed,'<code>'+html.escape(s['route'])+'</code>','<a href="../'+html.escape(s['file'])+'">Открыть снимок</a>'])
    shot_label=count_label(len(shots),'снимок','снимка','снимков')
    index=(ROOT/'docs/INDEX.md').read_text(encoding='utf-8').replace('<wbr>', '').replace('&shy;', '')
    result['docs/INDEX.md']=re.sub(r'(<td\b[^>]*>Скриншоты</td><td\b[^>]*>)(?:Все|Всего) \d+ изображени[а-я]+',lambda m:m[1]+'Всего '+count_label(len(shots),'изображение','изображения','изображений'),index)
    result['docs/SCREENSHOTS.md']='# Каталог экранов CodeTrainer\n\n'+f'**{shot_label} версии 1.0.0.** Учебные данные вымышлены. Основной набор снят с публичной демонстрации; изолированные проверки отмечены отдельно. Дата и способ получения новых кадров указаны в машинном каталоге. Ссылки открывают оригиналы; в таблице приведены фактические размеры PNG.\n\n'+table(shot_rows,['Экран','Роль / размер снимка','Наблюдаемое состояние','Адрес','Изображение'],[200,140,300,220,140])+'\n[Карта интерфейса](UI_MAP.md) · [Машинный каталог](SCREENSHOT_CATALOG.json)\n'
    compact=table([['<code>'+html.escape(d['path'])+'</code>',str(d['direct_files']),str(d['direct_directories'])] for d in drows],['Каталог','Файлов напрямую','Подкаталогов напрямую'],[650,175,175])
    content=f'**{len(paths)} файлов · {len(dirs)-1} каталогов · '+str(sum(p.startswith('web/') for p in paths))+' файла приложения · '+shot_label+'.**\n\nСостав исходной поставки 1.0.0, ветка `main`. Корень показан отдельно; локальные настройки и данные выполнения находятся вне Git.\n\n<p align="center"><a href="docs/assets/readme-structure.svg"><img src="docs/assets/readme-structure.svg" width="1000" alt="Полный состав поставки CodeTrainer"></a></p>\n\n<details>\n<summary><strong>📂 Все каталоги и корень · '+str(len(dirs))+' строка</strong></summary>\n\n'+compact+'\n</details>\n\n[Полное дерево](docs/STRUCTURE.md) · [Все файлы и назначение](docs/FILE_CATALOG.md) · [Машиночитаемый состав](docs/REPO_INVENTORY.json) · [SHA-256](docs/SHA256SUMS.txt)\n'
    readme=(ROOT/'README.md').read_text(encoding='utf-8')
    readme=re.sub(r'Полный каталог: \d+ сним(?:ок|ка|ков)',lambda m:'Полный каталог: '+shot_label,readme)
    result['README.md']=re.sub(r'(?s)(<!-- repository-inventory:start -->).*?(<!-- repository-inventory:end -->)',lambda m:m[1]+'\n\n'+content+'\n'+m[2],readme)
    body=''
    groups=[('web','Приложение','PHP · стили · скрипты · шрифты'),('database','Учебная база','Дамп · структура · 48 столбцов'),('docs','Документация','Роли · установка · каталоги'),('screenshots','Экраны','Публичная часть · ученик · администратор'),('deploy','Развёртывание','Nginx · PHP-FPM · ошибки'),('tools','Инструменты','Установка · HTTP · состав поставки')]
    for i,(prefix,title,desc) in enumerate(groups):
      x=35+(i%2)*585;y=120+(i//2)*155;count=sum(p.startswith(prefix+'/') for p in paths)
      body+=f'<rect x="{x}" y="{y}" width="550" height="130" rx="12" fill="white" stroke="#0B6C8C" stroke-width="2"/><text x="{x+20}" y="{y+35}" font-size="24" font-weight="700" fill="#073365">{html.escape(title)} · {count}</text><text x="{x+20}" y="{y+73}" font-size="20" fill="#087B83">{prefix}/</text><text x="{x+20}" y="{y+107}" font-size="18" fill="#073365">{html.escape(desc)}</text>'
    result['docs/assets/readme-structure.svg']=f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 660" role="img" aria-labelledby="title desc"><title id="title">Структура CodeTrainer</title><desc id="desc">Все {len(paths)} файлов и {len(dirs)-1} каталогов исходной поставки</desc><rect width="1200" height="660" rx="16" fill="#F4F8FC"/><g font-family="Segoe UI, Arial, sans-serif"><text x="35" y="48" font-size="30" font-weight="700" fill="#073365">Полный состав CodeTrainer</text><text x="35" y="82" font-size="20" fill="#073365">{len(paths)} файлов · {len(dirs)-1} каталогов · версия 1.0.0</text>{body}<text x="35" y="625" font-size="18" fill="#073365">Корневые файлы и .github/ включены в полный каталог docs/FILE_CATALOG.md.</text></g></svg>\n'
    return {path:responsive_tables(value,ROOT/path) if path.endswith('.md') else value for path,value in result.items()}
def main():
    ap=argparse.ArgumentParser();ap.add_argument('--write',action='store_true');ap.add_argument('--check',action='store_true');args=ap.parse_args()
    if args.write:
      for p in OUTPUTS:
        f=ROOT/p;f.parent.mkdir(parents=True,exist_ok=True)
        if not f.exists():f.write_text('',encoding='utf-8')
    paths=files();result=generated(paths)
    if args.write:
      for p,t in result.items():(ROOT/p).write_text(t,encoding='utf-8',newline='\n')
      for p in paths:
        f=ROOT/p
        if f.suffix.lower() not in BINARY:
          raw=f.read_bytes()
          if b'\r' in raw:f.write_bytes(raw.replace(b'\r\n',b'\n').replace(b'\r',b'\n'))
    hashes=''.join(hashlib.sha256((ROOT/p).read_bytes()).hexdigest()+'  '+p+'\n' for p in paths if p!='docs/SHA256SUMS.txt')
    if args.write:(ROOT/'docs/SHA256SUMS.txt').write_text(hashes,encoding='utf-8',newline='\n')
    else:
      for p,t in result.items():
        if (ROOT/p).read_text(encoding='utf-8')!=t:raise SystemExit('Outdated catalogue: '+p)
      if (ROOT/'docs/SHA256SUMS.txt').read_text(encoding='utf-8')!=hashes:raise SystemExit('Outdated checksums')
    print(f'PASS: {len(paths)} files; complete catalogues and SHA-256')
if __name__=='__main__':main()
