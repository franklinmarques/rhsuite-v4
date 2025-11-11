import jquery from 'jquery';

window.$ = window.jQuery = jquery;

window.loadAjaxSetupCsrfMeta = (csrf_header) => {
    $.ajaxSetup({
        beforeSend: function (xhr, settings) {
            if (settings.type !== 'GET') {
                xhr.setRequestHeader(csrf_header, $('meta[name="' + csrf_header + '"]').prop('content'));
            }
        },
        complete: function (xhr) {
            const token = xhr.getResponseHeader(csrf_header);
            if (token !== null && token !== '') {
                $('meta[name="' + csrf_header + '"]').prop('content', token);
            }
        }
    });
}
