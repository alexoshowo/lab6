// ЛР7, бонусне завдання: динамічна таблиця з даними Harry Potter API.
// jQuery отримує список персонажів з https://hp-api.onrender.com/api/characters,
// кнопка «Оновити дані» робить новий запит і показує інші 10 персонажів,
// кнопки сортування впорядковують таблицю за іменем (name) або за гуртожитком (house).

$(function () {
  var API_URL = "https://hp-api.onrender.com/api/characters";
  var ROWS_COUNT = 10;

  // Назви видів українською; невідомі значення виводяться як є
  var SPECIES = {
    "human": "людина",
    "half-giant": "напіввелетень",
    "werewolf": "перевертень",
    "ghost": "привид",
    "house-elf": "ельф-домовик",
    "goblin": "ґоблін",
    "centaur": "кентавр",
    "cat": "кіт",
    "owl": "сова"
  };

  // Кольори гуртожитків для позначки в таблиці
  var HOUSE_COLORS = {
    "Gryffindor": "#ae0001",
    "Slytherin": "#2a623d",
    "Hufflepuff": "#ecb939",
    "Ravenclaw": "#222f5b"
  };

  var rows = [];                       // поточні дані таблиці
  var sortState = { key: null, ascending: true };

  var $body = $("#table-body");
  var $status = $("#status");
  var $refresh = $("#refresh");

  // Перетворює один запис API на рядок таблиці
  function toRow(character) {
    var role = "—";
    if (character.hogwartsStudent) {
      role = "студент";
    } else if (character.hogwartsStaff) {
      role = "працівник школи";
    }

    return {
      name: character.name,
      house: character.house,
      species: SPECIES[character.species] || character.species || "—",
      role: role,
      actor: character.actor || "—"
    };
  }

  // Випадкові count елементів масиву (перемішування Фішера — Єйтса)
  function pickRandom(list, count) {
    var copy = list.slice();
    for (var i = copy.length - 1; i > 0; i--) {
      var j = Math.floor(Math.random() * (i + 1));
      var temp = copy[i];
      copy[i] = copy[j];
      copy[j] = temp;
    }
    return copy.slice(0, count);
  }

  function render() {
    $body.empty();

    $.each(rows, function (index, row) {
      var $swatch = $("<span>").addClass("swatch").css("background-color", HOUSE_COLORS[row.house] || "");

      $("<tr>")
        .append($("<td>").text(index + 1))
        .append($("<td>").text(row.name))
        .append($("<td>").append($swatch).append(document.createTextNode(row.house)))
        .append($("<td>").addClass("secondary").text(row.species))
        .append($("<td>").addClass("secondary").text(row.role))
        .append($("<td>").addClass("secondary").text(row.actor))
        .appendTo($body);
    });

    // Позначка напрямку сортування на активній кнопці
    $(".sort-button").each(function () {
      var $button = $(this);
      var base = $button.data("sort") === "name" ? "Сортувати за іменем" : "Сортувати за гуртожитком";
      if ($button.data("sort") === sortState.key) {
        $button.addClass("is-active").text(base + (sortState.ascending ? " ↑" : " ↓"));
      } else {
        $button.removeClass("is-active").text(base);
      }
    });
  }

  function compareRows(a, b) {
    if (sortState.key === "name") {
      return a.name.localeCompare(b.name, "en");
    }
    // за гуртожитком, а в межах одного гуртожитку — за іменем
    return a.house.localeCompare(b.house, "en") || a.name.localeCompare(b.name, "en");
  }

  function sortRows() {
    if (sortState.key === null) {
      return;
    }
    rows.sort(function (a, b) {
      var result = compareRows(a, b);
      return sortState.ascending ? result : -result;
    });
  }

  function loadData() {
    $refresh.prop("disabled", true);
    $status.text("Завантаження…");

    $.ajax({
      url: API_URL,
      method: "GET",
      dataType: "json",
      timeout: 30000            // безкоштовний хостинг API може відповідати повільно
    })
      .done(function (data) {
        // лише персонажі, для яких указано гуртожиток
        var withHouse = $.grep(data, function (character) {
          return character.house !== "";
        });
        rows = $.map(pickRandom(withHouse, ROWS_COUNT), toRow);
        sortRows();          // нові дані сортуються за обраним раніше полем
        render();
        $status.text("Отримано записів: " + data.length + " (з гуртожитком: " + withHouse.length +
          "), показано " + rows.length + ". Оновлено о " + new Date().toLocaleTimeString("uk-UA"));
      })
      .fail(function (xhr, textStatus) {
        var message = textStatus === "timeout"
          ? "Сервер API не відповів за 30 секунд. Спробуйте ще раз."
          : "Не вдалося отримати дані (код " + xhr.status + ").";
        $status.text(message);
      })
      .always(function () {
        $refresh.prop("disabled", false);
      });
  }

  $refresh.on("click", loadData);

  $(".sort-button").on("click", function () {
    var key = $(this).data("sort");
    // Повторне натискання на ту саму кнопку змінює напрямок сортування
    sortState.ascending = sortState.key === key ? !sortState.ascending : true;
    sortState.key = key;
    sortRows();
    render();
  });

  loadData();
});
