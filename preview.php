<?php
// Лабораторна 8, бонус 3: отримує JSON з json.php (file_get_contents / curl)
// і перетворює його на HTML-таблицю.
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Preview: анкети з json.php';

$source = $_GET['source'] ?? 'all';
if (!in_array($source, ['all', 'db', 'files'], true)) {
    $source = 'all';
}

// Повна адреса json.php на цьому ж сайті
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$base = $scheme . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$url = $base . '/json.php?' . http_build_query(['key' => API_KEY, 'source' => $source]);

$rows = [];
$error = '';
try {
    $json = http_get($url);
    $rows = json_decode($json, true);
    if (!is_array($rows)) {
        throw new RuntimeException('json.php повернув некоректний JSON.');
    }
    if (isset($rows['error'])) {
        throw new RuntimeException((string)$rows['error']);
    }
} catch (Throwable $ex) {
    $error = $ex->getMessage();
    $rows = [];
}

$questions = get_questions();
$tabs = ['all' => 'БД + файли', 'db' => 'Тільки база даних', 'files' => 'Тільки .json-файли'];

include __DIR__ . '/includes/header.php';
?>

<div class="tabs">
    <?php foreach ($tabs as $k => $label): ?>
        <a href="preview.php?source=<?= e($k) ?>" class="<?= $k === $source ? 'active' : '' ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
</div>

<p class="muted">Дані отримано з: <code class="url"><?= e($base . '/json.php?key=***&source=' . $source) ?></code></p>

<?php if ($error): ?>
    <div class="card error"><strong>Помилка:</strong> <?= e($error) ?></div>
<?php elseif (!$rows): ?>
    <div class="card">Відповідей поки немає. Заповніть <a href="survey.php">анкету</a>.</div>
<?php else: ?>
    <p>Всього анкет: <strong><?= count($rows) ?></strong></p>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>№</th>
                <th>Джерело</th>
                <th>Дата</th>
                <th>Ім'я</th>
                <th>Email</th>
                <?php foreach ($questions as $q): ?>
                    <th><?= e($q['text']) ?></th>
                <?php endforeach; ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $i => $r): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($r['source'] ?? '') ?></td>
                    <td><?= e($r['submitted_at'] ?? '') ?></td>
                    <td><?= e($r['name'] ?? '') ?></td>
                    <td><?= e($r['email'] ?? '') ?></td>
                    <td><?= e($r['q1'] ?? '') ?></td>
                    <td><?= e(implode(', ', (array)($r['q2'] ?? []))) ?></td>
                    <td><?= e($r['q3'] ?? '') ?></td>
                    <td><?= nl2br(e($r['q4'] ?? '')) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
