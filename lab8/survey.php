<?php
declare(strict_types=1);

const SUBMISSION_FILENAME_PATTERN = '/^\d{4}-\d{2}-\d{2}-\d{2}[-:]\d{2}([-:]\d{2})?\.json$/';

function getSurveySchema(): array
{
    $yesNoSometimes = ['yes' => 'Так', 'no' => 'Ні', 'sometimes' => 'Іноді'];

    return [
        'questions' => [
            'name' => 'Як до тебе звертатися?',
            'email' => 'Твоя електронна пошта',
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
        ],
        'shortLabels' => [
            'name' => 'Ім’я',
            'email' => 'Пошта',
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
        ],
        'singleChoices' => [
            'gender' => [
                'required' => false,
                'options' => ['woman' => 'Жінка', 'man' => 'Чоловік', 'other' => 'Інша відповідь', 'prefer-not' => 'Не хоче відповідати'],
            ],
            'occupation' => [
                'required' => true,
                'options' => ['studying' => 'Навчається', 'working' => 'Працює', 'both' => 'Навчається і працює', 'other' => 'Інше'],
            ],
            'listen_frequency' => [
                'required' => true,
                'options' => ['daily' => 'Щодня', 'several-times-a-week' => 'Кілька разів на тиждень', 'sometimes' => 'Час від часу', 'rarely' => 'Рідко'],
            ],
            'while_studying' => [
                'required' => true,
                'options' => $yesNoSometimes,
            ],
            'while_commuting' => [
                'required' => false,
                'options' => $yesNoSometimes,
            ],
            'music_language' => [
                'required' => true,
                'options' => ['ukrainian' => 'Українська', 'english' => 'Англійська', 'japanese' => 'Японська', 'korean' => 'Корейська', 'other' => 'Інша', 'no-preference' => 'Немає переваг'],
            ],
            'platform' => [
                'required' => true,
                'options' => ['spotify' => 'Spotify', 'apple-music' => 'Apple Music', 'youtube-music' => 'YouTube Music', 'soundcloud' => 'SoundCloud', 'youtube' => 'YouTube', 'other' => 'Інша'],
            ],
            'listening_gear' => [
                'required' => true,
                'options' => ['in-ear' => 'Внутрішньоканальні навушники', 'over-ear' => 'Повнорозмірні навушники', 'earbuds' => 'Вкладиші', 'speakers' => 'Колонки', 'other' => 'Інше'],
            ],
            'paid_subscription' => [
                'required' => false,
                'options' => ['yes' => 'Так', 'no' => 'Ні', 'used-to' => 'Раніше була'],
            ],
        ],
        'multipleChoices' => [
            'listen_times' => [
                'required' => true,
                'options' => ['morning' => 'Вранці', 'afternoon' => 'Вдень', 'evening' => 'Увечері', 'night' => 'Уночі', 'all-day' => 'Протягом усього дня'],
            ],
            'genres' => [
                'required' => true,
                'options' => ['pop' => 'Поп', 'rock' => 'Рок', 'hip-hop' => 'Хіп-хоп / реп', 'electronic' => 'Електронна музика', 'jazz' => 'Джаз', 'classical' => 'Класична музика', 'metal' => 'Метал', 'indie' => 'Інді', 'rnb' => 'R&B / соул', 'other' => 'Інше'],
            ],
            'discovery' => [
                'required' => false,
                'options' => ['recommendations' => 'Рекомендації сервісів', 'youtube' => 'YouTube', 'social' => 'TikTok / Instagram', 'friends' => 'Друзі', 'radio' => 'Радіо', 'other' => 'Інше'],
            ],
            'devices' => [
                'required' => true,
                'options' => ['smartphone' => 'Смартфон', 'computer' => 'Ноутбук / комп’ютер', 'tablet' => 'Планшет', 'smart-speaker' => 'Розумна колонка', 'other' => 'Інший пристрій'],
            ],
        ],
    ];
}

function cleanText(mixed $value): string
{
    return is_string($value) ? trim($value) : '';
}

function isValidSubmissionFilename(string $file): bool
{
    return $file !== '' && basename($file) === $file && preg_match(SUBMISSION_FILENAME_PATTERN, $file) === 1;
}

function validateSurveyInput(array $input): array
{
    $schema = getSurveySchema();
    $questions = $schema['questions'];
    $errors = [];
    $answers = [];

    $name = cleanText($input['name'] ?? '');
    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Вкажіть ім’я (від 1 до 100 символів).';
        $answers['name'] = $name;
    } else {
        $answers['name'] = $name;
    }

    // ЛР8: необов'язкове поле пошти (потрібне для json.php)
    $email = cleanText($input['email'] ?? '');
    if ($email === '') {
        $answers['email'] = null;
    } elseif (mb_strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Вкажіть коректну адресу електронної пошти або залиште поле порожнім.';
        $answers['email'] = $email;
    } else {
        $answers['email'] = $email;
    }

    $ageRaw = cleanText($input['age'] ?? '');
    $age = filter_var($ageRaw, FILTER_VALIDATE_INT);
    if ($age === false || $age < 13 || $age > 100) {
        $errors[] = 'Вік має бути цілим числом від 13 до 100.';
        $answers['age'] = $ageRaw;
    } else {
        $answers['age'] = $age;
    }

    foreach ($schema['singleChoices'] as $field => $config) {
        $label = $questions[$field];
        $allowed = array_keys($config['options']);
        $raw = $input[$field] ?? null;

        if ($raw === null || $raw === '') {
            if ($config['required']) {
                $errors[] = "Оберіть відповідь для поля: «{$label}».";
            }
            $answers[$field] = null;
            continue;
        }

        if (!is_string($raw) || !in_array($raw, $allowed, true)) {
            $errors[] = "Некоректна відповідь для поля: «{$label}».";
            $answers[$field] = null;
            continue;
        }

        $answers[$field] = $raw;
    }

    $hoursRaw = cleanText($input['hours_per_day'] ?? '');
    $hours = is_numeric($hoursRaw) ? (float)$hoursRaw : -1.0;
    if ($hoursRaw === '' || !is_finite($hours) || $hours < 0 || $hours > 12 || fmod($hours * 2, 1.0) !== 0.0) {
        $errors[] = 'Кількість годин має бути від 0 до 12 з кроком 0,5.';
        $answers['hours_per_day'] = $hoursRaw;
    } else {
        $answers['hours_per_day'] = $hours;
    }

    foreach ($schema['multipleChoices'] as $field => $config) {
        $label = $questions[$field];
        $allowed = array_keys($config['options']);
        $submitted = $input[$field] ?? [];

        if (!is_array($submitted)) {
            $errors[] = "Некоректна відповідь для поля: «{$label}».";
            $answers[$field] = [];
            continue;
        }

        $values = [];
        foreach ($submitted as $value) {
            if (!is_string($value) || !in_array($value, $allowed, true)) {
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
        $label = $questions[$field];
        $raw = $input[$field] ?? '';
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

    return ['errors' => $errors, 'answers' => $answers];
}
