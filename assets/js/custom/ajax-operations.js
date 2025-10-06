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
