import bootstrap from '../bootstrap'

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
