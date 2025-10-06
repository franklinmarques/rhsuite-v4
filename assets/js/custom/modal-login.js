let guardedAjaxRequest;

$('#modal_login form').on('submit', function (e) {
    e.preventDefault();
    const modalLogin = new bootstrap.Modal('#modal_login');
    $.ajax({
        url: 'login/restaurar', type: 'POST', dataType: 'json', data: $(this).serialize(), beforeSend: function () {
            $('#modal_login .btn').prop('disabled', true);
        }, success: function () {
            modalLogin.hide();
            $.ajax(guardedAjaxRequest);
            guardedAjaxRequest = null;
        }, complete: function () {
            $('#modal_login .btn').prop('disabled', false);
        },
    });
});

window.modalEdit = (form, url, data = {}) => {
    return new Promise((resolve, reject) => {
        $.ajax({
            url: url, type: 'GET', dataType: 'json', data: data, beforeSend: () => {
            }, success: (data, textStatus, jqXHR) => {
                resolve(data, textStatus, jqXHR);
                fillForm(form, data);
            }, error: (jqXHR, textStatus, errorThrown) => {
                reject(jqXHR, textStatus, errorThrown);
                ajaxError(jqXHR, textStatus, errorThrown);
            }
        })
    });
};
