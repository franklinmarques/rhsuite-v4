// SIDEBAR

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
