# HTTP-обработчики и формы

<table width="100%">
<thead><tr><th align="left" width="200">Метод / адрес</th><th align="left" width="250">Назначение</th><th align="left" width="330">Доступ</th><th align="left" width="220">Исходник</th></tr></thead>
<tbody>
<tr><td><code>GET, HEAD</code><br><code>/</code></td><td>Знакомство с направлениями, материалами и форматами занятий.</td><td>Гость</td><td><a href="../web/index.php">web/index.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/index.php</code></td><td>Тот же публичный обзор приложения.</td><td>Гость</td><td><a href="../web/index.php">web/index.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/about.php</code></td><td>Назначение учебной платформы и способы изучения материалов.</td><td>Гость</td><td><a href="../web/about.php">web/about.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/categories.php</code></td><td>Категории с числом вопросов и уровнями подготовки.</td><td>Гость</td><td><a href="../web/categories.php">web/categories.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/questions.php</code></td><td>Поиск и фильтры по каталогу; 24 вопроса на странице.<br>Параметры: <code>category_id, type, search, demo, page</code></td><td>Гость</td><td><a href="../web/questions.php">web/questions.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/question.php</code></td><td>Открытие выбранного вопроса в соответствующем тренажёре.<br>Параметры: <code>id</code></td><td>Гость</td><td><a href="../web/question.php">web/question.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/materials.php</code></td><td>Каталог и отдельная тема: объяснение, пример кода и самостоятельное задание.<br>Параметры: <code>language, lesson, q</code></td><td>Гость</td><td><a href="../web/materials.php">web/materials.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/practice.php</code></td><td>Выбор направления, проверка ответа, разбор и прогресс в браузере.<br>Параметры: <code>language, question</code></td><td>Гость</td><td><a href="../web/practice.php">web/practice.php</a></td></tr>
<tr><td><code>GET, HEAD, POST</code><br><code>/login.php</code></td><td>Выбор учебной роли и создание браузерной сессии.<br>Параметры: <code>role, csrf_token</code></td><td>Гость</td><td><a href="../web/login.php">web/login.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/register.php</code></td><td>Объяснение входа через готовый учебный кабинет.</td><td>Гость</td><td><a href="../web/register.php">web/register.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/profile.php</code></td><td>Учебный аккаунт, показатели истории, переходы к занятиям.</td><td>Ученик</td><td><a href="../web/profile.php">web/profile.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/knowledge_base.php</code></td><td>Своя история, статусы, сохранённые ответы и разборы; 12 записей на странице.<br>Параметры: <code>status, id, page</code></td><td>Ученик</td><td><a href="../web/knowledge_base.php">web/knowledge_base.php</a></td></tr>
<tr><td><code>POST</code><br><code>/logout.php</code></td><td>Завершение текущей сессии после проверки формы.<br>Параметры: <code>csrf_token</code></td><td>Ученик</td><td><a href="../web/logout.php">web/logout.php</a></td></tr>
<tr><td><code>POST</code><br><code>/logout</code></td><td>Точный адрес с теми же правилами выхода.<br>Параметры: <code>csrf_token</code></td><td>Ученик</td><td><a href="../web/logout.php">web/logout.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/admin/</code></td><td>Обзор категорий, вопросов, аккаунтов и учебных результатов.</td><td>Администратор</td><td><a href="../web/admin/index.php">web/admin/index.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/admin/index.php</code></td><td>Тот же обзор учебных данных.</td><td>Администратор</td><td><a href="../web/admin/index.php">web/admin/index.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/admin/categories.php</code></td><td>Каталог направлений и уровней учебной программы.</td><td>Администратор</td><td><a href="../web/admin/categories.php">web/admin/categories.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/admin/questions.php</code></td><td>Поиск и постраничный просмотр учебных вопросов.<br>Параметры: <code>category_id, type, search, demo, page</code></td><td>Администратор</td><td><a href="../web/admin/questions.php">web/admin/questions.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/admin/users.php</code></td><td>Профили, роли и количество записей истории без показа паролей.</td><td>Администратор</td><td><a href="../web/admin/users.php">web/admin/users.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/admin/settings.php</code></td><td>Сведения о доступе, учебных направлениях и хранении личного прогресса.</td><td>Администратор</td><td><a href="../web/admin/settings.php">web/admin/settings.php</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/robots.txt</code></td><td>Указания поисковым системам.</td><td>Гость</td><td><a href="../web/robots.txt">web/robots.txt</a></td></tr>
<tr><td><code>GET, HEAD</code><br><code>/sitemap.xml</code></td><td>Адреса публичных страниц приложения.</td><td>Гость</td><td><a href="../web/sitemap.xml">web/sitemap.xml</a></td></tr>
</tbody>
</table>

## Формы

<table width="100%">
<thead><tr><th align="left" width="250">Форма</th><th align="left" width="450">Действие и поля</th><th align="left" width="300">Результат</th></tr></thead>
<tbody>
<tr><td>Поиск вопросов</td><td><code>GET</code> <code>/questions.php</code><br><code>search, type, category_id, demo, page</code></td><td>Отфильтрованный каталог с сохранением выбранных параметров.</td></tr>
<tr><td>Поиск материалов</td><td><code>GET</code> <code>/materials.php</code><br><code>q, language</code></td><td>Темы, соответствующие направлению и тексту запроса.</td></tr>
<tr><td>Вход ученика</td><td><code>POST</code> <code>/login.php</code><br><code>role=student, csrf_token</code></td><td>Сессия учебного аккаунта ученика.</td></tr>
<tr><td>Вход администратора</td><td><code>POST</code> <code>/login.php</code><br><code>role=admin, csrf_token</code></td><td>Сессия администратора демонстрации.</td></tr>
<tr><td>Выход</td><td><code>POST</code> <code>/logout.php</code><br><code>csrf_token</code></td><td>Завершение сессии, переход на главную.</td></tr>
<tr><td>Проверка ответа</td><td><code>JavaScript</code> <code>/practice.php</code><br><code>answer</code></td><td>Результат и объяснение; личный прогресс в localStorage.</td></tr>
<tr><td>Фильтр истории</td><td><code>GET</code> <code>/knowledge_base.php</code><br><code>status</code></td><td>Записи текущего учебного аккаунта с выбранным статусом.</td></tr>
</tbody>
</table>

Выход выполняется POST с CSRF; `/logout` совместим с `/logout.php`. Проверка ответа — браузерное действие без внешнего REST API. Изменение общих данных сервером не разрешается.
