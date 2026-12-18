// ЛР7, завдання 3: надсилання анкети з ЛР6 за допомогою jQuery ($.ajax).
// Сторінка не перезавантажується: дані йдуть на form.php у фоновому режимі,
// а відповідь сервера (JSON) виводиться в блок #form-result.

$(function () {
  var $form = $("form.survey");
  var $result = $("#form-result");
  var $button = $form.find('button[type="submit"]');

  function showMessage(type, title, items) {
    $result
      .removeClass("form-result--ok form-result--error")
      .addClass(type === "ok" ? "form-result--ok" : "form-result--error")
      .empty()
      .append($("<h2>").text(title));

    if (items && items.length > 0) {
      var $list = $("<ul>");
      $.each(items, function (index, text) {
        // .text() виводить рядок як текст, а не як HTML
        $list.append($("<li>").text(text));
      });
      $result.append($list);
    }

    $result.prop("hidden", false);
    $result[0].scrollIntoView({ behavior: "smooth", block: "center" });
  }

  $form.on("submit", function (event) {
    // Скасовуємо звичайне надсилання форми (з перезавантаженням сторінки)
    event.preventDefault();

    $button.prop("disabled", true).text("Надсилання…");

    $.ajax({
      url: $form.attr("action"),   // form.php
      method: "POST",
      data: $form.serialize(),     // name=...&age=...&genres[]=pop&genres[]=rock
      dataType: "json"
    })
      .done(function (response) {
        showMessage("ok", "Дякуємо, " + response.name + "!", [
          "Відповіді збережено у файл " + response.filename + "."
        ]);
        $form[0].reset();
      })
      .fail(function (xhr) {
        // Код 422: сервер не прийняв дані і повернув список помилок
        if (xhr.responseJSON && xhr.responseJSON.errors) {
          showMessage("error", "Перевірте відповіді", xhr.responseJSON.errors);
        } else {
          showMessage("error", "Помилка з’єднання з сервером", [
            "Код відповіді: " + xhr.status + ". Спробуйте ще раз."
          ]);
        }
      })
      .always(function () {
        $button.prop("disabled", false).text("Надіслати відповіді");
      });
  });
});
