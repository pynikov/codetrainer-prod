# База данных CodeTrainer

**6 таблиц · 48 столбцов · 6 внешних ключей · 4 211 учебных записей.**

<table width="100%">
<thead><tr><th align="left" width="200">Таблица</th><th align="left" width="250">Столбцов</th><th align="left" width="330">Учебных строк</th><th align="left" width="220">Назначение</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>categories</code></td><td align="right" valign="top">7</td><td align="right" valign="top">36</td><td align="left" valign="top">Языки, темы и уровни учебного каталога</td></tr>
<tr><td align="left" valign="top"><code>questions</code></td><td align="right" valign="top">11</td><td align="right" valign="top">300</td><td align="left" valign="top">Вопросы, объяснения, примеры и ссылки на материалы</td></tr>
<tr><td align="left" valign="top"><code>settings</code></td><td align="right" valign="top">5</td><td align="right" valign="top">1</td><td align="left" valign="top">Параметры учебного приложения</td></tr>
<tr><td align="left" valign="top"><code>user_knowledge</code></td><td align="right" valign="top">11</td><td align="right" valign="top">2866</td><td align="left" valign="top">История ответов и разборов учебных аккаунтов</td></tr>
<tr><td align="left" valign="top"><code>user_progress</code></td><td align="right" valign="top">6</td><td align="right" valign="top">978</td><td align="left" valign="top">Подготовленные показатели занятий по категориям</td></tr>
<tr><td align="left" valign="top"><code>users</code></td><td align="right" valign="top">8</td><td align="right" valign="top">30</td><td align="left" valign="top">Учебные аккаунты, роли и профили</td></tr>
</tbody>
</table>

## categories

Языки, темы и уровни учебного каталога.

<table width="100%">
<thead><tr><th align="left" width="200">Столбец</th><th align="left" width="250">Тип</th><th align="left" width="330">NULL</th><th align="left" width="220">Содержание</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Идентификатор<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>name</code></td><td align="left" valign="top"><code>varchar(100)</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Название<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>description</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Описание<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>parent_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Родительская категория<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>level</code></td><td align="left" valign="top"><code>enum(&#x27;junior&#x27;,&#x27;middle&#x27;,&#x27;senior&#x27;,&#x27;additional&#x27;,&#x27;sql&#x27;,&#x27;ux_dx&#x27;)</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Уровень подготовки<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>display_order</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Порядок показа<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>language</code></td><td align="left" valign="top"><code>varchar(32)</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Код направления<br>По умолчанию: <code>python</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th width="330" align="left">Ключ</th><th width="670" align="left">Связь</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="categories_ibfk_1">categ…_1</a></td><td align="left" valign="top" width="67%"><a href="../database/schema.sql" title="categories.parent_id">categories · parent id</a> → <a href="../database/schema.sql" title="categories.id">categories · id</a></td></tr>
</tbody>
</table>

## questions

Вопросы, объяснения, примеры и ссылки на материалы.

<table width="100%">
<thead><tr><th align="left" width="200">Столбец</th><th align="left" width="250">Тип</th><th align="left" width="330">NULL</th><th align="left" width="220">Содержание</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Идентификатор<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>category_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Категория<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>title</code></td><td align="left" valign="top"><code>varchar(255)</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Тема вопроса<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>type</code></td><td align="left" valign="top"><code>enum(&#x27;theoretical&#x27;,&#x27;practical&#x27;)</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Тип вопроса<br>По умолчанию: <code>theoretical</code></td></tr>
<tr><td align="left" valign="top"><code>difficulty</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Сложность<br>По умолчанию: <code>1</code></td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top"><code>timestamp</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Дата создания<br>По умолчанию: <code>CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top"><code>timestamp</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Дата изменения<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>explanation</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Подготовленный разбор<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>practice_prompt</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Условие практики<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>reference_answer</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Эталонный ответ<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>material_key</code></td><td align="left" valign="top"><code>varchar(100)</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Ключ материала<br>По умолчанию: <code>NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th width="330" align="left">Ключ</th><th width="670" align="left">Связь</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="questions_ibfk_1">quest…_1</a></td><td align="left" valign="top" width="67%"><a href="../database/schema.sql" title="questions.category_id">questions · category id</a> → <a href="../database/schema.sql" title="categories.id">categories · id</a></td></tr>
</tbody>
</table>

## settings

Параметры учебного приложения.

<table width="100%">
<thead><tr><th align="left" width="200">Столбец</th><th align="left" width="250">Тип</th><th align="left" width="330">NULL</th><th align="left" width="220">Содержание</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Идентификатор<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>setting_key</code></td><td align="left" valign="top"><code>varchar(50)</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Код настройки<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>setting_value</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Значение настройки<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>description</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Описание<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top"><code>timestamp</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Дата изменения<br>По умолчанию: <code>CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

## user_knowledge

История ответов и разборов учебных аккаунтов.

<table width="100%">
<thead><tr><th align="left" width="200">Столбец</th><th align="left" width="250">Тип</th><th align="left" width="330">NULL</th><th align="left" width="220">Содержание</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Идентификатор<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>user_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Учебный аккаунт<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>question_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Вопрос<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>theoretical_content</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Сохранённое объяснение<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>practical_question</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Сохранённое условие<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>user_answer</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Сохранённый ответ<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>ai_feedback</code></td><td align="left" valign="top"><code>text</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Сохранённая обратная связь<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top"><code>enum(&#x27;passed&#x27;,&#x27;failed&#x27;,&#x27;in_progress&#x27;)</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Состояние освоения<br>По умолчанию: <code>in_progress</code></td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top"><code>timestamp</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Дата создания<br>По умолчанию: <code>CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top"><code>timestamp</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Дата изменения<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>assessment_method</code></td><td align="left" valign="top"><code>varchar(24)</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Способ подготовки разбора<br>По умолчанию: <code>reference</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th width="330" align="left">Ключ</th><th width="670" align="left">Связь</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="user_knowledge_ibfk_1">user_…_1</a></td><td align="left" valign="top" width="67%"><a href="../database/schema.sql" title="user_knowledge.user_id">user knowledge · user id</a> → <code>users.id</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="user_knowledge_ibfk_2">user_…_2</a></td><td align="left" valign="top" width="67%"><a href="../database/schema.sql" title="user_knowledge.question_id">user knowledge · question id</a> → <a href="../database/schema.sql" title="questions.id">questions · id</a></td></tr>
</tbody>
</table>

## user_progress

Подготовленные показатели занятий по категориям.

<table width="100%">
<thead><tr><th align="left" width="200">Столбец</th><th align="left" width="250">Тип</th><th align="left" width="330">NULL</th><th align="left" width="220">Содержание</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Идентификатор<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>user_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Учебный аккаунт<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>category_id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Категория<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>completed_questions</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Освоенных вопросов<br>По умолчанию: <code>0</code></td></tr>
<tr><td align="left" valign="top"><code>total_questions</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Вопросов категории<br>По умолчанию: <code>0</code></td></tr>
<tr><td align="left" valign="top"><code>last_activity</code></td><td align="left" valign="top"><code>timestamp</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Дата занятия<br>По умолчанию: <code>NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th width="330" align="left">Ключ</th><th width="670" align="left">Связь</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="user_progress_ibfk_1">user_…_1</a></td><td align="left" valign="top" width="67%"><a href="../database/schema.sql" title="user_progress.user_id">user progress · user id</a> → <code>users.id</code></td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="user_progress_ibfk_2">user_…_2</a></td><td align="left" valign="top" width="67%"><a href="../database/schema.sql" title="user_progress.category_id">user progress · category id</a> → <a href="../database/schema.sql" title="categories.id">categories · id</a></td></tr>
</tbody>
</table>

## users

Учебные аккаунты, роли и профили.

<table width="100%">
<thead><tr><th align="left" width="200">Столбец</th><th align="left" width="250">Тип</th><th align="left" width="330">NULL</th><th align="left" width="220">Содержание</th></tr></thead>
<tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top"><code>int</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Идентификатор<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>username</code></td><td align="left" valign="top"><code>varchar(50)</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Учебное имя<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>password</code></td><td align="left" valign="top"><code>varchar(255)</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Демонстрационный хеш пароля<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>email</code></td><td align="left" valign="top"><code>varchar(100)</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Учебный адрес<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>role</code></td><td align="left" valign="top"><code>enum(&#x27;user&#x27;,&#x27;admin&#x27;)</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Роль аккаунта<br>По умолчанию: <code>user</code></td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top"><code>timestamp</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Дата создания<br>По умолчанию: <code>CURRENT_TIMESTAMP</code></td></tr>
<tr><td align="left" valign="top"><code>last_login</code></td><td align="left" valign="top"><code>timestamp</code></td><td align="left" valign="top">Да</td><td align="left" valign="top">Дата входа<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td align="left" valign="top"><code>display_name</code></td><td align="left" valign="top"><code>varchar(100)</code></td><td align="left" valign="top">Нет</td><td align="left" valign="top">Отображаемое имя<br>По умолчанию: <code></code></td></tr>
</tbody>
</table>

История `user_knowledge` и показатели `user_progress` подготовлены в учебном наборе. Личная практика посетителя хранится отдельно браузером. Поле `ai_feedback` содержит сохранённую обратную связь; ответы тренажёра проверяются по учебному банку.

[Структура SQL](../database/schema.sql) · [Учебный дамп](../database/demo.sql) · [Каталог](../database/catalog.json)
