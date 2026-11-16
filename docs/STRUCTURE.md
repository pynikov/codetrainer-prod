# Полная структура CodeTrainer 1.0.0

**295 файлов · 32 каталогов** (без корня и служебного `.git`).

<table width="100%"><thead><tr><th align="left">Каталог</th><th align="left">Файлов напрямую</th><th align="left">Подкаталогов напрямую</th><th align="left">Файлов рекурсивно</th><th align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>.</code></td><td align="right" valign="top">10</td><td align="right" valign="top">7</td><td align="right" valign="top">295</td><td align="left" valign="top">Корень поставки</td></tr>
<tr><td align="left" valign="top"><code>.github</code></td><td align="right" valign="top">0</td><td align="right" valign="top">1</td><td align="right" valign="top">2</td><td align="left" valign="top">Настройки GitHub</td></tr>
<tr><td align="left" valign="top"><code>.github/workflows</code></td><td align="right" valign="top">2</td><td align="right" valign="top">0</td><td align="right" valign="top">2</td><td align="left" valign="top">Автоматические проверки</td></tr>
<tr><td align="left" valign="top"><code>database</code></td><td align="right" valign="top">3</td><td align="right" valign="top">0</td><td align="right" valign="top">3</td><td align="left" valign="top">Полный учебный дамп, структура и каталог</td></tr>
<tr><td align="left" valign="top"><code>deploy</code></td><td align="right" valign="top">4</td><td align="right" valign="top">1</td><td align="right" valign="top">12</td><td align="left" valign="top">Образцы развёртывания</td></tr>
<tr><td align="left" valign="top"><code>deploy/errors</code></td><td align="right" valign="top">8</td><td align="right" valign="top">0</td><td align="right" valign="top">8</td><td align="left" valign="top">Оформленные серверные ошибки</td></tr>
<tr><td align="left" valign="top"><code>docs</code></td><td align="right" valign="top">21</td><td align="right" valign="top">2</td><td align="right" valign="top">81</td><td align="left" valign="top">Документация и полные каталоги</td></tr>
<tr><td align="left" valign="top"><code>docs/assets</code></td><td align="right" valign="top">7</td><td align="right" valign="top">3</td><td align="right" valign="top">56</td><td align="left" valign="top">Пять схем приложения</td></tr>
<tr><td align="left" valign="top"><code>docs/assets/menu</code></td><td align="right" valign="top">28</td><td align="right" valign="top">0</td><td align="right" valign="top">28</td><td align="left" valign="top">Локальные кнопки единого меню разделов README.</td></tr>
<tr><td align="left" valign="top"><code>docs/assets/technology-logos</code></td><td align="right" valign="top">12</td><td align="right" valign="top">0</td><td align="right" valign="top">12</td><td align="left" valign="top">Оригинальные логотипы Devicon</td></tr>
<tr><td align="left" valign="top"><code>docs/assets/wdsr</code></td><td align="right" valign="top">9</td><td align="right" valign="top">0</td><td align="right" valign="top">9</td><td align="left" valign="top">Значки социальных ссылок и их лицензия</td></tr>
<tr><td align="left" valign="top"><code>docs/licenses</code></td><td align="right" valign="top">4</td><td align="right" valign="top">0</td><td align="right" valign="top">4</td><td align="left" valign="top">Тексты лицензий</td></tr>
<tr><td align="left" valign="top"><code>screenshots</code></td><td align="right" valign="top">0</td><td align="right" valign="top">1</td><td align="right" valign="top">73</td><td align="left" valign="top">Снимки приложения</td></tr>
<tr><td align="left" valign="top"><code>screenshots/1.0.0</code></td><td align="right" valign="top">0</td><td align="right" valign="top">3</td><td align="right" valign="top">73</td><td align="left" valign="top">Каталог версии 1.0.0</td></tr>
<tr><td align="left" valign="top"><code>screenshots/1.0.0/admin</code></td><td align="right" valign="top">7</td><td align="right" valign="top">0</td><td align="right" valign="top">7</td><td align="left" valign="top">Административные экраны</td></tr>
<tr><td align="left" valign="top"><code>screenshots/1.0.0/public</code></td><td align="right" valign="top">60</td><td align="right" valign="top">0</td><td align="right" valign="top">60</td><td align="left" valign="top">Публичные экраны</td></tr>
<tr><td align="left" valign="top"><code>screenshots/1.0.0/student</code></td><td align="right" valign="top">6</td><td align="right" valign="top">0</td><td align="right" valign="top">6</td><td align="left" valign="top">Кабинет ученика</td></tr>
<tr><td align="left" valign="top"><code>tools</code></td><td align="right" valign="top">8</td><td align="right" valign="top">0</td><td align="right" valign="top">8</td><td align="left" valign="top">Проверка установки и состава поставки</td></tr>
<tr><td align="left" valign="top"><code>web</code></td><td align="right" valign="top">16</td><td align="right" valign="top">4</td><td align="right" valign="top">106</td><td align="left" valign="top">Публичный корень приложения</td></tr>
<tr><td align="left" valign="top"><code>web/admin</code></td><td align="right" valign="top">5</td><td align="right" valign="top">0</td><td align="right" valign="top">5</td><td align="left" valign="top">Пять разделов администратора</td></tr>
<tr><td align="left" valign="top"><code>web/assets</code></td><td align="right" valign="top">0</td><td align="right" valign="top">6</td><td align="right" valign="top">64</td><td align="left" valign="top">Локальные ресурсы интерфейса</td></tr>
<tr><td align="left" valign="top"><code>web/assets/css</code></td><td align="right" valign="top">9</td><td align="right" valign="top">0</td><td align="right" valign="top">9</td><td align="left" valign="top">Стили приложения</td></tr>
<tr><td align="left" valign="top"><code>web/assets/fonts</code></td><td align="right" valign="top">7</td><td align="right" valign="top">0</td><td align="right" valign="top">7</td><td align="left" valign="top">Шрифты исходного оформления</td></tr>
<tr><td align="left" valign="top"><code>web/assets/img</code></td><td align="right" valign="top">1</td><td align="right" valign="top">0</td><td align="right" valign="top">1</td><td align="left" valign="top">Логотип приложения</td></tr>
<tr><td align="left" valign="top"><code>web/assets/js</code></td><td align="right" valign="top">5</td><td align="right" valign="top">0</td><td align="right" valign="top">5</td><td align="left" valign="top">Интерактивные компоненты</td></tr>
<tr><td align="left" valign="top"><code>web/assets/original</code></td><td align="right" valign="top">23</td><td align="right" valign="top">0</td><td align="right" valign="top">23</td><td align="left" valign="top">Исходные логотипы и иллюстрации</td></tr>
<tr><td align="left" valign="top"><code>web/assets/vendor</code></td><td align="right" valign="top">3</td><td align="right" valign="top">2</td><td align="right" valign="top">19</td><td align="left" valign="top">Локальные сторонние компоненты</td></tr>
<tr><td align="left" valign="top"><code>web/assets/vendor/fontawesome</code></td><td align="right" valign="top">1</td><td align="right" valign="top">2</td><td align="right" valign="top">6</td><td align="left" valign="top">Иконки и лицензия Font Awesome</td></tr>
<tr><td align="left" valign="top"><code>web/assets/vendor/fontawesome/css</code></td><td align="right" valign="top">1</td><td align="right" valign="top">0</td><td align="right" valign="top">1</td><td align="left" valign="top">Стили иконок</td></tr>
<tr><td align="left" valign="top"><code>web/assets/vendor/fontawesome/webfonts</code></td><td align="right" valign="top">4</td><td align="right" valign="top">0</td><td align="right" valign="top">4</td><td align="left" valign="top">Шрифты иконок</td></tr>
<tr><td align="left" valign="top"><code>web/assets/vendor/fonts</code></td><td align="right" valign="top">10</td><td align="right" valign="top">0</td><td align="right" valign="top">10</td><td align="left" valign="top">Локальные шрифты и подключение</td></tr>
<tr><td align="left" valign="top"><code>web/includes</code></td><td align="right" valign="top">18</td><td align="right" valign="top">0</td><td align="right" valign="top">18</td><td align="left" valign="top">Внутренние обработчики, материалы и конфигурация</td></tr>
<tr><td align="left" valign="top"><code>web/templates</code></td><td align="right" valign="top">3</td><td align="right" valign="top">0</td><td align="right" valign="top">3</td><td align="left" valign="top">Совместимые шаблоны</td></tr>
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
      technologies-mobile.svg
      technologies.svg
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
    table_layout.py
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
