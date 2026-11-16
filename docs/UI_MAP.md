# Карта интерфейса

<table width="100%">
<thead><tr><th width="250" align="left">Экран</th><th width="250" align="left">Содержание</th><th width="500" align="left">Адрес</th></tr></thead>
<tbody>
<tr><td align="left" valign="top">Главная</td><td align="left" valign="top">Направления и учебные форматы</td><td align="left" valign="top"><code>/</code></td></tr>
<tr><td align="left" valign="top">Категории</td><td align="left" valign="top">Уровни и количество вопросов</td><td align="left" valign="top"><code>/categories.php</code></td></tr>
<tr><td align="left" valign="top">Вопросы</td><td align="left" valign="top">Поиск, тип, категория и страницы</td><td align="left" valign="top"><code>/questions.php</code></td></tr>
<tr><td align="left" valign="top">Материалы</td><td align="left" valign="top">Поиск и выбор направления</td><td align="left" valign="top"><code>/materials.php</code></td></tr>
<tr><td align="left" valign="top">Тема</td><td align="left" valign="top">Код, объяснение и задача</td><td align="left" valign="top"><code>/materials.php?language=python&amp;lesson=variables</code></td></tr>
<tr><td align="left" valign="top">Тренажёр</td><td align="left" valign="top">Направление, номер, варианты, разбор и прогресс</td><td align="left" valign="top"><code>/practice.php</code></td></tr>
<tr><td align="left" valign="top">Вход</td><td align="left" valign="top">Две роли и создание сессии</td><td align="left" valign="top"><code>/login.php</code></td></tr>
<tr><td align="left" valign="top">Профиль</td><td align="left" valign="top">Аккаунт и показатели</td><td align="left" valign="top"><code>/profile.php</code></td></tr>
<tr><td align="left" valign="top">История</td><td align="left" valign="top">Свои записи, статусы и страницы</td><td align="left" valign="top"><code>/knowledge_base.php</code></td></tr>
<tr><td align="left" valign="top">Обзор управления</td><td align="left" valign="top">Сводные показатели и разделы</td><td align="left" valign="top"><code>/admin/</code></td></tr>
<tr><td align="left" valign="top">Категории управления</td><td align="left" valign="top">Учебная программа</td><td align="left" valign="top"><code>/admin/categories.php</code></td></tr>
<tr><td align="left" valign="top">Вопросы управления</td><td align="left" valign="top">Каталог и фильтры</td><td align="left" valign="top"><code>/admin/questions.php</code></td></tr>
<tr><td align="left" valign="top">Аккаунты</td><td align="left" valign="top">Имена, роли и результаты</td><td align="left" valign="top"><code>/admin/users.php</code></td></tr>
<tr><td align="left" valign="top">Настройки</td><td align="left" valign="top">Доступ, программа и хранение прогресса</td><td align="left" valign="top"><code>/admin/settings.php</code></td></tr>
<tr><td align="left" valign="top">Служебные ответы</td><td align="left" valign="top">Оформленные ошибки и возврат к разделам</td><td align="left" valign="top"><code>400 / 401 / 403 / 404 / 405 / 413 / 500 / 502 / 503</code></td></tr>
</tbody>
</table>

## Вложенные действия

<table width="100%">
<thead><tr><th width="250" align="left">Форма</th><th width="250" align="left">Действие и поля</th><th width="500" align="left">Результат</th></tr></thead>
<tbody>
<tr><td align="left" valign="top">Поиск вопросов</td><td align="left" valign="top"><code>GET</code> <code>/questions.php</code><br><code>search, type, category_id, demo, page</code></td><td align="left" valign="top">Отфильтрованный каталог с сохранением выбранных параметров.</td></tr>
<tr><td align="left" valign="top">Поиск материалов</td><td align="left" valign="top"><code>GET</code> <code>/materials.php</code><br><code>q, language</code></td><td align="left" valign="top">Темы, соответствующие направлению и тексту запроса.</td></tr>
<tr><td align="left" valign="top">Вход ученика</td><td align="left" valign="top"><code>POST</code> <code>/login.php</code><br><code>role=student, csrf_token</code></td><td align="left" valign="top">Сессия учебного аккаунта ученика.</td></tr>
<tr><td align="left" valign="top">Вход администратора</td><td align="left" valign="top"><code>POST</code> <code>/login.php</code><br><code>role=admin, csrf_token</code></td><td align="left" valign="top">Сессия администратора демонстрации.</td></tr>
<tr><td align="left" valign="top">Выход</td><td align="left" valign="top"><code>POST</code> <code>/logout.php</code><br><code>csrf_token</code></td><td align="left" valign="top">Завершение сессии, переход на главную.</td></tr>
<tr><td align="left" valign="top">Проверка ответа</td><td align="left" valign="top"><code>JavaScript</code> <code>/practice.php</code><br><code>answer</code></td><td align="left" valign="top">Результат и объяснение; личный прогресс в localStorage.</td></tr>
<tr><td align="left" valign="top">Фильтр истории</td><td align="left" valign="top"><code>GET</code> <code>/knowledge_base.php</code><br><code>status</code></td><td align="left" valign="top">Записи текущего учебного аккаунта с выбранным статусом.</td></tr>
</tbody>
</table>

## Состояния сохранения прогресса

<table width="100%"><thead><tr><th width="250" align="left">Сценарий</th><th width="250" align="left">Интерфейс</th><th width="500" align="left">Данные</th></tr></thead><tbody>
<tr><td align="left" valign="top">Чтение и сохранение доступны</td><td align="left" valign="top">Обычная практика; после ответа появляется подтверждение сохранения в браузере.</td><td align="left" valign="top">Результат восстанавливается при следующем открытии.</td></tr>
<tr><td align="left" valign="top">Сохранённые данные нельзя прочитать</td><td align="left" valign="top">Предупреждение при открытии и рядом с формой. Проверка ответа и навигация продолжают работать.</td><td align="left" valign="top">Новые ответы остаются в памяти страницы; непрочитанные записи не перезаписываются.</td></tr>
<tr><td align="left" valign="top">Запись запрещена или закончилось место</td><td align="left" valign="top">Предупреждение о несохранённых результатах без технического имени ошибки.</td><td align="left" valign="top">Прежние сохранённые данные остаются на месте; новые ответы доступны на открытой странице.</td></tr>
<tr><td align="left" valign="top">Доступ к сохранению восстановлен</td><td align="left" valign="top">Следующая проверка ответа сохраняет накопленные результаты и снимает предупреждение только после успешной записи.</td><td align="left" valign="top">После ошибки чтения прежние записи объединяются с новыми ответами; повторная запись не дублирует число попыток.</td></tr>
</tbody></table>

[Все снимки](SCREENSHOTS.md) · [Все обработчики](ROUTES.md)
