// Contact form: submit via AJAX to the Laravel route, show the result inline.
// Without JavaScript the form still posts normally and the page reloads.
$(function () {
    var $form = $('#contactForm');
    var $status = $('#contact-status');
    var $button = $form.find('button[type=submit]');

    function show(type, text) {
        $status.removeClass('d-none alert-success alert-danger').addClass('alert-' + type).text(text);
    }

    $form.on('submit', function (e) {
        e.preventDefault();
        $button.prop('disabled', true).text('Sending...');

        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: $form.serialize(),
            headers: { Accept: 'application/json' }
        }).done(function (res) {
            show('success', res.message);
            $form.trigger('reset');
        }).fail(function (xhr) {
            var errors = xhr.responseJSON && xhr.responseJSON.errors;
            show('danger', errors ? errors[Object.keys(errors)[0]][0] : 'Sorry, your message could not be sent. Please call or email us instead.');
        }).always(function () {
            $button.prop('disabled', false).text('Send');
        });
    });
});
