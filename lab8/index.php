<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Анкета про музичні звички</title>
  <link rel="stylesheet" href="css/main.css?v=5">
  <link rel="stylesheet" href="css/lab7.css">
</head>
<body>
  <nav class="site-nav">
    <a href="index.php" aria-current="page">Анкета</a>
    <a href="jokes.html">Жарти</a>
    <a href="hp.html">Таблиця Harry Potter API</a>
    <a href="people.php">Студенти і викладачі</a>
    <a href="preview.php">Відповіді анкет</a>
  </nav>

  <header class="page-header">
    <h1>Анкета про музичні звички</h1>
    <p>Поля без позначки «необов’язково» потрібно заповнити.</p>
  </header>

  <main>
    <form class="survey" action="form.php" method="post">
      <fieldset class="survey-section" id="about">
        <legend>01. Про тебе</legend>

        <div class="field">
          <label class="field-label" for="name">Як до тебе звертатися?</label>
          <input id="name" name="name" type="text" autocomplete="nickname" required>
        </div>

        <div class="field">
          <label class="field-label" for="email">Твоя електронна пошта <span class="field-optional">необов’язково</span></label>
          <input id="email" name="email" type="email" autocomplete="email" maxlength="254">
        </div>

        <div class="field">
          <label class="field-label" for="age">Скільки тобі років?</label>
          <p class="field-hint" id="age-hint">Число від 13 до 100.</p>
          <input id="age" name="age" type="number" min="13" max="100" step="1" inputmode="numeric" aria-describedby="age-hint" required>
        </div>

        <fieldset class="field">
          <legend class="field-label">
            Як ти себе ідентифікуєш?
            <span class="field-optional">необов’язково</span>
          </legend>
          <div class="options">
            <label class="option">
              <input type="radio" name="gender" value="woman">
              <span>Жінка</span>
            </label>
            <label class="option">
              <input type="radio" name="gender" value="man">
              <span>Чоловік</span>
            </label>
            <label class="option">
              <input type="radio" name="gender" value="other">
              <span>Інша відповідь</span>
            </label>
            <label class="option">
              <input type="radio" name="gender" value="prefer-not">
              <span>Не хочу відповідати</span>
            </label>
          </div>
        </fieldset>

        <fieldset class="field">
          <legend class="field-label">Чим ти зараз займаєшся?</legend>
          <div class="options">
            <label class="option">
              <input type="radio" name="occupation" value="studying" required>
              <span>Навчаюся</span>
            </label>
            <label class="option">
              <input type="radio" name="occupation" value="working" required>
              <span>Працюю</span>
            </label>
            <label class="option">
              <input type="radio" name="occupation" value="both" required>
              <span>Навчаюся і працюю</span>
            </label>
            <label class="option">
              <input type="radio" name="occupation" value="other" required>
              <span>Інше</span>
            </label>
          </div>
        </fieldset>
      </fieldset>

      <fieldset class="survey-section" id="listening">
        <legend>02. Звички слухання</legend>

        <fieldset class="field">
          <legend class="field-label">Як часто ти слухаєш музику?</legend>
          <div class="options">
            <label class="option">
              <input type="radio" name="listen_frequency" value="daily" required>
              <span>Щодня</span>
            </label>
            <label class="option">
              <input type="radio" name="listen_frequency" value="several-times-a-week" required>
              <span>Кілька разів на тиждень</span>
            </label>
            <label class="option">
              <input type="radio" name="listen_frequency" value="sometimes" required>
              <span>Час від часу</span>
            </label>
            <label class="option">
              <input type="radio" name="listen_frequency" value="rarely" required>
              <span>Рідко</span>
            </label>
          </div>
        </fieldset>

        <div class="field">
          <label class="field-label" for="hours-per-day">Скільки годин на день ти зазвичай слухаєш музику?</label>
          <p class="field-hint" id="hours-hint">Від 0 до 12 годин.</p>
          <input id="hours-per-day" name="hours_per_day" type="number" min="0" max="12" step="0.5" inputmode="decimal" aria-describedby="hours-hint" required>
        </div>

        <fieldset class="field">
          <legend class="field-label">Коли ти зазвичай слухаєш музику?</legend>
          <p class="field-hint">Можна обрати кілька варіантів.</p>
          <div class="options">
            <label class="option">
              <input type="checkbox" name="listen_times[]" value="morning">
              <span>Вранці</span>
            </label>
            <label class="option">
              <input type="checkbox" name="listen_times[]" value="afternoon">
              <span>Вдень</span>
            </label>
            <label class="option">
              <input type="checkbox" name="listen_times[]" value="evening">
              <span>Увечері</span>
            </label>
            <label class="option">
              <input type="checkbox" name="listen_times[]" value="night">
              <span>Уночі</span>
            </label>
            <label class="option">
              <input type="checkbox" name="listen_times[]" value="all-day">
              <span>Протягом усього дня</span>
            </label>
          </div>
        </fieldset>

        <fieldset class="field">
          <legend class="field-label">Чи слухаєш ти музику під час навчання?</legend>
          <div class="options">
            <label class="option">
              <input type="radio" name="while_studying" value="yes" required>
              <span>Так</span>
            </label>
            <label class="option">
              <input type="radio" name="while_studying" value="no" required>
              <span>Ні</span>
            </label>
            <label class="option">
              <input type="radio" name="while_studying" value="sometimes" required>
              <span>Іноді</span>
            </label>
          </div>
        </fieldset>

        <fieldset class="field">
          <legend class="field-label">
            Чи слухаєш ти музику в дорозі?
            <span class="field-optional">необов’язково</span>
          </legend>
          <div class="options">
            <label class="option">
              <input type="radio" name="while_commuting" value="yes">
              <span>Так</span>
            </label>
            <label class="option">
              <input type="radio" name="while_commuting" value="no">
              <span>Ні</span>
            </label>
            <label class="option">
              <input type="radio" name="while_commuting" value="sometimes">
              <span>Іноді</span>
            </label>
          </div>
        </fieldset>
      </fieldset>

      <fieldset class="survey-section" id="preferences">
        <legend>03. Музичні вподобання</legend>

        <fieldset class="field">
          <legend class="field-label">Які музичні жанри тобі подобаються?</legend>
          <p class="field-hint">Можна обрати кілька варіантів.</p>
          <div class="options">
            <label class="option">
              <input type="checkbox" name="genres[]" value="pop">
              <span>Поп</span>
            </label>
            <label class="option">
              <input type="checkbox" name="genres[]" value="rock">
              <span>Рок</span>
            </label>
            <label class="option">
              <input type="checkbox" name="genres[]" value="hip-hop">
              <span>Хіп-хоп / реп</span>
            </label>
            <label class="option">
              <input type="checkbox" name="genres[]" value="electronic">
              <span>Електронна музика</span>
            </label>
            <label class="option">
              <input type="checkbox" name="genres[]" value="jazz">
              <span>Джаз</span>
            </label>
            <label class="option">
              <input type="checkbox" name="genres[]" value="classical">
              <span>Класична музика</span>
            </label>
            <label class="option">
              <input type="checkbox" name="genres[]" value="metal">
              <span>Метал</span>
            </label>
            <label class="option">
              <input type="checkbox" name="genres[]" value="indie">
              <span>Інді</span>
            </label>
            <label class="option">
              <input type="checkbox" name="genres[]" value="rnb">
              <span>R&amp;B / соул</span>
            </label>
            <label class="option">
              <input type="checkbox" name="genres[]" value="other">
              <span>Інше</span>
            </label>
          </div>
        </fieldset>

        <div class="field">
          <label class="field-label" for="favorite-artist">
            Хто твій улюблений виконавець або гурт?
            <span class="field-optional">необов’язково</span>
          </label>
          <input id="favorite-artist" name="favorite_artist" type="text">
        </div>

        <div class="field">
          <label class="field-label" for="favorite-song">
            Яка твоя улюблена пісня?
            <span class="field-optional">необов’язково</span>
          </label>
          <input id="favorite-song" name="favorite_song" type="text">
        </div>

        <fieldset class="field">
          <legend class="field-label">Якою мовою ти найчастіше слухаєш музику?</legend>
          <div class="options">
            <label class="option">
              <input type="radio" name="music_language" value="ukrainian" required>
              <span>Українською</span>
            </label>
            <label class="option">
              <input type="radio" name="music_language" value="english" required>
              <span>Англійською</span>
            </label>
            <label class="option">
              <input type="radio" name="music_language" value="japanese" required>
              <span>Японською</span>
            </label>
            <label class="option">
              <input type="radio" name="music_language" value="korean" required>
              <span>Корейською</span>
            </label>
            <label class="option">
              <input type="radio" name="music_language" value="other" required>
              <span>Іншою мовою</span>
            </label>
            <label class="option">
              <input type="radio" name="music_language" value="no-preference" required>
              <span>Немає переваг</span>
            </label>
          </div>
        </fieldset>

        <fieldset class="field">
          <legend class="field-label">
            Де ти знаходиш нову музику?
            <span class="field-optional">необов’язково</span>
          </legend>
          <p class="field-hint">Можна обрати кілька варіантів.</p>
          <div class="options">
            <label class="option">
              <input type="checkbox" name="discovery[]" value="recommendations">
              <span>Рекомендації музичних сервісів</span>
            </label>
            <label class="option">
              <input type="checkbox" name="discovery[]" value="youtube">
              <span>YouTube</span>
            </label>
            <label class="option">
              <input type="checkbox" name="discovery[]" value="social">
              <span>TikTok / Instagram</span>
            </label>
            <label class="option">
              <input type="checkbox" name="discovery[]" value="friends">
              <span>Друзі</span>
            </label>
            <label class="option">
              <input type="checkbox" name="discovery[]" value="radio">
              <span>Радіо</span>
            </label>
            <label class="option">
              <input type="checkbox" name="discovery[]" value="other">
              <span>Інше</span>
            </label>
          </div>
        </fieldset>
      </fieldset>

      <fieldset class="survey-section" id="how-you-listen">
        <legend>04. Як ти слухаєш</legend>

        <fieldset class="field">
          <legend class="field-label">Якою платформою ти користуєшся найчастіше?</legend>
          <div class="options">
            <label class="option">
              <input type="radio" name="platform" value="spotify" required>
              <span>Spotify</span>
            </label>
            <label class="option">
              <input type="radio" name="platform" value="apple-music" required>
              <span>Apple Music</span>
            </label>
            <label class="option">
              <input type="radio" name="platform" value="youtube-music" required>
              <span>YouTube Music</span>
            </label>
            <label class="option">
              <input type="radio" name="platform" value="soundcloud" required>
              <span>SoundCloud</span>
            </label>
            <label class="option">
              <input type="radio" name="platform" value="youtube" required>
              <span>YouTube</span>
            </label>
            <label class="option">
              <input type="radio" name="platform" value="other" required>
              <span>Інша</span>
            </label>
          </div>
        </fieldset>

        <fieldset class="field">
          <legend class="field-label">На яких пристроях ти слухаєш музику?</legend>
          <p class="field-hint">Можна обрати кілька варіантів.</p>
          <div class="options">
            <label class="option">
              <input type="checkbox" name="devices[]" value="smartphone">
              <span>Смартфон</span>
            </label>
            <label class="option">
              <input type="checkbox" name="devices[]" value="computer">
              <span>Ноутбук / комп’ютер</span>
            </label>
            <label class="option">
              <input type="checkbox" name="devices[]" value="tablet">
              <span>Планшет</span>
            </label>
            <label class="option">
              <input type="checkbox" name="devices[]" value="smart-speaker">
              <span>Розумна колонка</span>
            </label>
            <label class="option">
              <input type="checkbox" name="devices[]" value="other">
              <span>Інший пристрій</span>
            </label>
          </div>
        </fieldset>

        <fieldset class="field">
          <legend class="field-label">Що ти найчастіше використовуєш для прослуховування?</legend>
          <div class="options">
            <label class="option">
              <input type="radio" name="listening_gear" value="in-ear" required>
              <span>Внутрішньоканальні навушники</span>
            </label>
            <label class="option">
              <input type="radio" name="listening_gear" value="over-ear" required>
              <span>Повнорозмірні навушники</span>
            </label>
            <label class="option">
              <input type="radio" name="listening_gear" value="earbuds" required>
              <span>Вкладиші</span>
            </label>
            <label class="option">
              <input type="radio" name="listening_gear" value="speakers" required>
              <span>Колонки</span>
            </label>
            <label class="option">
              <input type="radio" name="listening_gear" value="other" required>
              <span>Інше</span>
            </label>
          </div>
        </fieldset>

        <fieldset class="field">
          <legend class="field-label">
            Чи маєш ти платну підписку на музичний сервіс?
            <span class="field-optional">необов’язково</span>
          </legend>
          <div class="options">
            <label class="option">
              <input type="radio" name="paid_subscription" value="yes">
              <span>Так</span>
            </label>
            <label class="option">
              <input type="radio" name="paid_subscription" value="no">
              <span>Ні</span>
            </label>
            <label class="option">
              <input type="radio" name="paid_subscription" value="used-to">
              <span>Раніше була</span>
            </label>
          </div>
        </fieldset>
      </fieldset>

      <div id="form-result" class="form-result" role="status" aria-live="polite" hidden></div>

      <div class="survey-actions">
        <button type="submit">Надіслати відповіді</button>
      </div>
    </form>
  </main>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="js/survey-ajax.js"></script>
</body>
</html>
