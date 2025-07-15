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
        $('ul.sidebar-menu li.sub-menu > a.active').trigger('click');
        target.addClass('active');
        sub.style.maxHeight = sub.scrollHeight + 'px';
    }
});

$('ul.sidebar-menu li.sub-menu > a:not(.active) + ul.sub').prop('style', 'max-height: 0;');
const ulSub = $('ul.sidebar-menu li.sub-menu > a.active + ul.sub');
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

window.ajaxAdd = (url = '', form = '', callback) => {
    $.ajax({
        url: url,
        type: 'GET',
        dataType: 'json',
        beforeSend: () => {
            document.querySelector(form).reset();
            clearErrors(form);
        },
        success: json => {
            callback(json);
        },
        error: event => {
            showErrors(form, event);
        }
    });
};

window.ajaxEdit = (url = '', form = '', callback) => {
    $.ajax({
        url: url,
        type: 'GET',
        dataType: 'json',
        beforeSend: () => {
            document.querySelector(form).reset();
            clearErrors(form);
        },
        success: json => {
            fillForm(form, json);
            callback(json);
        },
        error: event => {
            showErrors(form, event);
        }
    });
};

window.ajaxSave = (id = '', urlUpdate = '', urlInsert = '', form = '', callback) => {
    if (id) {
        ajaxUpdate(id, urlUpdate, form, callback);
    } else {
        ajaxInsert(urlInsert, form, callback);
    }
}

window.ajaxInsert = (url = '', form = '', callback) => {
    ajaxInsertOrUpdate('POST', url, form, callback);
}

window.ajaxUpdate = (id = '', url = '', form = '', callback) => {
    if (id) {
        url = url.replace(/0$/m, id instanceof Array ? id.join('/') : id);
    }
    ajaxInsertOrUpdate('PUT', url, form, callback);
}

const ajaxInsertOrUpdate = (type = 'POST', url = '', form = '', callback) => {
    if (!formValidate(form)) {
        return false;
    }
    let csrf = $('#form_csrf').serialize();
    if (csrf.length === 0) {
        console.error('Erro ao incluir token CSRF na requisição.');
        csrf = '';
    }
    const formElement = document.querySelector(form);
    const settings = {
        url: url,
        type: type,
        data: [csrf, $(form).serialize()].join('&'),
        dataType: 'json'
    };
    if (formElement.enctype === 'multipart/form-data') {
        const formData = new FormData(formElement);
        const [csrf_token, csrf_path] = csrf.split('=');
        if (csrf_token !== '' && csrf_path !== undefined) {
            formData.set(csrf_token, csrf_path);
        }
        Object.assign(settings, {
            type: (type === 'PUT' ? 'POST' : type),
            data: formData,
            enctype: 'multipart/form-data',
            processData: false,
            contentType: false,
            cache: false,
        });
    } else if (type === 'PUT') {
        settings.data = ['_method=PUT', settings.data].join('&');
    }
    $.ajax(Object.assign(settings, {
        beforeSend: () => {
            clearErrors(form);
        },
        success: (json, textStatus) => {
            if (textStatus === 'nocontent') {
                toastInfo('Não há alterações a serem salvas.');
            } else {
                toastSuccess(json?.message);
                callback();
            }
        },
        error: event => {
            showErrors(form, event);
        }
    }));
};

window.ajaxDelete = (url = '', message = '', callback) => {
    let data = $('#form_csrf').serialize();
    if (data.length === 0) {
        console.error('Erro ao incluir token CSRF na requisição.');
        data = {};
    }
    confirmDeletion(message, () => {
        $.ajax({
            url: url,
            type: 'DELETE',
            dataType: 'json',
            data: ['_method=DELETE', data].join('&'),
            success: json => {
                toastSuccess(json?.message);
                callback();
            }
        });
    });
};

let guardedAjaxRequest;

// LOAD SCREEN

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

window.clearErrors = (element) => {
    const form = document.querySelector(element);
    if (form === null) {
        console.error('O elemento "' + element + '" não foi encontrado.');
        return false;
    }
    form.querySelectorAll('.fileinput div, input, select, textarea').forEach(children => {
        children.classList.remove('is-invalid');
    });
    form.querySelectorAll('div.invalid-feedback').forEach(children => {
        children.innerHTML = '';
        children.style.display = 'none';
    });
};

window.fillForm = (element, json) => {
    const form = document.querySelector(element);
    if (form === null) {
        console.error('O elemento "' + element + '" não foi encontrado.');
        return false;
    }
    if (typeof json !== 'object') {
        console.error('O segundo parâmetro de fillForm não é um objeto válido.');
        return false;
    }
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
            } else if (value === null) {
                value = 0;
            }
            input.prop('checked', input.val() === value.toString());
        } else if (input.is(':file')) {
            $('#' + key + ' span.fileinput-filename').html(value);
            $('#' + key + ' [type="hidden"]').val(value);
        } else if (typeof value === 'object' && value?.date !== undefined) {
            if (input[0]._flatpickr !== undefined) {
                input[0]._flatpickr.setDate(value.date);
            } else {
                input.val(new Date(value.date).toLocaleString('en-GB').replace(',', ''));
            }
        } else if (typeof value !== 'object') {
            input.val(value === null ? '' : value.toString());
        }
    });
}

window.showErrors = (element, event) => {
    const form = document.querySelector(element);
    if (form === null) {
        console.error('O elemento "' + element + '" não foi encontrado.');
        return false;
    }
    if (typeof event !== 'object') {
        console.error('O segundo parâmetro de showErrors não é um objeto válido.');
        return false;
    }
    if (event.status === 400) {
        let error = event.responseJSON?.error;
        if (error === null || error === undefined) {
            error = event.responseJSON;
        }
        toastDanger(error);
    } else if (event.status === 422) {
        Object.entries(event.responseJSON).forEach(([field, message]) => {
            let param = $(form).find('[name="' + message.replace('.', '').match(/[a-z0-9_]*$/) + '"]');
            if (param.length > 0) {
                const paramId = $(param).prop('id');
                const paramLabel = $(form).find('label[for="' + paramId + '"]');
                message = message.replace(/[a-z0-9_]*.$/, '"' + $(paramLabel).text() + '".');
            }
            const input = $(form).find('[name="' + field + '"]');
            input.addClass('is-invalid');
            if (input.has('.flatpickr')) {
                $(input).next('input.input').addClass('is-invalid');
            }
            let parent = $(input).parent();
            if (parent.hasClass('input-group') || parent.hasClass('flatpickr-wrapper')) {
                parent = $(input).parent().parent();
            }
            parent.find('div.invalid-feedback').show().text(message.replace(field, '').replace('O campo', 'Este campo').replace(' *', ''));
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

// SEARCH FILTER

const SearchFilter = class {
    constructor(init, callback) {
        let errors = false;
        this.btnFiltro = document.querySelector(init);
        if (this.btnFiltro === null) {
            errors = true;
            console.error('O elemento "' + init + '" não foi encontrado.');
        }
        if (typeof callback !== 'function') {
            errors = true;
            console.error('O segundo parâmetro de SearchFilter não é uma função válida.');
        }
        if (errors) {
            return false;
        }
        const badge = this.btnFiltro.querySelector('.badge');
        this.totalFilters = badge === null ? 0 : parseInt(badge.innerText);
        this.filtro = document.querySelector(this.btnFiltro.dataset.bsTarget);
        this.formFiltro = this.filtro?.querySelector('form');
        this.urlFiltro = window.location.origin + window.location.pathname;
        this.callback = callback;

        if (!['#', undefined].includes(this.formFiltro?.attributes.action)) {
            this.filtro.querySelectorAll(`[form="${this.formFiltro?.id}"]`).forEach(element => {
                element.addEventListener('change', () => {
                    $.ajax({
                        url: this.formFiltro?.action,
                        type: 'POST',
                        dataType: 'json',
                        data: {filtro: this.serializeData()},
                        success: json => {
                            this.fillForm(json);
                        }
                    });
                });
            });
        }

        ['show.bs.collapse', 'hide.bs.collapse'].forEach(eventName => this.filtro.addEventListener(eventName, event => {
            const badge = this.totalFilters > 0 ? ' <span class="badge rounded-pill text-bg-warning">' + this.totalFilters + '</span>' : '';
            if (event.type === 'show.bs.collapse') {
                this.btnFiltro.setAttribute('title', 'Ocultar filtros');
                this.btnFiltro.innerHTML = '<i class="fa fa-eye-slash"></i><span class="d-none d-sm-inline"> Filtros</span>' + badge;
            } else if (event.type === 'hide.bs.collapse') {
                this.btnFiltro.setAttribute('title', 'Exibir filtros');
                this.btnFiltro.innerHTML = '<i class="fa fa-eye"></i><span class="d-none d-sm-inline"> Filtros</span>' + badge;
            }
        }));

        ['reset', 'submit'].forEach(eventName => this.formFiltro?.addEventListener(eventName, event => {
            event.preventDefault();
            if (event.type === 'reset') {
                event.currentTarget.querySelectorAll('input, select, textarea').forEach(i => {
                    if (['radio', 'checkbox'].includes(i.type)) {
                        i.checked = i.value === '';
                    } else {
                        i.value = '';
                    }
                })
            }
            const formData = event.type === 'submit' ? new FormData(event.currentTarget, event.submitter) : new FormData(event.currentTarget);
            const q = [];
            for (let [key, value] of Object.entries(Object.fromEntries(formData))) {
                if (value.length > 0) {
                    value = typeof value === 'string' ? value.replace('&', '%26').replace('=', '%3D') : value;
                    q.push(encodeURI(`${key}=${value}`));
                }
            }
            this.totalFilters = q.length;
            this.filtro.dispatchEvent(new Event('show.bs.collapse'));
            history.replaceState({}, null, encodeURI(this.urlFiltro + (this.totalFilters ? '?' + q.join('&') : '')));
            this.callback();
        }));
    }

    serializeData = () => {
        const formData = new FormData(this.formFiltro);
        const q = [];
        for (let [key, value] of Object.entries(Object.fromEntries(formData))) {
            value = typeof value === 'string' ? value.replace('&', '%26').replace('=', '%3D') : value;
            q.push(encodeURI(`${key}=${value}`));
        }
        return q.join('&');
    };

    getUrlParams = () => decodeURI((new URLSearchParams(window.location.search)).toString());

    fillForm = data => {
        if (typeof data !== 'object') {
            return console.error('SearchFilter.fillForm não possui um objeto válido');
        }
        for (const [key, value] of Object.entries(data)) {
            this.fillData(key, value);
        }
    };
    fillData = (key, value) => {
        const options = new DOMParser().parseFromString(value, 'text/html').querySelector('select');
        const elements = this.formFiltro?.querySelectorAll(`[name="${key}"]`);
        elements.forEach(element => {
            if (options !== null) {
                element.innerHTML = options.innerHTML;
            } else if (['radio', 'checkbox'].includes(element.type)) {
                element.checked = element.value === value;
            } else {
                element.value = value;
            }
        });
    };
}
window.SearchFilter = SearchFilter;

// FORM VALIDATION

window.formValidate = form => {
    clearErrors(form);
    let isValid = true;
    const elements = Array.from(document.querySelector(form).elements);
    elements.forEach(element => {
        const readonlyValue = element.readOnly ? element.getAttribute('readonly') : null;
        if (element.classList.contains('flatpickr') && element.required && !element.value) {
            element.removeAttribute('readonly');
        }
        switch (true) {
            case element.validity.valid:
                return;
            case element.validity.valueMissing:
                element.setCustomValidity('Este campo é requerido.');
                break;
            case element.validity.patternMismatch:
                element.setCustomValidity('Este campo não está no formato correto.');
                break;
            case element.validity.tooLong:
                const maxlength = element.getAttribute('maxlength');
                element.setCustomValidity(`Este campo não pode exceder ${maxlength} caracteres no tamanho.`);
                break;
            case element.validity.tooShort:
                const minlength = element.getAttribute('minlength');
                element.setCustomValidity(`Este campo deve conter pelo menos ${minlength} caracteres no tamanho.`);
                break;
            case element.validity.rangeUnderflow:
                const min = element.getAttribute('min');
                element.setCustomValidity(`Este campo deve conter um número maior ou igual a ${min}.`);
                break;
            case element.validity.rangeOverflow:
                const max = element.getAttribute('max');
                element.setCustomValidity(`Este campo deve conter um número menor ou igual a ${max}.`);
                break;
            case element.validity.stepMismatch:
                const step = element.getAttribute('step');
                element.setCustomValidity(`Este campo deve conter um número múltiplo de ${step}.`);
                break;
            case element.validity.typeMismatch:
                switch (element.getAttribute('type')) {
                    case 'number':
                    case 'range':
                        element.setCustomValidity('Este campo deve conter apenas números.');
                        break;
                    case 'email':
                        if (element.hasAttribute('multiple')) {
                            element.setCustomValidity('Este campo deve conter todos os endereços de e-mails válidos.');
                        } else {
                            element.setCustomValidity('Este campo deve conter um endereço de e-mail válido.');
                        }
                        break;
                    case 'date':
                        element.setCustomValidity('Este campo deve conter deve conter uma data válida.');
                        break;
                    case 'time':
                        element.setCustomValidity('Este campo deve conter um horário válido.');
                        break;
                    case 'month':
                        element.setCustomValidity('Este campo deve conter mês e ano válidos.');
                        break;
                    case 'week':
                        element.setCustomValidity('Este campo deve conter um dia da semana válido.');
                        break;
                    case 'datetime-local':
                        element.setCustomValidity('Este campo deve conter deve conter data e hora local válidos.');
                        break;
                    case 'url':
                        element.setCustomValidity('Este campo deve conter uma URL válida.');
                        break;
                    case 'tel':
                        element.setCustomValidity('Este campo deve conter um número de telefone válido.');
                        break;
                    case 'color':
                        element.setCustomValidity('Este campo deve conter uma cor hexadecimal válida.');
                        break;
                    case 'file':
                        if (element.hasAttribute('multiple')) {
                            element.setCustomValidity('Este campo não contém arquivos válidos.');
                        } else {
                            element.setCustomValidity('Este campo não contém um arquivo válido.');
                        }
                        break;
                    case 'text':
                    case 'password':
                    case 'search':
                    case 'checkbox':
                    case 'radio':
                    case 'button':
                    case 'reset':
                    case 'submit':
                    case 'image':
                        element.setCustomValidity('Este campo deve conter apenas textos ou números.');
                        break;
                    case 'hidden':
                    default:
                        element.setCustomValidity('');
                }
                break;
            case element.validity.badInput:
                switch (element.getAttribute('type')) {
                    case 'number':
                    case 'range':
                        element.setCustomValidity('Este campo deve conter apenas números.');
                        break;
                    case 'color':
                        element.setCustomValidity('Este campo deve conter uma cor hexadecimal válida.');
                        break;
                    case 'file':
                        if (element.hasAttribute('multiple')) {
                            element.setCustomValidity('Este campo não contém arquivos válidos.');
                        } else {
                            element.setCustomValidity('Este campo não contém um arquivo válido.');
                        }
                        break;
                    case 'text':
                    case 'password':
                    case 'search':
                    case 'email':
                    case 'date':
                    case 'time':
                    case 'month':
                    case 'week':
                    case 'tel':
                    case 'url':
                    case 'datetime-local':
                    case 'checkbox':
                    case 'radio':
                    case 'button':
                    case 'reset':
                    case 'submit':
                    case 'image':
                        element.setCustomValidity('Este campo deve conter apenas textos ou números.');
                        break;
                    case 'hidden':
                    default:
                        element.setCustomValidity('');
                }
                break;
            case element.validity.customError:
            default:
                element.setCustomValidity('');
        }
        if (!element.checkValidity()) {
            isValid = false;
            element.classList.add('is-invalid');
            if (element.type === 'file' && element.closest('.fileinput') !== null) {
                element.closest('.fileinput').firstElementChild.classList.add('is-invalid');
                element.closest('.fileinput').lastElementChild.classList.add('is-invalid');
            }
            if (element.classList.contains('flatpickr')) {
                $(element).next('input.input').addClass('is-invalid');
            }
            let parent = $(element).parent();
            if (element.closest('.fileinput') !== null) {
                parent = $(element).parent().parent().parent().parent().parent();
            } else if (parent.hasClass('input-group') || parent.hasClass('flatpickr-wrapper')) {
                parent = $(element).parent().parent();
            }
            parent.find('div.invalid-feedback').show().text(element.validationMessage);
        }
        if (readonlyValue !== null && !element.readOnly) {
            element.setAttribute('readonly', readonlyValue);
        }
    });
    return isValid;
}

// DARK MODE

window.toggleDarkMode = (theme = '') => {
    if (theme === 'dark' || theme === 'light') {
        localStorage.setItem('rhsuite_theme', theme);
        document.querySelectorAll('.display-dark').forEach(element => {
            element.style.display = (theme === 'dark' ? '' : 'none');
        });
        document.querySelectorAll('.display-light').forEach(element => {
            element.style.display = (theme === 'light' ? '' : 'none');
        });
        document.querySelectorAll('.display-auto').forEach(element => {
            element.style.display = 'none';
        });
        document.querySelectorAll('.visible-dark').forEach(element => {
            element.style.visibility = (theme === 'dark' ? '' : 'hidden');
        });
        document.querySelectorAll('.visible-light').forEach(element => {
            element.style.visibility = (theme === 'light' ? '' : 'hidden');
        });
        document.querySelectorAll('.visible-auto').forEach(element => {
            element.style.visibility = 'hidden';
        });
    } else {
        localStorage.removeItem('rhsuite_theme');
        theme = window?.matchMedia('(prefers-color-scheme: dark)')?.matches ? 'dark' : 'light';
        document.querySelectorAll('.display-dark, .display-light').forEach(element => {
            element.style.display = 'none';
        });
        document.querySelectorAll('.display-auto').forEach(element => {
            element.style.display = '';
        });
        document.querySelectorAll('.visible-dark, .visible-light').forEach(element => {
            element.style.visibility = 'hidden';
        });
        document.querySelectorAll('.visible-auto').forEach(element => {
            element.style.visibility = '';
        });
    }
    document.querySelector('html').setAttribute('data-bs-theme', theme);
};

toggleDarkMode(localStorage.getItem('rhsuite_theme'));
