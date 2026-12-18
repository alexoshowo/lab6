<?php
declare(strict_types=1);

// ЛР8, бонусне завдання 3.
// Скрипт отримує JSON з json.php функцією file_get_contents() через HTTP-запит
// (так само, як від стороннього REST API) і перетворює дані на HTML-таблицю.

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Повна адреса json.php на тому самому сервері, напр. http://localhost:8000/json.php
function jsonUrl(): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return "{$scheme}://{$host}{$dir}/json.php";
}

// Значення відповіді → текст для комірки
function valueText(mixed $value): string
{
    if ($value === null || $value === '' || $value === []) {
        return '—';
    }
    if (is_array($value)) {
        return implode(', ', $value);
    }
    return (string)$value;
}

function formatDate(?string $value): string
{
    if ($value === null || $value === '') {
        return '—';
    }
    try {
        return (new DateTimeImmutable($value))->format('d.m.Y H:i');
    } catch (Exception) {
        return $value;
    }
}

$error = null;
$data = null;
$url = jsonUrl();

$context = stream_context_create([
    'http' => ['method' => 'GET', 'timeout' => 10, 'header' => "Accept: application/json\r\n"],
]);
$body = @file_get_contents($url, false, $context);

if ($body === false) {
    $error = "Не вдалося отримати дані з {$url}.";
} else {
    $data = json_decode($body);           // об'єкт PHP: count, labels, responses
    if (!is_object($data) || !isset($data->responses) || !is_array($data->responses)) {
        $error = 'json.php повернув некоректні дані.';
    }
}

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Відповіді анкет</title>
  <link rel="stylesheet" href="css/main.css?v=5">
  <link rel="stylesheet" href="css/lab7.css">
</head>
<body>
  <nav class="site-nav">
    <a href="index.php">Анкета</a>
    <a href="jokes.html">Жарти</a>
    <a href="hp.html">Таблиця Harry Potter API</a>
    <a href="people.php">Студенти і викладачі</a>
    <a href="preview.php" aria-current="page">Відповіді анкет</a>
  </nav>

  <header class="page-header">
    <h1>Відповіді анкет</h1>
    <p>Дані отримано функцією file_get_contents() з <a href="json.php">json.php</a>.</p>
  </header>

  <main class="page-content">
<?php if ($error !== null): ?>
    <section class="survey-section">
      <p><?= e($error) ?></p>
    </section>
<?php elseif ($data->count === 0): ?>
    <section class="survey-section">
      <p>Відповідей ще немає. <a href="index.php">Заповнити анкету</a></p>
    </section>
<?php else: ?>
    <p class="status">Анкет: <?= (int)$data->count ?>.</p>

    <section class="survey-section table-wrap">
      <table class="data-table data-table--top">
        <thead>
          <tr>
            <th scope="col">№</th>
            <th scope="col">Ім’я</th>
            <th scope="col">Пошта</th>
            <th scope="col">Надіслано</th>
            <th scope="col">Відповіді на питання</th>
          </tr>
        </thead>
        <tbody>
<?php foreach ($data->responses as $index => $response): ?>
          <tr>
            <td><?= $index + 1 ?></td>
            <td><?= e(valueText($response->name)) ?></td>
            <td class="secondary"><?= e(valueText($response->email)) ?></td>
            <td class="secondary"><?= e(formatDate($response->submitted_at)) ?></td>
            <td>
              <dl class="answers">
<?php foreach ($data->labels as $field => $label): ?>
                <dt><?= e($label) ?>:</dt>
                <dd><?= e(valueText($response->answers->$field ?? null)) ?></dd>
<?php endforeach; ?>
              </dl>
            </td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </section>
<?php endif; ?>
  </main>
</body>
</html>
