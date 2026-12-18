// ЛР7, завдання 2: завантаження текстового файлу з жартами
// за допомогою об'єкта XMLHttpRequest і виведення випадкового жарту.
// У файлі jokes.txt один жарт записано в одному рядку.

var jokeElement = document.getElementById("joke");
var infoElement = document.getElementById("joke-info");
var nextButton = document.getElementById("next-joke");

var jokes = [];        // масив жартів після завантаження файлу
var lastIndex = -1;    // номер попереднього жарту, щоб не показати його двічі поспіль

function showRandomJoke() {
  if (jokes.length === 0) {
    jokeElement.textContent = "Файл з жартами порожній.";
    return;
  }

  var index = Math.floor(Math.random() * jokes.length);
  if (jokes.length > 1) {
    while (index === lastIndex) {
      index = Math.floor(Math.random() * jokes.length);
    }
  }
  lastIndex = index;

  jokeElement.textContent = jokes[index];
  infoElement.textContent = "Жарт " + (index + 1) + " з " + jokes.length;
}

function loadJokes() {
  // створюємо запит до сервера
  var xhttp = new XMLHttpRequest();

  xhttp.onreadystatechange = function () {
    // readyState 4: відповідь отримано повністю
    if (this.readyState !== 4) {
      return;
    }

    if (this.status === 200) {
      // ділимо текст на рядки і прибираємо порожні
      jokes = this.responseText
        .split(/\r?\n/)
        .map(function (line) { return line.trim(); })
        .filter(function (line) { return line.length > 0; });

      showRandomJoke();
      nextButton.disabled = false;
    } else {
      jokeElement.textContent = "Не вдалося завантажити жарти (код " + this.status + ").";
    }
  };

  xhttp.open("GET", "jokes.txt", true);   // true: асинхронний запит
  xhttp.send();
}

nextButton.disabled = true;
nextButton.addEventListener("click", showRandomJoke);

loadJokes();
