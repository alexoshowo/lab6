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

session_start();
if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

require __DIR__ . '/survey.php';

header('Content-Type: text/html; charset=UTF-8');

$schema = getSurveySchema();
$questions = $schema['questions'];
$fieldLabels = $schema['shortLabels'];
$singleChoices = $schema['singleChoices'];
$multipleChoices = $schema['multipleChoices'];

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function formatValue(string $field, mixed $value, array $singleChoices, array $multipleChoices): string
{
    if ($value === null || $value === '' || $value === []) {
        return '—';
    }

    $map = $singleChoices[$field]['options'] ?? $multipleChoices[$field]['options'] ?? [];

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

function loadSubmission(string $file): ?array
{
    if (!isValidSubmissionFilename($file)) {
        return null;
    }
    $path = __DIR__ . '/' . $file;
    if (!is_file($path)) {
        return null;
    }
    $data = json_decode((string)file_get_contents($path), true);
    return is_array($data) ? $data : null;
}

function redirectWithMessage(string $type, string $text): never
{
    $_SESSION['flash'] = ['type' => $type, 'text' => $text];
    header('Location: admin.php');
    exit;
}

function verifyCsrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$errors = [];
$mode = 'list'; // 'list' | 'create' | 'edit'
$editFile = '';
$formValues = [];

// ---- Handle POST CRUD actions ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        redirectWithMessage('error', 'Недійсний CSRF-токен. Оновіть сторінку та спробуйте знову.');
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $file = is_string($_POST['file'] ?? null) ? $_POST['file'] : '';
        if (!isValidSubmissionFilename($file)) {
            redirectWithMessage('error', 'Некоректне ім’я файлу.');
        }

        $path = __DIR__ . '/' . $file;
        if (!is_file($path)) {
            redirectWithMessage('error', 'Файл не знайдено.');
        }

        if (!unlink($path)) {
            redirectWithMessage('error', 'Не вдалося видалити файл.');
        }

        redirectWithMessage('success', "Відповідь {$file} видалено.");
    }

    if ($action === 'create') {
        $validation = validateSurveyInput($_POST);
        $errors = $validation['errors'];
        $formValues = $validation['answers'];

        if ($errors === []) {
            $now = new DateTimeImmutable();
            $answers = $formValues;
            $answers['submitted_at'] = $now->format(DATE_ATOM);

            $filename = $now->format('Y-m-d-H:i') . '.json';
            if (file_exists(__DIR__ . '/' . $filename)) {
                $filename = $now->format('Y-m-d-H:i:s') . '.json';
            }

            $json = json_encode($answers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            if (file_put_contents(__DIR__ . '/' . $filename, $json . PHP_EOL, LOCK_EX) === false) {
                $errors[] = 'Не вдалося зберегти файл.';
            } else {
                redirectWithMessage('success', "Створено нову відповідь: {$filename}.");
            }
        }
        $mode = 'create';
    } elseif ($action === 'update') {
        $file = is_string($_POST['file'] ?? null) ? $_POST['file'] : '';
        $existing = loadSubmission($file);
        if ($existing === null) {
            redirectWithMessage('error', 'Запис для редагування не знайдено.');
        }

        $validation = validateSurveyInput($_POST);
        $errors = $validation['errors'];
        $formValues = $validation['answers'];

        if ($errors === []) {
            $answers = $formValues;
            $answers['submitted_at'] = is_string($existing['submitted_at'] ?? null) && $existing['submitted_at'] !== ''
                ? $existing['submitted_at']
                : (new DateTimeImmutable())->format(DATE_ATOM);
            $answers['updated_at'] = (new DateTimeImmutable())->format(DATE_ATOM);

            $json = json_encode($answers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            if (file_put_contents(__DIR__ . '/' . $file, $json . PHP_EOL, LOCK_EX) === false) {
                $errors[] = 'Не вдалося оновити файл.';
            } else {
                redirectWithMessage('success', "Відповідь {$file} оновлено.");
            }
        }

        $mode = 'edit';
        $editFile = $file;
    } else {
        redirectWithMessage('error', 'Невідома дія.');
    }
} elseif (isset($_GET['action'])) {
    $getAction = $_GET['action'];
    if ($getAction === 'create') {
        $mode = 'create';
    } elseif ($getAction === 'edit') {
        $file = is_string($_GET['file'] ?? null) ? $_GET['file'] : '';
        $existing = loadSubmission($file);
        if ($existing === null) {
            redirectWithMessage('error', 'Запис для редагування не знайдено.');
        }
        $mode = 'edit';
        $editFile = $file;
        $formValues = $existing;
    }
}

// ---- Load all saved answers for list view ----
$submissions = [];
if ($mode === 'list') {
    foreach (glob(__DIR__ . '/*.json') ?: [] as $path) {
        $file = basename($path);
        if (!isValidSubmissionFilename($file)) {
            continue;
        }
        $data = json_decode((string)file_get_contents($path), true);
        if (is_array($data)) {
            $data['_file'] = $file;
            $submissions[] = $data;
        }
    }

    usort($submissions, fn(array $a, array $b): int =>
        strcmp((string)($b['submitted_at'] ?? ''), (string)($a['submitted_at'] ?? ''))
    );
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Відповіді на анкету — Адмінка</title>
  <link rel="stylesheet" href="css/main.css?v=5">
  <style>
    .admin-toolbar {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      align-items: center;
      margin-top: 10px;
    }
    .btn {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 6px;
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      border: 1px solid var(--border-control, #ccc);
      background: var(--bg-field, #f5f5f5);
      color: var(--text-primary, #111);
    }
    .btn-primary {
      background: var(--accent, #2563eb);
      border-color: var(--accent, #2563eb);
      color: #fff;
    }
    .btn-danger {
      background: #dc2626;
      border-color: #dc2626;
      color: #fff;
    }
    .btn-sm {
      padding: 4px 8px;
      font-size: 12px;
    }
    .flash {
      max-width: var(--page-max-width);
      margin: 0 auto 12px;
      padding: 10px 14px;
      border-radius: 8px;
      font-size: 13px;
    }
    .flash-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .flash-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    .table-wrap { overflow-x: auto; }
    table.answers { border-collapse: collapse; width: 100%; font-size: 0.9rem; }
    table.answers th, table.answers td {
      border: 1px solid #ccc;
      padding: 6px 10px;
      text-align: left;
      vertical-align: top;
    }
    table.answers th { background: #eee; white-space: nowrap; position: sticky; top: 0; color: #111; }
    table.answers td { min-width: 120px; }
    .actions-cell { white-space: nowrap; min-width: 150px !important; }
    .actions-cell form { display: inline; }
    .error-list { margin: 0 0 12px 18px; color: #b91c1c; }
  </style>
</head>
<body>
  <header class="page-header">
    <h1>Відповіді на анкету</h1>
    <?php if ($mode === 'list'): ?>
      <p>Усього відповідей: <?= count($submissions) ?></p>
      <div class="admin-toolbar">
        <a class="btn btn-primary" href="admin.php?action=create">+ Додати відповідь</a>
        <a class="btn" href="index.php">Відкрити анкету</a>
      </div>
    <?php else: ?>
      <p><?= $mode === 'edit' ? 'Редагування запису: ' . e($editFile) : 'Створення нового запису' ?></p>
      <div class="admin-toolbar">
        <a class="btn" href="admin.php">← Назад до списку</a>
      </div>
    <?php endif; ?>
  </header>

  <?php if (is_array($flash) && isset($flash['text'], $flash['type'])): ?>
    <div class="flash <?= $flash['type'] === 'success' ? 'flash-success' : 'flash-error' ?>">
      <?= e((string)$flash['text']) ?>
    </div>
  <?php endif; ?>

  <main>
    <?php if ($mode === 'create' || $mode === 'edit'): ?>
      <form class="survey" action="admin.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
        <input type="hidden" name="action" value="<?= $mode === 'edit' ? 'update' : 'create' ?>">
        <?php if ($mode === 'edit'): ?>
          <input type="hidden" name="file" value="<?= e($editFile) ?>">
        <?php endif; ?>

        <?php if ($errors !== []): ?>
          <section class="survey-section">
            <ul class="error-list">
              <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endif; ?>

        <fieldset class="survey-section">
          <legend><?= $mode === 'edit' ? 'Редагування відповіді' : 'Нова відповідь' ?></legend>

          <div class="field">
            <label class="field-label" for="name"><?= e($questions['name']) ?></label>
            <input id="name" name="name" type="text" value="<?= e((string)($formValues['name'] ?? '')) ?>" required>
          </div>

          <div class="field">
            <label class="field-label" for="email"><?= e($questions['email']) ?></label>
            <input id="email" name="email" type="email" maxlength="254" value="<?= e((string)($formValues['email'] ?? '')) ?>">
          </div>

          <div class="field">
            <label class="field-label" for="age"><?= e($questions['age']) ?></label>
            <input id="age" name="age" type="number" min="13" max="100" step="1" value="<?= e((string)($formValues['age'] ?? '')) ?>" required>
          </div>

          <div class="field">
            <label class="field-label" for="hours_per_day"><?= e($questions['hours_per_day']) ?></label>
            <input id="hours_per_day" name="hours_per_day" type="number" min="0" max="12" step="0.5" value="<?= e((string)($formValues['hours_per_day'] ?? '')) ?>" required>
          </div>

          <?php foreach ($singleChoices as $field => $config): ?>
            <?php $current = $formValues[$field] ?? null; ?>
            <fieldset class="field">
              <legend class="field-label">
                <?= e($questions[$field]) ?>
                <?php if (!$config['required']): ?>
                  <span class="field-optional">необов’язково</span>
                <?php endif; ?>
              </legend>
              <div class="options">
                <?php if (!$config['required']): ?>
                  <label class="option">
                    <input type="radio" name="<?= e($field) ?>" value="" <?= ($current === null || $current === '') ? 'checked' : '' ?>>
                    <span>Не вказано</span>
                  </label>
                <?php endif; ?>
                <?php foreach ($config['options'] as $val => $label): ?>
                  <label class="option">
                    <input type="radio" name="<?= e($field) ?>" value="<?= e($val) ?>" <?= $current === $val ? 'checked' : '' ?> <?= $config['required'] ? 'required' : '' ?>>
                    <span><?= e($label) ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </fieldset>
          <?php endforeach; ?>

          <?php foreach ($multipleChoices as $field => $config): ?>
            <?php $selected = is_array($formValues[$field] ?? null) ? $formValues[$field] : []; ?>
            <fieldset class="field">
              <legend class="field-label">
                <?= e($questions[$field]) ?>
                <?php if (!$config['required']): ?>
                  <span class="field-optional">необов’язково</span>
                <?php endif; ?>
              </legend>
              <div class="options">
                <?php foreach ($config['options'] as $val => $label): ?>
                  <label class="option">
                    <input type="checkbox" name="<?= e($field) ?>[]" value="<?= e($val) ?>" <?= in_array($val, $selected, true) ? 'checked' : '' ?>>
                    <span><?= e($label) ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </fieldset>
          <?php endforeach; ?>

          <div class="field">
            <label class="field-label" for="favorite_artist">
              <?= e($questions['favorite_artist']) ?>
              <span class="field-optional">необов’язково</span>
            </label>
            <input id="favorite_artist" name="favorite_artist" type="text" value="<?= e((string)($formValues['favorite_artist'] ?? '')) ?>">
          </div>

          <div class="field">
            <label class="field-label" for="favorite_song">
              <?= e($questions['favorite_song']) ?>
              <span class="field-optional">необов’язково</span>
            </label>
            <input id="favorite_song" name="favorite_song" type="text" value="<?= e((string)($formValues['favorite_song'] ?? '')) ?>">
          </div>
        </fieldset>

        <div class="survey-actions">
          <button type="submit"><?= $mode === 'edit' ? 'Зберегти зміни' : 'Створити запис' ?></button>
        </div>
      </form>
    <?php else: ?>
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
                  <th>Дії</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($submissions as $i => $row): ?>
                  <?php $file = (string)$row['_file']; ?>
                  <tr>
                    <td><?= count($submissions) - $i ?></td>
                    <td><?= e(formatDate($row['submitted_at'] ?? null)) ?></td>
                    <?php foreach ($fieldLabels as $field => $label): ?>
                      <td><?= e(formatValue($field, $row[$field] ?? null, $singleChoices, $multipleChoices)) ?></td>
                    <?php endforeach; ?>
                    <td class="actions-cell">
                      <a class="btn btn-sm" href="admin.php?action=edit&amp;file=<?= e(urlencode($file)) ?>">Редагувати</a>
                      <form action="admin.php" method="post" onsubmit="return confirm('Видалити цю відповідь?');">
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="file" value="<?= e($file) ?>">
                        <button class="btn btn-danger btn-sm" type="submit">Видалити</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </section>
    <?php endif; ?>
  </main>
</body>
</html>
