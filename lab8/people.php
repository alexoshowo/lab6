<?php
declare(strict_types=1);

// ЛР8, завдання 1–3.
// 1. PHP-скрипт отримує JSON з REST API за допомогою curl_exec().
// 2. json_decode() перетворює JSON-код на об'єкти PHP.
// 3. Записи про людей з двох запитів об'єднуються в один масив і виводяться в HTML-таблицю.
//
// Ресурс з методички lab.vntu.org/api-server/lab8.php не працює,
// тому використано Harry Potter API: окремо список студентів і окремо список працівників Гоґвортсу.

const API_URL = 'https://hp-api.onrender.com/api/characters/';

// GET-запит до API, повертає тіло відповіді (рядок з JSON)
function fetchJson(string $url): string
{
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,          // повернути відповідь як рядок, а не вивести її
        CURLOPT_TIMEOUT => 30,                   // API на безкоштовному хостингу може відповідати повільно
        CURLOPT_HTTPHEADER => ['Accept: application/json'],
    ]);
    $body = curl_exec($curl);
    $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);

    if ($body === false || $status !== 200) {
        throw new RuntimeException("Сервер API не відповів на запит {$url} (код {$status}).");
    }
    return $body;
}

// Перетворює JSON-код на масив об'єктів PHP (stdClass)
function decodePeople(string $json): array
{
    $data = json_decode($json);          // без другого параметра true: об'єкти, а не асоціативні масиви
    if (!is_array($data)) {
        throw new RuntimeException('API повернув дані не у форматі JSON-масиву.');
    }
    return $data;
}

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function orDash(?string $value): string
{
    return ($value === null || $value === '') ? '—' : $value;
}

$error = null;
$students = [];
$staff = [];
$people = [];

if (!function_exists('curl_init')) {
    $error = 'На сервері не встановлено розширення PHP curl.';
} else {
    try {
        $students = decodePeople(fetchJson(API_URL . 'students'));
        $staff = decodePeople(fetchJson(API_URL . 'staff'));

        // Об'єднання всіх записів про людей в один масив
        $people = array_merge($students, $staff);
    } catch (RuntimeException $exception) {
        $error = $exception->getMessage();
    }
}

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Студенти і викладачі Гоґвортсу</title>
  <link rel="stylesheet" href="css/main.css?v=5">
  <link rel="stylesheet" href="css/lab7.css">
</head>
<body>
  <nav class="site-nav">
    <a href="index.php">Анкета</a>
    <a href="jokes.html">Жарти</a>
    <a href="hp.html">Таблиця Harry Potter API</a>
    <a href="people.php" aria-current="page">Студенти і викладачі</a>
    <a href="preview.php">Відповіді анкет</a>
  </nav>

  <header class="page-header">
    <h1>Студенти і викладачі Гоґвортсу</h1>
    <p>Дані отримано на сервері PHP-функцією curl_exec() з hp-api.onrender.com і перетворено функцією json_decode().</p>
  </header>

  <main class="page-content">
<?php if ($error !== null): ?>
    <section class="survey-section">
      <p><?= e($error) ?></p>
    </section>
<?php else: ?>
    <p class="status">
      Студентів: <?= count($students) ?>, працівників школи: <?= count($staff) ?>, разом у масиві: <?= count($people) ?>.
    </p>

    <section class="survey-section table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th scope="col">№</th>
            <th scope="col">Ім’я</th>
            <th scope="col">Категорія</th>
            <th scope="col">Гуртожиток</th>
            <th scope="col">Дата народження</th>
            <th scope="col">Патронус</th>
            <th scope="col">Актор</th>
          </tr>
        </thead>
        <tbody>
<?php foreach ($people as $index => $person): ?>
          <tr>
            <td><?= $index + 1 ?></td>
            <td><?= e($person->name) ?></td>
            <td class="secondary"><?= $person->hogwartsStaff ? 'працівник школи' : 'студент' ?></td>
            <td><?= e(orDash($person->house)) ?></td>
            <td class="secondary"><?= e(orDash($person->dateOfBirth)) ?></td>
            <td class="secondary"><?= e(orDash($person->patronus)) ?></td>
            <td class="secondary"><?= e(orDash($person->actor)) ?></td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </section>
<?php endif; ?>
  </main>
</body>
</html>
