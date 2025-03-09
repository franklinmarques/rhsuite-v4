import DataTable from 'datatables.net-bs5';
import DataTablesLanguage from 'datatables.net-plugins/i18n/pt-BR.json';
// import 'datatables-rowsgroup-kaihei777/dataTables.rowsGroup';
import './dataTables.rowsGroup';

window.DataTable = DataTable;
window.dataTable = DataTable;
$.extend($.fn.dataTable.defaults, {
    language: DataTablesLanguage,
    processing: true,
    serverSide: true,
    ajax: {
        global: false,
        type: 'POST'
    }
});

$(document).on('shown.bs.tab', () => {
    $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
});
