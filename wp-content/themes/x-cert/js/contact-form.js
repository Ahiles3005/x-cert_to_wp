jQuery(function($) {
    var $form = $('#contact-site-form');
    var $message = $('#form-message');

    // Показываем сообщение из URL (при обычном POST)
    var params = new URLSearchParams(window.location.search);
    if (params.get('form_status') === 'success') {
        showMessage('Сообщение успешно отправлено!', 'success');
        history.replaceState(null, '', window.location.pathname);
    } else if (params.get('form_status') === 'error') {
        showMessage(decodeURIComponent(params.get('form_error') || 'Ошибка отправки'), 'error');
        history.replaceState(null, '', window.location.pathname);
    }

    $form.on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: '/send.php',
            type: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showMessage(response.message, 'success');
                    $form[0].reset();
                } else {
                    showMessage(response.message, 'error');
                }
            },
            error: function() {
                showMessage('Ошибка отправки. Попробуйте позже.', 'error');
            }
        });
    });

    function showMessage(text, type) {
        var className = type === 'success' ? 'form-message-success' : 'form-message-error';
        $message.html('<div class="' + className + '">' + text + '</div>');
        setTimeout(function() {
            $message.fadeOut(500);
        }, 5000);
    }
});
