<?php
declare(strict_types=1);

// ---- Access control: CHANGE THESE before putting the site online ----
const ADMIN_USER = 'admin';
const ADMIN_PASSWORD = 'change-me';

$user = $_SERVER['PHP_AUTH_USER'] ?? '';
$pass = $_SERVER['PHP_AUTH_PW'] ?? '';
if (!hash_equals(ADMIN_USER, $user) || !hash_equals(ADMIN_PASSWORD, $pass)) {
    header('WWW-Authenticate: Basic realm="Admin"');
    http_response_code(401);
    echo 'Потрібна авторизація.';
    exit;
}

header('Content-Type: text/html; charset=UTF-8');

$fieldLabels = [
    'name' => 'Ім’я',
    'age' => 'Вік',
    'gender' => 'Ідентифікація',
    'occupation' => 'Заняття',
    'listen_frequency' => 'Як часто слухає',
    'hours_per_day' => 'Годин на день',
    'listen_times' => 'Коли слухає',
    'while_studying' => 'Під час навчання',
    'while_commuting' => 'В дорозі',
    'genres' => 'Жанри',
    'favorite_artist' => 'Улюблений виконавець',
    'favorite_song' => 'Улюблена пісня',
    'music_language' => 'Мова музики',
    'discovery' => 'Де знаходить музику',
    'platform' => 'Платформа',
    'devices' => 'Пристрої',
    'listening_gear' => 'Що використовує',
    'paid_subscription' => 'Платна підписка',
];

$yesNoSometimes = ['yes' => 'Так', 'no' => 'Ні', 'sometimes' => 'Іноді'];

$valueLabels = [
    'gender' => ['woman' => 'Жінка', 'man' => 'Чоловік', 'other' => 'Інша відповідь', 'prefer-not' => 'Не хоче відповідати'],
    'occupation' => ['studying' => 'Навчається', 'working' => 'Працює', 'both' => 'Навчається і працює', 'other' => 'Інше'],
    'listen_frequency' => ['daily' => 'Щодня', 'several-times-a-week' => 'Кілька разів на тиждень', 'sometimes' => 'Час від часу', 'rarely' => 'Рідко'],
    'listen_times' => ['morning' => 'Вранці', 'afternoon' => 'Вдень', 'evening' => 'Увечері', 'night' => 'Уночі', 'all-day' => 'Протягом усього дня'],
    'while_studying' => $yesNoSometimes,
    'while_commuting' => $yesNoSometimes,
    'genres' => ['pop' => 'Поп', 'rock' => 'Рок', 'hip-hop' => 'Хіп-хоп / реп', 'electronic' => 'Електронна музика', 'jazz' => 'Джаз', 'classical' => 'Класична музика', 'metal' => 'Метал', 'indie' => 'Інді', 'rnb' => 'R&B / соул', 'other' => 'Інше'],
    'music_language' => ['ukrainian' => 'Українська', 'english' => 'Англійська', 'japanese' => 'Японська', 'korean' => 'Корейська', 'other' => 'Інша', 'no-preference' => 'Немає переваг'],
    'discovery' => ['recommendations' => 'Рекомендації сервісів', 'youtube' => 'YouTube', 'social' => 'TikTok / Instagram', 'friends' => 'Друзі', 'radio' => 'Радіо', 'other' => 'Інше'],
    'platform' => ['spotify' => 'Spotify', 'apple-music' => 'Apple Music', 'youtube-music' => 'YouTube Music', 'soundcloud' => 'SoundCloud', 'youtube' => 'YouTube', 'other' => 'Інша'],
    'devices' => ['smartphone' => 'Смартфон', 'computer' => 'Ноутбук / комп’ютер', 'tablet' => 'Планшет', 'smart-speaker' => 'Розумна колонка', 'other' => 'Інший пристрій'],
    'listening_gear' => ['in-ear' => 'Внутрішньоканальні навушники', 'over-ear' => 'Повнорозмірні навушники', 'earbuds' => 'Вкладиші', 'speakers' => 'Колонки', 'other' => 'Інше'],
    'paid_subscription' => ['yes' => 'Так', 'no' => 'Ні', 'used-to' => 'Раніше була'],
];

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function formatValue(string $field, mixed $value, array $valueLabels): string
{
    if ($value === null || $value === '' || $value === []) {
        return '—';
    }

    $map = $valueLabels[$field] ?? [];

    if (is_array($value)) {
        $parts = [];
        foreach ($value as $item) {
            $parts[] = $map[$item] ?? (string)$item;
        }
        return implode(', ', $parts);
    }

    if (is_string($value) && isset($map[$value])) {
        return $map[$value];
    }

    return (string)$value;
}

function formatDate(mixed $value): string
{
    if (!is_string($value) || $value === '') {
        return '—';
    }
    try {
        return (new DateTimeImmutable($value))->format('d.m.Y H:i');
    } catch (Exception) {
        return $value;
    }
}

// ---- Load all saved answers ----
$submissions = [];
foreach (glob(__DIR__ . '/*.json') ?: [] as $path) {
    $file = basename($path);
    // only files made by the survey (supports both H:i and H-i-s naming)
    if (!preg_match('/^\d{4}-\d{2}-\d{2}-\d{2}[-:]\d{2}([-:]\d{2})?\.json$/', $file)) {
        continue;
    }
    $data = json_decode((string)file_get_contents($path), true);
    if (is_array($data)) {
        $submissions[] = $data;
    }
}

// newest first
usort($submissions, fn(array $a, array $b): int =>
    strcmp((string)($b['submitted_at'] ?? ''), (string)($a['submitted_at'] ?? ''))
);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Відповіді на анкету</title>
  <link rel="stylesheet" href="css/main.css?v=5">
  <style>
    .table-wrap { overflow-x: auto; }
    table.answers { border-collapse: collapse; width: 100%; font-size: 0.9rem; }
    table.answers th, table.answers td {
      border: 1px solid #ccc;
      padding: 6px 10px;
      text-align: left;
      vertical-align: top;
    }
    table.answers th { background: #eee; white-space: nowrap; position: sticky; top: 0; }
    table.answers td { min-width: 120px; }
  </style>
</head>
<body>
  <header class="page-header">
    <h1>Відповіді на анкету</h1>
    <p>Усього відповідей: <?= count($submissions) ?></p>
  </header>

  <main>
    <section class="survey-section">
      <?php if ($submissions === []): ?>
        <p>Поки що немає жодної відповіді.</p>
      <?php else: ?>
        <div class="table-wrap">
          <table class="answers">
            <thead>
              <tr>
                <th>#</th>
                <th>Надіслано</th>
                <?php foreach ($fieldLabels as $label): ?>
                  <th><?= e($label) ?></th>
                <?php endforeach; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($submissions as $i => $row): ?>
                <tr>
                  <td><?= count($submissions) - $i ?></td>
                  <td><?= e(formatDate($row['submitted_at'] ?? null)) ?></td>
                  <?php foreach ($fieldLabels as $field => $label): ?>
                    <td><?= e(formatValue($field, $row[$field] ?? null, $valueLabels)) ?></td>
                  <?php endforeach; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>
