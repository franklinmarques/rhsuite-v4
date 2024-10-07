// SIDEBAR

let sidebar = localStorage.getItem('rhsuite_sidebar');
if (sidebar === null) {
    sidebar = $('#sidebar').hasClass('hide-left-bar') ? 'hidden' : 'visible';
    localStorage.setItem('rhsuite_sidebar', sidebar);
}
if (sidebar === 'hidden') {
    $('#sidebar').addClass('hide-left-bar');
    $('#main-content').addClass('merge-left');
}

$('.sidebar-toggle-box:has(.fa-bars)').on('click', () => {
    const sidebarToggle = localStorage.getItem('rhsuite_sidebar');
    $('#sidebar').toggleClass('hide-left-bar');
    $('#main-content').toggleClass('merge-left');
    localStorage.setItem('rhsuite_sidebar', sidebarToggle === 'visible' ? 'hidden' : 'visible');
});

$('ul.sidebar-menu li.sub-menu > a').on('click', (e) => {
    const target = $(e.currentTarget);
    const sub = target[0].nextElementSibling;
    if (target.hasClass('active')) {
        target.removeClass('active');
        sub.style.maxHeight = 0;
    } else {
        $('ul.sidebar-menu li.sub-menu a.active').trigger('click');
        target.addClass('active');
        sub.style.maxHeight = sub.scrollHeight + 'px';
    }
});

$('ul.sidebar-menu li.sub-menu a:not(.active) + ul.sub').prop('style', 'max-height: 0;');
const ulSub = $('ul.sidebar-menu li.sub-menu a.active + ul.sub');
if ((ulSub).length > 0) {
    ulSub.prop('style', 'max-height: ' + ulSub[0].scrollHeight + 'px;');
}

$('#main-content').on('click', () => {
    const sidebar = $('#sidebar');
    if (sidebar.hasClass('hide-left-bar') && sidebar.css('margin-left') === '0px') {
        $('.sidebar-toggle-box:has(.fa-bars)').trigger('click');
    }
});

// PASSWORD INPUT VIEWER

$('.input-group:has(input.password) button').on('click', function () {
    const input = $(this).parents('.input-group').find('input')[0];
    if (input.type === 'password') {
        input.type = 'text';
        this.innerHTML = '<i class="fa fa-eye-slash">';
    } else {
        input.type = 'password';
        this.innerHTML = '<i class="fa fa-eye">';
    }
});

$('.input-group:has(input.new-password) button').on('click', function () {
    const input = $(this).parents('.input-group').find('input')[0];
    if (input.className.includes('new-password')) {
        input.className = 'form-control';
        this.innerHTML = '<i class="fa fa-eye-slash">';
    } else {
        input.className = 'form-control new-password';
        this.innerHTML = '<i class="fa fa-eye">';
    }
});

// SCROLL BUTTON

const btnScroll = document.getElementById('btnScroll');
const btnScrollArea = btnScroll.parentElement;

btnScroll.addEventListener('click', () => {
    $('html, body').animate({
        scrollTop: 0,
    }, 550)
});

$(window).on('scroll', () => {
    if ($(this).scrollTop() < 80) {
        $(btnScrollArea).fadeOut();
    } else {
        $(btnScrollArea).fadeIn();
    }
});

if (document.documentElement.scrollTop < 80) {
    $(btnScrollArea).hide();
} else {
    $(btnScrollArea).show();
}

// AJAX OPERATIONS

let guardedAjaxRequest;

$(document).on("ajaxSend", function () {
    $("#loading").show();
}).on("ajaxComplete", function () {
    $("#loading").hide();
});

window.confirmDeletion = (message, callback) => {
    bootbox.dialog({
        closeButton: false,
        centerVertical: true,
        animate: false,
        backdrop: true,
        title: 'Exclusão de registro',
        message: message,
        buttons: {
            cancel: {
                label: 'Não', className: 'btn-secondary'
            }, confirm: {
                label: 'Sim', className: 'btn-danger', callback: callback
            }
        }
    });
};

window.clearErrors = (form) => {
    $(form).find('input, select, textarea').removeClass('is-invalid');
    $(form).find('div.invalid-feedback').hide().html('');
};

window.fillForm = (form, json) => {
    $.each(json, (key, value) => {
        const input = $(form).find('[name="' + key + '"]');
        if (input.length === 0) {
            return;
        }
        if (input.is(':radio')) {
            $(form).find('[name="' + key + '"][value="' + value + '"]').prop('checked', true);
        } else if (input.is(':checkbox')) {
            if (typeof value === 'boolean') {
                value = value ? 1 : 0;
            }
            input.prop('checked', input.val() === value.toString());
        } else if (typeof value === 'object' && value?.date !== undefined) {
            if (input[0]._flatpickr !== undefined) {
                input[0]._flatpickr.setDate(value.date);
            } else {
                input.val(new Date(value.date).toLocaleString('en-GB').replace(',', ''));
            }
        } else {
            input.val(value === null ? '' : value.toString());
        }
    });
}

window.showErrors = (form, event) => {
    if (event.status === 400) {
        toastDanger(event.responseJSON)
        // bootbox.alert(event.responseJSON);
    } else if (event.status === 422) {
        Object.entries(event.responseJSON).forEach(([field, message]) => {
            let param = $(form).find('[name="' + message.replace('.', '').match(/[a-z0-9_]*$/) + '"]');
            if (param.length > 0) {
                const paramId = $(param).prop('id');
                const paramLabel = $(form).find('label[for="' + paramId + '"]');
                message = message.replace(/[a-z0-9_]*.$/, '"' + $(paramLabel).text() + '".');
            }
            const input = $(form).find('[name="' + field + '"]').addClass('is-invalid');
            if (input.has('.flatpickr')) {
                $(input).next('input.input').addClass('is-invalid');
            } else {
                $(input).addClass('is-invalid');
            }
            const id = $(form).find('[name="' + field + '"]').prop('id');
            const label = $(form).find('label[for="' + id + '"]');
            $(label).parent().find('div.invalid-feedback').show().text(message.replace(field, '').replace('O campo', 'Este campo').replace(' *', ''));
        });
    }
};

window.ajaxError = (event, jqxhr, settings) => {
    if (jqxhr.status === 401) {
        bootbox.dialog({
            title: 'Sua sessão expirou!',
            closeButton: false,
            message: '<div class="mb-3 row">\n' + '                        <label for="inputEmail" class="col-sm-2 col-form-label d-flex justify-content-end">E-mail</label>\n' + '                        <div class="col-sm-10">\n' + '                            <input type="email" class="form-control" id="inputEmail" name="email" value="">\n' + '                            <div class="invalid-feedback"></div>\n' + '                        </div>\n' + '                    </div>\n' + '                    <div class="mb-3 row">\n' + '                        <label for="inputPassword" class="col-sm-2 col-form-label d-flex justify-content-end">Senha</label>\n' + '                        <div class="col-sm-10">\n' + '                            <input type="password" name="password" class="form-control" id="inputPassword">\n' + '                            <div class="invalid-feedback"></div>\n' + '                        </div>\n' + '                    </div>',
            buttons: {
                cancel: {
                    label: 'Desconectar', className: 'btn-secondary', callback: function () {
                        window.location = 'home/desconectar';
                    }
                }, confirm: {
                    label: 'Restaurar sessão e prosseguir', className: 'btn-success', callback: function () {

                    }
                }
            }
        });
        guardedAjaxRequest = settings;
    } else if ([400, 404].includes(jqxhr.status)) {
        let msg = jqxhr.responseJSON?.message;
        if (msg === null || msg === undefined) {
            msg = (jqxhr.status === 400 ? 'Recurso inválido ou expirado.' : 'Registro removido ou inválido.') + '<br>Por favor, atualize a página.';
        }
        const callback = jqxhr.responseJSON?.callback;
        const buttons = {
            confirm: {
                label: 'Atualizar', className: 'btn-primary', visible: false, callback: () => {
                    const fn = new Function(callback);
                    fn();
                }
            }, cancel: {
                label: 'Fechar', className: 'btn-secondary'
            }
        };
        if (callback === null || callback === undefined) {
            delete buttons.confirm;
        }
        bootbox.dialog({
            title: jqxhr.status + ' - ' + jqxhr.statusText,
            size: 'small',
            animate: false,
            backdrop: true,
            centerVertical: true,
            message: msg,
            buttons: buttons
        });
    } else if (jqxhr.status === 500) {
        bootbox.alert('Erro interno do servidor.')
    }
};

// MODAL LOGIN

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
            url: url, type: 'GET', dataType: 'json', data: data, beforeSend: (jqXHR, settings) => {
            }, success: (data, textStatus, jqXHR) => {
                resolve(data, textStatus, jqXHR);
                fillForm(form, data);
            }, error: (jqXHR, textStatus, errorThrown) => {
                reject(jqXHR, textStatus, errorThrown);
                ajaxError(jqXHR, textStatus, errorThrown);
            }, complete: (jqXHR, textStatus) => {

            }
        })
    });
};

// TOASTS NOTIFICATIONS

window.toastSuccess = message => createToast('success', message);

window.toastInfo = message => createToast('info', message);

window.toastWarning = message => createToast('warning', message);

window.toastDanger = message => createToast('danger', message);

function createToast(theme, message) {
    let icon = '';
    switch (theme) {
        case 'success':
            icon = '<i class="fa fa-check-circle"></i> ';
            break;
        case 'info':
            icon = '<i class="fa fa-info-circle"></i> ';
            break;
        case 'warning':
            icon = '<i class="fa fa-exclamation-circle"></i> ';
            break;
        case 'danger':
            icon = '<i class="fa fa-exclamation-triangle"></i> ';
            break;
    }
    const htmlString = '<div class="toast align-items-center text-bg-' + theme + ' border-0" role="alert" aria-live="assertive" aria-atomic="true">' + '<div class="d-flex">' + '    <div class="toast-body">' + icon + (message === undefined ? 'Erro!' : message) + '</div>' + '    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>' + '</div>' + '</div>';
    let element = document.createElement('div');
    element.innerHTML = htmlString;
    element = element.firstElementChild;
    const toastContainer = document.getElementById('toast-container');
    toastContainer.appendChild(element);
    const toast = bootstrap.Toast.getOrCreateInstance(element);
    toast.show();
    setTimeout(() => element.remove(), 7000);
}

// DARK MODE

window.toggleDarkMode = (theme = '') => {
    if (theme === 'dark' || theme === 'light') {
        localStorage.setItem('rhsuite_theme', theme);
        $('.display-dark').css('display', theme === 'dark' ? '' : 'none');
        $('.display-light').css('display', theme === 'light' ? '' : 'none');
        $('.display-auto').css('display', 'none');
        $('.visible-dark').css('visibility', theme === 'dark' ? '' : 'hidden');
        $('.visible-light').css('visibility', theme === 'light' ? '' : 'hidden');
        $('.visible-auto').css('visibility', 'hidden');
    } else {
        localStorage.removeItem('rhsuite_theme');
        theme = window?.matchMedia('(prefers-color-scheme: dark)')?.matches ? 'dark' : 'light';
        $('.display-dark, .display-light').css('display', 'none');
        $('.display-auto').css('display', '');
        $('.visible-dark, .visible-light').css('visibility', 'hidden');
        $('.visible-auto').css('visibility', '');
    }
    document.querySelector('html').setAttribute('data-bs-theme', theme);
};

toggleDarkMode(localStorage.getItem('rhsuite_theme'));
