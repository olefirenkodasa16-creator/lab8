# Лабораторна робота №8 — REST API та структуровані формати даних

- `rest_client.php` — основне завдання: JSON з lab.vntu.org → json_decode() → один масив → HTML-таблиця
- `json.php?key=lab8-key` — бонус: усі анкети з лаби 6 у JSON (`&source=db|files|all`)
- `preview.php` — бонус: бере дані з json.php і виводить таблицею
- `survey.php`, `admin.php`, `export.php` — сайт з лаби 6 (джерело даних для json.php)

Запуск локально (PHP 7.4+):
    PHP_CLI_SERVER_WORKERS=4 php -S localhost:8000
(preview.php звертається до json.php цього ж сайту, тому вбудованому серверу потрібно кілька воркерів;
у XAMPP/OpenServer/на хостингу це працює без налаштувань.)
