<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');

$fieldLabels = [
    'name' => 'Як до тебе звертатися?',
    'age' => 'Скільки тобі років?',
    'gender' => 'Як ти себе ідентифікуєш?',
    'occupation' => 'Чим ти зараз займаєшся?',
    'listen_frequency' => 'Як часто ти слухаєш музику?',
    'hours_per_day' => 'Скільки годин на день ти зазвичай слухаєш музику?',
    'listen_times' => 'Коли ти зазвичай слухаєш музику?',
    'while_studying' => 'Чи слухаєш ти музику під час навчання?',
    'while_commuting' => 'Чи слухаєш ти музику в дорозі?',
    'genres' => 'Які музичні жанри тобі подобаються?',
    'favorite_artist' => 'Хто твій улюблений виконавець або гурт?',
    'favorite_song' => 'Яка твоя улюблена пісня?',
    'music_language' => 'Якою мовою ти найчастіше слухаєш музику?',
    'discovery' => 'Де ти знаходиш нову музику?',
    'platform' => 'Якою платформою ти користуєшся найчастіше?',
    'devices' => 'На яких пристроях ти слухаєш музику?',
    'listening_gear' => 'Що ти найчастіше використовуєш для прослуховування?',
    'paid_subscription' => 'Чи маєш ти платну підписку на музичний сервіс?',
];

$singleChoices = [
    'gender' => ['allowed' => ['woman', 'man', 'other', 'prefer-not'], 'required' => false],
    'occupation' => ['allowed' => ['studying', 'working', 'both', 'other'], 'required' => true],
    'listen_frequency' => ['allowed' => ['daily', 'several-times-a-week', 'sometimes', 'rarely'], 'required' => true],
    'while_studying' => ['allowed' => ['yes', 'no', 'sometimes'], 'required' => true],
    'while_commuting' => ['allowed' => ['yes', 'no', 'sometimes'], 'required' => false],
    'music_language' => ['allowed' => ['ukrainian', 'english', 'japanese', 'korean', 'other', 'no-preference'], 'required' => true],
    'platform' => ['allowed' => ['spotify', 'apple-music', 'youtube-music', 'soundcloud', 'youtube', 'other'], 'required' => true],
    'listening_gear' => ['allowed' => ['in-ear', 'over-ear', 'earbuds', 'speakers', 'other'], 'required' => true],
    'paid_subscription' => ['allowed' => ['yes', 'no', 'used-to'], 'required' => false],
];

$multipleChoices = [
    'listen_times' => ['allowed' => ['morning', 'afternoon', 'evening', 'night', 'all-day'], 'required' => true],
    'genres' => ['allowed' => ['pop', 'rock', 'hip-hop', 'electronic', 'jazz', 'classical', 'metal', 'indie', 'rnb', 'other'], 'required' => true],
    'discovery' => ['allowed' => ['recommendations', 'youtube', 'social', 'friends', 'radio', 'other'], 'required' => false],
    'devices' => ['allowed' => ['smartphone', 'computer', 'tablet', 'smart-speaker', 'other'], 'required' => true],
];

function cleanText(mixed $value): string
{
    return is_string($value) ? trim($value) : '';
}

function renderPage(string $title, string $bodyHtml, int $statusCode = 200): never
{
    http_response_code($statusCode);
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    echo <<<HTML
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{$safeTitle}</title>
  <link rel="stylesheet" href="css/main.css?v=5">
</head>
<body>
  <header class="page-header">
    <h1>{$safeTitle}</h1>
  </header>
  <main>
    <section class="survey-section">
      {$bodyHtml}
    </section>
  </main>
</body>
</html>
HTML;
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    renderPage(
        'Метод не підтримується',
        '<p>Відкрийте анкету та надішліть її через форму.</p><p><a href="index.php">Перейти до анкети</a></p>',
        405
    );
}

$errors = [];
$answers = [];

$name = cleanText($_POST['name'] ?? '');
if ($name === '' || mb_strlen($name) > 100) {
    $errors[] = 'Вкажіть ім’я (від 1 до 100 символів).';
} else {
    $answers['name'] = $name;
}

$ageRaw = cleanText($_POST['age'] ?? '');
$age = filter_var($ageRaw, FILTER_VALIDATE_INT);
if ($age === false || $age < 13 || $age > 100) {
    $errors[] = 'Вік має бути цілим числом від 13 до 100.';
} else {
    $answers['age'] = $age;
}

foreach ($singleChoices as $field => $config) {
    $label = $fieldLabels[$field];
    $raw = $_POST[$field] ?? null;

    if ($raw === null || $raw === '') {
        if ($config['required']) {
            $errors[] = "Оберіть відповідь для поля: «{$label}».";
        }
        $answers[$field] = null;
        continue;
    }

    if (!is_string($raw) || !in_array($raw, $config['allowed'], true)) {
        $errors[] = "Некоректна відповідь для поля: «{$label}».";
        $answers[$field] = null;
        continue;
    }

    $answers[$field] = $raw;
}

$hoursRaw = cleanText($_POST['hours_per_day'] ?? '');
$hours = is_numeric($hoursRaw) ? (float)$hoursRaw : -1.0;
if ($hoursRaw === '' || !is_finite($hours) || $hours < 0 || $hours > 12 || fmod($hours * 2, 1.0) !== 0.0) {
    $errors[] = 'Кількість годин має бути від 0 до 12 з кроком 0,5.';
} else {
    $answers['hours_per_day'] = $hours;
}

foreach ($multipleChoices as $field => $config) {
    $label = $fieldLabels[$field];
    $submitted = $_POST[$field] ?? [];

    if (!is_array($submitted)) {
        $errors[] = "Некоректна відповідь для поля: «{$label}».";
        $answers[$field] = [];
        continue;
    }

    $values = [];
    foreach ($submitted as $value) {
        if (!is_string($value) || !in_array($value, $config['allowed'], true)) {
            $errors[] = "Некоректний варіант у полі: «{$label}».";
            continue;
        }
        $values[] = $value;
    }

    $uniqueValues = array_values(array_unique($values));
    if ($config['required'] && $uniqueValues === []) {
        $errors[] = "Оберіть хоча б один варіант для поля: «{$label}».";
    }

    $answers[$field] = $uniqueValues;
}

foreach (['favorite_artist', 'favorite_song'] as $field) {
    $label = $fieldLabels[$field];
    $raw = $_POST[$field] ?? '';
    if (!is_string($raw)) {
        $errors[] = "Некоректне значення для поля: «{$label}».";
        $answers[$field] = '';
        continue;
    }

    $value = trim($raw);
    if (mb_strlen($value) > 200) {
        $errors[] = "Поле «{$label}» має містити не більше 200 символів.";
    }
    $answers[$field] = $value;
}

if ($errors !== []) {
    $items = '';
    foreach ($errors as $error) {
        $items .= '<li>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</li>';
    }
    renderPage(
        'Перевірте відповіді',
        "<ul>{$items}</ul><p><a href=\"index.php\">Повернутися до анкети</a></p>",
        422
    );
}

$now = new DateTimeImmutable();
$answers['submitted_at'] = $now->format(DATE_ATOM);

$filename = $now->format('Y-m-d-H:i') . '.json';
$filePath = __DIR__ . '/' . $filename;

$json = json_encode($answers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
$result = file_put_contents($filePath, $json . PHP_EOL, LOCK_EX);

if ($result === false) {
    renderPage(
        'Помилка збереження',
        '<p>Не вдалося зберегти відповіді.</p><p><a href="index.php">Повернутися до анкети</a></p>',
        500
    );
}

$safeFilename = htmlspecialchars($filename, ENT_QUOTES, 'UTF-8');
renderPage(
    'Дякуємо!',
    "<p>Відповіді збережено у файл <code>{$safeFilename}</code>.</p><p><a href=\"index.php\">Заповнити ще раз</a></p>"
);
