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
