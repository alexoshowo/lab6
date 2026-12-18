<?php
declare(strict_types=1);

// ЛР8, бонусні завдання 1–2.
// Скрипт читає всі відповіді анкети з ЛР6 і виводить їх у форматі JSON.
// Анкети з ЛР6 зберігаються у текстових файлах формату JSON (назва файлу — дата й час надсилання),
// тому скрипт розбирає (парсить) кожен файл функцією json_decode().

require __DIR__ . '/survey.php';

header('Content-Type: application/json; charset=UTF-8');

$schema = getSurveySchema();
$singleChoices = $schema['singleChoices'];
$multipleChoices = $schema['multipleChoices'];

// Поля, які виводяться окремо від відповідей на питання
const PERSON_FIELDS = ['name', 'email'];

// Код варіанта ("spotify") → текст варіанта ("Spotify")
function answerText(string $field, mixed $value, array $singleChoices, array $multipleChoices): mixed
{
    $options = $singleChoices[$field]['options'] ?? $multipleChoices[$field]['options'] ?? null;
    if ($options === null || $value === null) {
        return $value === '' ? null : $value;   // числа й текстові поля без змін, порожній рядок → null
    }
    if (is_array($value)) {
        return array_map(fn($item) => $options[$item] ?? $item, $value);
    }
    return $options[$value] ?? $value;
}

$responses = [];
$skipped = [];

foreach (glob(__DIR__ . '/*.json') ?: [] as $path) {
    $file = basename($path);
    if (!isValidSubmissionFilename($file)) {
        continue;                              // інші JSON-файли (не анкети) пропускаються
    }

    $data = json_decode((string)file_get_contents($path), true);
    if (!is_array($data)) {
        $skipped[] = $file;                    // пошкоджений файл
        continue;
    }

    $answers = [];
    foreach ($schema['questions'] as $field => $question) {
        if (in_array($field, PERSON_FIELDS, true)) {
            continue;
        }
        $answers[$field] = answerText($field, $data[$field] ?? null, $singleChoices, $multipleChoices);
    }

    $responses[] = [
        'name' => $data['name'] ?? null,
        'email' => $data['email'] ?? null,     // в анкетах, надісланих до ЛР8, пошти немає
        'submitted_at' => $data['submitted_at'] ?? null,
        'answers' => $answers,
    ];
}

// Нові анкети першими
usort($responses, fn(array $a, array $b): int =>
    strcmp((string)$b['submitted_at'], (string)$a['submitted_at'])
);

// Назви питань для заголовків (без імені та пошти)
$labels = array_diff_key($schema['shortLabels'], array_flip(PERSON_FIELDS));

echo json_encode([
    'count' => count($responses),
    'labels' => $labels,
    'responses' => $responses,
    'skipped_files' => $skipped,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
