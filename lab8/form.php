<?php
declare(strict_types=1);

require __DIR__ . '/survey.php';

// ЛР7: jQuery ($.ajax) додає до запиту заголовок X-Requested-With: XMLHttpRequest.
// За ним сервер визначає, що форму надіслано у фоновому режимі,
// і повертає JSON замість HTML-сторінки.
function isAjaxRequest(): bool
{
    return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
}

function sendJson(array $data, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function renderPage(string $title, string $bodyHtml, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: text/html; charset=UTF-8');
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

$ajax = isAjaxRequest();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if ($ajax) {
        sendJson(['ok' => false, 'errors' => ['Метод не підтримується.']], 405);
    }
    renderPage(
        'Метод не підтримується',
        '<p>Відкрийте анкету та надішліть її через форму.</p><p><a href="index.php">Перейти до анкети</a></p>',
        405
    );
}

$validation = validateSurveyInput($_POST);
$errors = $validation['errors'];
$answers = $validation['answers'];

if ($errors !== []) {
    if ($ajax) {
        sendJson(['ok' => false, 'errors' => $errors], 422);
    }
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

// Секунди в назві файлу: через AJAX форму можна надіслати кілька разів за хвилину,
// і без секунд новий файл перезаписав би попередній.
$filename = $now->format('Y-m-d-H-i-s') . '.json';
$filePath = __DIR__ . '/' . $filename;

$json = json_encode($answers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
$result = file_put_contents($filePath, $json . PHP_EOL, LOCK_EX);

if ($result === false) {
    if ($ajax) {
        sendJson(['ok' => false, 'errors' => ['Не вдалося зберегти відповіді.']], 500);
    }
    renderPage(
        'Помилка збереження',
        '<p>Не вдалося зберегти відповіді.</p><p><a href="index.php">Повернутися до анкети</a></p>',
        500
    );
}

if ($ajax) {
    sendJson(['ok' => true, 'filename' => $filename, 'name' => $answers['name']]);
}

$safeFilename = htmlspecialchars($filename, ENT_QUOTES, 'UTF-8');
renderPage(
    'Дякуємо!',
    "<p>Відповіді збережено у файл <code>{$safeFilename}</code>.</p><p><a href=\"index.php\">Заповнити ще раз</a></p>"
);
