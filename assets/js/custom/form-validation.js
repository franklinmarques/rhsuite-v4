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
