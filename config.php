<?php
// Налаштування сайту
date_default_timezone_set('Europe/Kyiv');

define('DB_PATH', __DIR__ . '/data/survey.sqlite');   // SQLite - справжня SQL-база
define('SURVEY_DIR', __DIR__ . '/survey');            // папка для .json файлів

// Логін і пароль адміністратора (ЗМІНИ!)
define('ADMIN_LOGIN', 'admin');
define('ADMIN_PASSWORD', 'admin123');

// --- Лабораторна 8: REST API ---
// Джерело JSON для rest_client.php.
// lab.vntu.org зараз не працює (за вказівкою викладача), тому використовується статичний файл.
// Коли сервер запрацює, поверніть: 'http://lab.vntu.org/api-server/lab8.php'
define('LAB_API_URL', __DIR__ . '/data/lab8.json');
define('LAB_API_USER', 'student');   // GET-параметри потрібні тільки для http-адреси
define('LAB_API_PASS', 'p@ssw0rd');

// Ключ доступу до нашого json.php (щоб email респондентів не були публічними). ЗМІНИ!
define('API_KEY', 'lab8-key');
