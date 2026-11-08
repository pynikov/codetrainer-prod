<?php
declare(strict_types=1);

return [
    'db_host' => getenv('CODETRAINER_DB_HOST') ?: '127.0.0.1',
    'db_port' => (int) (getenv('CODETRAINER_DB_PORT') ?: '3306'),
    'db_name' => getenv('CODETRAINER_DB_NAME') ?: 'codetrainer_demo',
    'db_user' => getenv('CODETRAINER_DB_USER') ?: 'codetrainer_viewer',
    'db_password' => getenv('CODETRAINER_DB_PASSWORD') ?: '',
    'base_url' => getenv('CODETRAINER_BASE_URL') ?: 'http://127.0.0.1:8080',
    'session_path' => dirname(__DIR__) . '/runtime/sessions',
];
