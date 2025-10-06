$(document).on("ajaxSend", function () {
    $("#loading").show();
}).on("ajaxError", function (event, request) {
    if (request.status === 401) {
        bootbox.dialog({
            title: '<i class="text-warning fa fa-triangle-exclamation"></i> Aviso',
            animate: false,
            closeButton: false,
            size: 'small',
            centerVertical: true,
            message: 'Sua sessão expirou!<br>Clique no botão abaixo e conecte-se novamente para retornar a esta página.',
            onShow: e => {
                const modalFooter = e.currentTarget.querySelector('.modal-footer');
                modalFooter.style.justifyContent = 'center';
            },
            buttons: {
                confirm: {
                    label: 'Ir para a tela de login', className: 'btn-default', callback: e => {
                        e.currentTarget.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span>\n' + '  <span role="status">Carregando tela de login...</span>\n';
                        e.currentTarget.disabled = true;
                        window.location.reload();
                        return false;
                    }
                }
            }
        });
    }
}).on("ajaxComplete", function () {
    $("#loading").hide();
});
