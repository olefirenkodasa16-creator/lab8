<?php
// Лабораторна 8, основне завдання:
// 1) отримати JSON (lab.vntu.org або статичний data/lab8.json) через file_get_contents / curl
// 2) перетворити json_decode() у об'єкти PHP
// 3) об'єднати всі записи про людей в один масив і вивести HTML-таблицею
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'REST-клієнт: дані з JSON';
$error = '';
$people = [];

try {
    $people = fetch_people();
} catch (Throwable $ex) {
    $error = $ex->getMessage();
}

// Колонки таблиці = об'єднання всіх ключів усіх записів
$columns = [];
foreach ($people as $p) {
    foreach (array_keys($p) as $k) {
        $columns[$k] = true;
    }
}
$columns = array_keys($columns);

include __DIR__ . '/includes/header.php';
?>

<p class="muted">Джерело JSON: <code class="url"><?= e(preg_match('~^https?://~i', LAB_API_URL) ? LAB_API_URL : 'data/' . basename(LAB_API_URL)) ?></code></p>

<?php if ($error): ?>
    <div class="card error"><strong>Помилка:</strong> <?= e($error) ?></div>
<?php elseif (!$people): ?>
    <div class="card">Записів у відповіді API не знайдено.</div>
<?php else: ?>
    <p>Всього записів: <strong><?= count($people) ?></strong></p>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>№</th>
                <?php foreach ($columns as $c): ?>
                    <th><?= e($c === '_group' ? 'category' : $c) ?></th>
                <?php endforeach; ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($people as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <?php foreach ($columns as $c): ?>
                        <td><?= e(isset($p[$c]) ? (string)$p[$c] : '') ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
