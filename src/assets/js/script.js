function showMessage(type, text) {
  const msg = $('#message');
  msg.attr('class', 'message ' + type);
  msg.text(text);
  msg.css('display', 'block');
}
function subscribe() {
  const url   = $('input[name=url]').val().trim();
  const email = $('input[name=email]').val().trim();
  const btn   = $('#btn');

  if (!url || !email) {
    showMessage('error', 'Заповніть всі поля');
    return;
  }

  btn.disabled = true;
  btn.textContent = 'Відправляємо...';

  $.ajax({
    url: '/subscribe.php',
    method: 'POST',
    contentType: 'application/json',
    data: JSON.stringify({ url, email }),
    success: function(data) {
      showMessage(data.type, data.text);
    },
    error: function(data) {
      showMessage('error', 'Помилка сервера, спробуйте пізніше');
    },
    complete: function() {
      btn.disabled = false;
      btn.textContent = 'Підписатись';
    }
  });
}