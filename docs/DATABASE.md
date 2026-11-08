# База данных CodeTrainer

**6 таблиц · 48 столбцов · 6 внешних ключей · 4 211 учебных записей.**

<table width="100%">
<thead><tr><th align="left" width="200">Таблица</th><th align="left" width="250">Столбцов</th><th align="left" width="330">Учебных строк</th><th align="left" width="220">Назначение</th></tr></thead>
<tbody>
<tr><td><code>categories</code></td><td>7</td><td>36</td><td>Языки, темы и уровни учебного каталога</td></tr>
<tr><td><code>questions</code></td><td>11</td><td>300</td><td>Вопросы, объяснения, примеры и ссылки на материалы</td></tr>
<tr><td><code>settings</code></td><td>5</td><td>1</td><td>Параметры учебного приложения</td></tr>
<tr><td><code>user_knowledge</code></td><td>11</td><td>2866</td><td>История ответов и разборов учебных аккаунтов</td></tr>
<tr><td><code>user_progress</code></td><td>6</td><td>978</td><td>Подготовленные показатели занятий по категориям</td></tr>
<tr><td><code>users</code></td><td>8</td><td>30</td><td>Учебные аккаунты, роли и профили</td></tr>
</tbody>
</table>

## categories

Языки, темы и уровни учебного каталога.

<table width="100%">
<thead><tr><th align="left" width="200">Столбец</th><th align="left" width="250">Тип</th><th align="left" width="330">NULL</th><th align="left" width="220">Содержание</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>Нет</td><td>Идентификатор<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>name</code></td><td><code>varchar(100)</code></td><td>Нет</td><td>Название<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>description</code></td><td><code>text</code></td><td>Да</td><td>Описание<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>parent_id</code></td><td><code>int</code></td><td>Да</td><td>Родительская категория<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>level</code></td><td><code>enum(&#x27;junior&#x27;,&#x27;middle&#x27;,&#x27;senior&#x27;,&#x27;additional&#x27;,&#x27;sql&#x27;,&#x27;ux_dx&#x27;)</code></td><td>Нет</td><td>Уровень подготовки<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>display_order</code></td><td><code>int</code></td><td>Нет</td><td>Порядок показа<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>language</code></td><td><code>varchar(32)</code></td><td>Нет</td><td>Код направления<br>По умолчанию: <code>python</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="330">Ключ</th><th align="left" width="670">Связь</th></tr></thead>
<tbody>
<tr><td><code>categories_ibfk_1</code></td><td><code>categories.parent_id</code> → <code>categories.id</code></td></tr>
</tbody>
</table>

## questions

Вопросы, объяснения, примеры и ссылки на материалы.

<table width="100%">
<thead><tr><th align="left" width="200">Столбец</th><th align="left" width="250">Тип</th><th align="left" width="330">NULL</th><th align="left" width="220">Содержание</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>Нет</td><td>Идентификатор<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>category_id</code></td><td><code>int</code></td><td>Нет</td><td>Категория<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>title</code></td><td><code>varchar(255)</code></td><td>Нет</td><td>Тема вопроса<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>type</code></td><td><code>enum(&#x27;theoretical&#x27;,&#x27;practical&#x27;)</code></td><td>Нет</td><td>Тип вопроса<br>По умолчанию: <code>theoretical</code></td></tr>
<tr><td><code>difficulty</code></td><td><code>int</code></td><td>Да</td><td>Сложность<br>По умолчанию: <code>1</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp</code></td><td>Да</td><td>Дата создания<br>По умолчанию: <code>CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp</code></td><td>Да</td><td>Дата изменения<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>explanation</code></td><td><code>text</code></td><td>Да</td><td>Подготовленный разбор<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>practice_prompt</code></td><td><code>text</code></td><td>Да</td><td>Условие практики<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>reference_answer</code></td><td><code>text</code></td><td>Да</td><td>Эталонный ответ<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>material_key</code></td><td><code>varchar(100)</code></td><td>Да</td><td>Ключ материала<br>По умолчанию: <code>NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="330">Ключ</th><th align="left" width="670">Связь</th></tr></thead>
<tbody>
<tr><td><code>questions_ibfk_1</code></td><td><code>questions.category_id</code> → <code>categories.id</code></td></tr>
</tbody>
</table>

## settings

Параметры учебного приложения.

<table width="100%">
<thead><tr><th align="left" width="200">Столбец</th><th align="left" width="250">Тип</th><th align="left" width="330">NULL</th><th align="left" width="220">Содержание</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>Нет</td><td>Идентификатор<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>setting_key</code></td><td><code>varchar(50)</code></td><td>Нет</td><td>Код настройки<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>setting_value</code></td><td><code>text</code></td><td>Нет</td><td>Значение настройки<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>description</code></td><td><code>text</code></td><td>Да</td><td>Описание<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp</code></td><td>Да</td><td>Дата изменения<br>По умолчанию: <code>CURRENT_TIMESTAMP</code></td></tr>
</tbody>
</table>

## user_knowledge

История ответов и разборов учебных аккаунтов.

<table width="100%">
<thead><tr><th align="left" width="200">Столбец</th><th align="left" width="250">Тип</th><th align="left" width="330">NULL</th><th align="left" width="220">Содержание</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>Нет</td><td>Идентификатор<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int</code></td><td>Нет</td><td>Учебный аккаунт<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>question_id</code></td><td><code>int</code></td><td>Нет</td><td>Вопрос<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>theoretical_content</code></td><td><code>text</code></td><td>Да</td><td>Сохранённое объяснение<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>practical_question</code></td><td><code>text</code></td><td>Да</td><td>Сохранённое условие<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>user_answer</code></td><td><code>text</code></td><td>Да</td><td>Сохранённый ответ<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>ai_feedback</code></td><td><code>text</code></td><td>Да</td><td>Сохранённая обратная связь<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>status</code></td><td><code>enum(&#x27;passed&#x27;,&#x27;failed&#x27;,&#x27;in_progress&#x27;)</code></td><td>Да</td><td>Состояние освоения<br>По умолчанию: <code>in_progress</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp</code></td><td>Да</td><td>Дата создания<br>По умолчанию: <code>CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>updated_at</code></td><td><code>timestamp</code></td><td>Да</td><td>Дата изменения<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>assessment_method</code></td><td><code>varchar(24)</code></td><td>Нет</td><td>Способ подготовки разбора<br>По умолчанию: <code>reference</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="330">Ключ</th><th align="left" width="670">Связь</th></tr></thead>
<tbody>
<tr><td><code>user_knowledge_ibfk_1</code></td><td><code>user_knowledge.user_id</code> → <code>users.id</code></td></tr>
<tr><td><code>user_knowledge_ibfk_2</code></td><td><code>user_knowledge.question_id</code> → <code>questions.id</code></td></tr>
</tbody>
</table>

## user_progress

Подготовленные показатели занятий по категориям.

<table width="100%">
<thead><tr><th align="left" width="200">Столбец</th><th align="left" width="250">Тип</th><th align="left" width="330">NULL</th><th align="left" width="220">Содержание</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>Нет</td><td>Идентификатор<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>user_id</code></td><td><code>int</code></td><td>Нет</td><td>Учебный аккаунт<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>category_id</code></td><td><code>int</code></td><td>Нет</td><td>Категория<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>completed_questions</code></td><td><code>int</code></td><td>Да</td><td>Освоенных вопросов<br>По умолчанию: <code>0</code></td></tr>
<tr><td><code>total_questions</code></td><td><code>int</code></td><td>Да</td><td>Вопросов категории<br>По умолчанию: <code>0</code></td></tr>
<tr><td><code>last_activity</code></td><td><code>timestamp</code></td><td>Да</td><td>Дата занятия<br>По умолчанию: <code>NULL</code></td></tr>
</tbody>
</table>

<table width="100%">
<thead><tr><th align="left" width="330">Ключ</th><th align="left" width="670">Связь</th></tr></thead>
<tbody>
<tr><td><code>user_progress_ibfk_1</code></td><td><code>user_progress.user_id</code> → <code>users.id</code></td></tr>
<tr><td><code>user_progress_ibfk_2</code></td><td><code>user_progress.category_id</code> → <code>categories.id</code></td></tr>
</tbody>
</table>

## users

Учебные аккаунты, роли и профили.

<table width="100%">
<thead><tr><th align="left" width="200">Столбец</th><th align="left" width="250">Тип</th><th align="left" width="330">NULL</th><th align="left" width="220">Содержание</th></tr></thead>
<tbody>
<tr><td><code>id</code></td><td><code>int</code></td><td>Нет</td><td>Идентификатор<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>username</code></td><td><code>varchar(50)</code></td><td>Нет</td><td>Учебное имя<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>password</code></td><td><code>varchar(255)</code></td><td>Нет</td><td>Демонстрационный хеш пароля<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>email</code></td><td><code>varchar(100)</code></td><td>Нет</td><td>Учебный адрес<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>role</code></td><td><code>enum(&#x27;user&#x27;,&#x27;admin&#x27;)</code></td><td>Да</td><td>Роль аккаунта<br>По умолчанию: <code>user</code></td></tr>
<tr><td><code>created_at</code></td><td><code>timestamp</code></td><td>Да</td><td>Дата создания<br>По умолчанию: <code>CURRENT_TIMESTAMP</code></td></tr>
<tr><td><code>last_login</code></td><td><code>timestamp</code></td><td>Да</td><td>Дата входа<br>По умолчанию: <code>NULL</code></td></tr>
<tr><td><code>display_name</code></td><td><code>varchar(100)</code></td><td>Нет</td><td>Отображаемое имя<br>По умолчанию: <code></code></td></tr>
</tbody>
</table>

История `user_knowledge` и показатели `user_progress` подготовлены в учебном наборе. Личная практика посетителя хранится отдельно браузером. Поле `ai_feedback` содержит сохранённую обратную связь; ответы тренажёра проверяются по учебному банку.

[Структура SQL](../database/schema.sql) · [Учебный дамп](../database/demo.sql) · [Каталог](../database/catalog.json)
