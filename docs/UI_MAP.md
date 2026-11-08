# Карта интерфейса

<table width="100%">
<thead><tr><th align="left" width="250">Экран</th><th align="left" width="450">Содержание</th><th align="left" width="300">Адрес</th></tr></thead>
<tbody>
<tr><td>Главная</td><td>Направления и учебные форматы</td><td><code>/</code></td></tr>
<tr><td>Категории</td><td>Уровни и количество вопросов</td><td><code>/categories.php</code></td></tr>
<tr><td>Вопросы</td><td>Поиск, тип, категория и страницы</td><td><code>/questions.php</code></td></tr>
<tr><td>Материалы</td><td>Поиск и выбор направления</td><td><code>/materials.php</code></td></tr>
<tr><td>Тема</td><td>Код, объяснение и задача</td><td><code>/materials.php?language=python&amp;lesson=variables</code></td></tr>
<tr><td>Тренажёр</td><td>Направление, номер, варианты, разбор и прогресс</td><td><code>/practice.php</code></td></tr>
<tr><td>Вход</td><td>Две роли и создание сессии</td><td><code>/login.php</code></td></tr>
<tr><td>Профиль</td><td>Аккаунт и показатели</td><td><code>/profile.php</code></td></tr>
<tr><td>История</td><td>Свои записи, статусы и страницы</td><td><code>/knowledge_base.php</code></td></tr>
<tr><td>Обзор управления</td><td>Сводные показатели и разделы</td><td><code>/admin/</code></td></tr>
<tr><td>Категории управления</td><td>Учебная программа</td><td><code>/admin/categories.php</code></td></tr>
<tr><td>Вопросы управления</td><td>Каталог и фильтры</td><td><code>/admin/questions.php</code></td></tr>
<tr><td>Аккаунты</td><td>Имена, роли и результаты</td><td><code>/admin/users.php</code></td></tr>
<tr><td>Настройки</td><td>Доступ, программа и хранение прогресса</td><td><code>/admin/settings.php</code></td></tr>
<tr><td>Служебные ответы</td><td>Оформленные ошибки и возврат к разделам</td><td><code>400 / 401 / 403 / 404 / 405 / 413 / 500 / 502 / 503</code></td></tr>
</tbody>
</table>

## Вложенные действия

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

## Состояния сохранения прогресса

<table width="100%"><thead><tr><th align="left" width="250">Сценарий</th><th align="left" width="450">Интерфейс</th><th align="left" width="300">Данные</th></tr></thead><tbody>
<tr><td>Чтение и сохранение доступны</td><td>Обычная практика; после ответа появляется подтверждение сохранения в браузере.</td><td>Результат восстанавливается при следующем открытии.</td></tr>
<tr><td>Сохранённые данные нельзя прочитать</td><td>Предупреждение при открытии и рядом с формой. Проверка ответа и навигация продолжают работать.</td><td>Новые ответы остаются в памяти страницы; непрочитанные записи не перезаписываются.</td></tr>
<tr><td>Запись запрещена или закончилось место</td><td>Предупреждение о несохранённых результатах без технического имени ошибки.</td><td>Прежние сохранённые данные остаются на месте; новые ответы доступны на открытой странице.</td></tr>
<tr><td>Доступ к сохранению восстановлен</td><td>Следующая проверка ответа сохраняет накопленные результаты и снимает предупреждение только после успешной записи.</td><td>После ошибки чтения прежние записи объединяются с новыми ответами; повторная запись не дублирует число попыток.</td></tr>
</tbody></table>

[Все снимки](SCREENSHOTS.md) · [Все обработчики](ROUTES.md)
