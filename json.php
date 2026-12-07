<?php
// Лабораторна 8, бонус 1-2: усі анкети з лаби 6 у форматі JSON.
// Кожна анкета - окремий елемент масиву; ім'я, email і відповіді - окремі JSON-параметри.
//
//   json.php?key=lab8-key              -> БД + файли без дублів (за замовчуванням)
//   json.php?key=lab8-key&source=db    -> тільки база даних
//   json.php?key=lab8-key&source=files -> тільки .json-файли з папки survey (парсинг)
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

// Захист: у відповідях є email, тому потрібен ключ
if (!hash_equals(API_KEY, (string)($_GET['key'] ?? ''))) {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden: невірний або відсутній параметр key'], JSON_UNESCAPED_UNICODE);
    exit;
}

$source = $_GET['source'] ?? 'all';
if (!in_array($source, ['all', 'db', 'files'], true)) {
    $source = 'all';
}

try {
    echo json_encode(collect_responses($source), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} catch (Throwable $ex) {
    http_response_code(500);
    echo json_encode(['error' => 'Помилка сервера'], JSON_UNESCAPED_UNICODE);
}
