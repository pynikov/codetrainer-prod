# Полная структура CodeTrainer 1.0.0

**292 файлов · 32 каталогов** (без корня и служебного `.git`).

<table width="100%">
<thead><tr><th align="left" width="200">Каталог</th><th align="left" width="200">Файлов напрямую</th><th align="left" width="200">Подкаталогов напрямую</th><th align="left" width="200">Файлов рекурсивно</th><th align="left" width="200">Назначение</th></tr></thead>
<tbody>
<tr><td><code>.</code></td><td>10</td><td>7</td><td>292</td><td>Корень поставки</td></tr>
<tr><td><code>.github</code></td><td>0</td><td>1</td><td>2</td><td>Настройки GitHub</td></tr>
<tr><td><code>.github/workflows</code></td><td>2</td><td>0</td><td>2</td><td>Автоматические проверки</td></tr>
<tr><td><code>database</code></td><td>3</td><td>0</td><td>3</td><td>Полный учебный дамп, структура и каталог</td></tr>
<tr><td><code>deploy</code></td><td>4</td><td>1</td><td>12</td><td>Образцы развёртывания</td></tr>
<tr><td><code>deploy/errors</code></td><td>8</td><td>0</td><td>8</td><td>Оформленные серверные ошибки</td></tr>
<tr><td><code>docs</code></td><td>21</td><td>2</td><td>79</td><td>Документация и полные каталоги</td></tr>
<tr><td><code>docs/assets</code></td><td>5</td><td>3</td><td>54</td><td>Пять схем приложения</td></tr>
<tr><td><code>docs/assets/menu</code></td><td>28</td><td>0</td><td>28</td><td>Локальные кнопки единого меню разделов README.</td></tr>
<tr><td><code>docs/assets/technology-logos</code></td><td>12</td><td>0</td><td>12</td><td>Оригинальные логотипы Devicon</td></tr>
<tr><td><code>docs/assets/wdsr</code></td><td>9</td><td>0</td><td>9</td><td>Значки социальных ссылок и их лицензия</td></tr>
<tr><td><code>docs/licenses</code></td><td>4</td><td>0</td><td>4</td><td>Тексты лицензий</td></tr>
<tr><td><code>screenshots</code></td><td>0</td><td>1</td><td>73</td><td>Снимки приложения</td></tr>
<tr><td><code>screenshots/1.0.0</code></td><td>0</td><td>3</td><td>73</td><td>Каталог версии 1.0.0</td></tr>
<tr><td><code>screenshots/1.0.0/admin</code></td><td>7</td><td>0</td><td>7</td><td>Административные экраны</td></tr>
<tr><td><code>screenshots/1.0.0/public</code></td><td>60</td><td>0</td><td>60</td><td>Публичные экраны</td></tr>
<tr><td><code>screenshots/1.0.0/student</code></td><td>6</td><td>0</td><td>6</td><td>Кабинет ученика</td></tr>
<tr><td><code>tools</code></td><td>7</td><td>0</td><td>7</td><td>Проверка установки и состава поставки</td></tr>
<tr><td><code>web</code></td><td>16</td><td>4</td><td>106</td><td>Публичный корень приложения</td></tr>
<tr><td><code>web/admin</code></td><td>5</td><td>0</td><td>5</td><td>Пять разделов администратора</td></tr>
<tr><td><code>web/assets</code></td><td>0</td><td>6</td><td>64</td><td>Локальные ресурсы интерфейса</td></tr>
<tr><td><code>web/assets/css</code></td><td>9</td><td>0</td><td>9</td><td>Стили приложения</td></tr>
<tr><td><code>web/assets/fonts</code></td><td>7</td><td>0</td><td>7</td><td>Шрифты исходного оформления</td></tr>
<tr><td><code>web/assets/img</code></td><td>1</td><td>0</td><td>1</td><td>Логотип приложения</td></tr>
<tr><td><code>web/assets/js</code></td><td>5</td><td>0</td><td>5</td><td>Интерактивные компоненты</td></tr>
<tr><td><code>web/assets/original</code></td><td>23</td><td>0</td><td>23</td><td>Исходные логотипы и иллюстрации</td></tr>
<tr><td><code>web/assets/vendor</code></td><td>3</td><td>2</td><td>19</td><td>Локальные сторонние компоненты</td></tr>
<tr><td><code>web/assets/vendor/fontawesome</code></td><td>1</td><td>2</td><td>6</td><td>Иконки и лицензия Font Awesome</td></tr>
<tr><td><code>web/assets/vendor/fontawesome/css</code></td><td>1</td><td>0</td><td>1</td><td>Стили иконок</td></tr>
<tr><td><code>web/assets/vendor/fontawesome/webfonts</code></td><td>4</td><td>0</td><td>4</td><td>Шрифты иконок</td></tr>
<tr><td><code>web/assets/vendor/fonts</code></td><td>10</td><td>0</td><td>10</td><td>Локальные шрифты и подключение</td></tr>
<tr><td><code>web/includes</code></td><td>18</td><td>0</td><td>18</td><td>Внутренние обработчики, материалы и конфигурация</td></tr>
<tr><td><code>web/templates</code></td><td>3</td><td>0</td><td>3</td><td>Совместимые шаблоны</td></tr>
</tbody></table>

<details>
<summary><strong>Полное дерево всех файлов</strong></summary>

```text
codetrainer-prod/
  .editorconfig
  .gitattributes
  .github/
    workflows/
      checks.yml
      publication.yml
  .gitignore
  CHANGELOG.md
  LICENSE
  NOTICE
  README.md
  SECURITY.md
  THIRD_PARTY_NOTICES.md
  VERSION
  database/
    catalog.json
    demo.sql
    schema.sql
  deploy/
    errors/
      400.html
      403.html
      404.html
      405.html
      413.html
      500.html
      502.html
      503.html
    nginx.conf.example
    php-fpm.conf.example
    private-config.example.php
    router.php
  docs/
    ASSET_SOURCES.json
    ATTRIBUTION.md
    DATABASE.md
    DEMO.md
    FILE_CATALOG.json
    FILE_CATALOG.md
    INDEX.md
    INSTALL.md
    MATERIALS.md
    REPO_INVENTORY.json
    ROUTES.md
    ROUTE_CATALOG.json
    SCREENSHOTS.md
    SCREENSHOT_CATALOG.json
    SHA256SUMS.txt
    STRUCTURE.md
    TECHNOLOGIES.md
    UI_MAP.json
    UI_MAP.md
    USER_GUIDE.md
    WORKFLOWS.md
    assets/
      menu/
        01-mobile.svg
        01.svg
        02-mobile.svg
        02.svg
        03-mobile.svg
        03.svg
        04-mobile.svg
        04.svg
        05-mobile.svg
        05.svg
        06-mobile.svg
        06.svg
        07-mobile.svg
        07.svg
        08-mobile.svg
        08.svg
        09-mobile.svg
        09.svg
        10-mobile.svg
        10.svg
        11-mobile.svg
        11.svg
        12-mobile.svg
        12.svg
        demo-mobile.svg
        demo.svg
        install-mobile.svg
        install.svg
      readme-er.svg
      readme-platform-architecture.svg
      readme-server-architecture.svg
      readme-structure.svg
      readme-technologies.svg
      technology-logos/
        LICENSE
        SOURCE.json
        css3.svg
        git.svg
        github.svg
        html5.svg
        javascript.svg
        linux.svg
        mysql.svg
        nginx.svg
        php.svg
        python.svg
      wdsr/
        LICENSE-CC0.txt
        SOURCES.json
        dzen.svg
        max.svg
        rutube.svg
        telegram.svg
        vk.svg
        x.svg
        youtube.svg
    licenses/
      SOURCES.json
      bootstrap-MIT.txt
      montserrat-OFL.txt
      roboto-OFL.txt
  screenshots/
    1.0.0/
      admin/
        01-overview-1440.png
        01-overview-390.png
        02-categories-1440.png
        03-questions-1440.png
        04-users-1440.png
        05-settings-1440.png
        05-settings-390.png
      public/
        01-home-1440.png
        01-home-390.png
        02-login-1440.png
        02-login-390.png
        03-about-1440.png
        04-categories-1440.png
        05-questions-1440.png
        06-questions-search-1440.png
        07-materials-1440.png
        08-practice-feedback-1440.png
        lesson-01-1440.png
        lesson-02-1440.png
        lesson-03-1440.png
        lesson-04-1440.png
        lesson-05-1440.png
        lesson-06-1440.png
        lesson-07-1440.png
        lesson-08-1440.png
        lesson-09-1440.png
        lesson-10-1440.png
        lesson-11-1440.png
        lesson-12-1440.png
        lesson-13-1440.png
        lesson-14-1440.png
        lesson-15-1440.png
        lesson-16-1440.png
        lesson-17-1440.png
        lesson-18-1440.png
        lesson-19-1440.png
        lesson-20-1440.png
        lesson-21-1440.png
        lesson-22-1440.png
        lesson-23-1440.png
        lesson-24-1440.png
        lesson-25-1440.png
        lesson-26-1440.png
        lesson-27-1440.png
        lesson-28-1440.png
        lesson-29-1440.png
        lesson-30-1440.png
        lesson-31-1440.png
        lesson-32-1440.png
        lesson-33-1440.png
        lesson-34-1440.png
        lesson-35-1440.png
        practice-cpp-1440.png
        practice-csharp-1440.png
        practice-css-1440.png
        practice-go-1440.png
        practice-html-1440.png
        practice-java-1440.png
        practice-javascript-1440.png
        practice-php-1440.png
        practice-python-1440.png
        practice-python-390.png
        practice-rust-1440.png
        practice-sql-1440.png
        practice-storage-warning-1440.png
        practice-storage-warning-390.png
        practice-typescript-1440.png
      student/
        01-profile-1440.png
        01-profile-390.png
        02-knowledge-1440.png
        02-knowledge-390.png
        03-knowledge-filter-1440.png
        04-knowledge-page2-1440.png
  tools/
    check-configuration.php
    check-docs.py
    check.php
    check_publication.py
    inventory.py
    security_public_values.json
    smoke.py
  web/
    .htaccess
    about.php
    admin/
      categories.php
      index.php
      questions.php
      settings.php
      users.php
    assets/
      css/
        demo-access.css
        demo-presentation.css
        demo-rail.css
        original-fonts.css
        original-home.css
        portfolio.css
        practice.css
        ui-components.css
        wdsr-attribution.css
      fonts/
        247f052d2f5b84a5bbe7831c.woff2
        35757eaa996b3359022f47f1.woff2
        4d984240cefb093a74300bca.woff2
        637639da93fdd9178e52662c.woff2
        84f3d3275dfb159dd311c618.woff2
        c535bb158e8cfc3c27654f73.woff2
        dece7c71bbe61710787f0839.woff2
      img/
        logo.svg
      js/
        cabinet-ui.js
        demo-presentation.js
        demo-rail.js
        practice-bank.js
        practice.js
      original/
        bash-original.svg
        cplusplus-original.svg
        csharp-original.svg
        css3-original.svg
        dart-original.svg
        go-original.svg
        html5-original.svg
        java-original.svg
        javascript-original.svg
        kotlin-original.svg
        linux-original.svg
        mysql-original.svg
        original-photo-18.jpg
        original-photo-19.jpg
        original-photo-20.jpg
        original-photo-21.jpg
        original-photo-22.jpg
        php-original.svg
        python-original.svg
        ruby-original.svg
        scala-original.svg
        swift-original.svg
        typescript-original.svg
      vendor/
        LICENSE-popper.txt
        bootstrap.bundle.min.js
        bootstrap.min.css
        fontawesome/
          LICENSE.txt
          css/
            all.min.css
          webfonts/
            fa-brands-400.woff2
            fa-regular-400.woff2
            fa-solid-900.woff2
            fa-v4compatibility.woff2
        fonts/
          font-0.woff2
          font-1.woff2
          font-2.woff2
          font-3.woff2
          font-4.woff2
          font-5.woff2
          font-6.woff2
          font-7.woff2
          font-8.woff2
          fonts.css
    categories.php
    includes/
      .htaccess
      app.php
      auth.php
      common_footer.php
      common_header.php
      config.php
      demo_access.php
      environment.php
      exercise-curriculum.json
      materials-extra.php
      materials.php
      openai.php
      original_footer.php
      original_header.php
      public-error.php
      questions.php
      security.php
      wdsr-attribution.php
    index.php
    knowledge_base.php
    login.php
    logout.php
    materials.php
    practice.php
    profile.php
    question.php
    questions.php
    register.php
    robots.txt
    router.php
    sitemap.xml
    templates/
      .htaccess
      footer.php
      header.php
```

</details>

[Назначение каждого файла](FILE_CATALOG.md) · [Контрольные суммы](SHA256SUMS.txt) · [Индекс](INDEX.md)
