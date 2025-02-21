import * as JasnyBootstrap from "jasny-bootstrap/dist/js/jasny-bootstrap";

window.JasnyBootstrap = JasnyBootstrap;

$('.fileinput').on('clear.bs.fileinput change.bs.fileinput', e => {
    const data = $(e.currentTarget).data('bs.fileinput');
    if (data !== undefined) {
        if (data.original.exists) {
            $(e.currentTarget).find('.fileinput-exists[data-reset="fileinput"]').show();
        }
    }
}).on('reseted.bs.fileinput', e => {
    const data = $(e.currentTarget).data('bs.fileinput');
    if (data !== undefined) {
        $(data['$hidden']).attr('name', '');
        $(data['$input']).attr('name', data.name)
    }
});

$('.fileinput [data-reset="fileinput"]').on('click.bs.fileinput', e => {
    $(e.currentTarget).parents('.fileinput').fileinput('reset');
    $(e.currentTarget).hide();
}).trigger('click.bs.fileinput');
