<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Scheduler de atividades recorrentes</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <form id="busca" action="#" class="form-horizontal" autocomplete="off">
            <div class="btn-toolbar mb-3" role="toolbar" aria-label="Toolbar with button groups">
                <label class="col-sm-3 col-form-label">Atividades recorrentes mensais</label>
                <div class="btn-group btn-group-sm me-2" role="group" aria-label="First group">
                    <?php foreach (['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'] as $k => $v): ?>
                        <input type="checkbox" class="btn-check" id="mes<?= $k + 1 ?>" name="mes[]"
                               value="<?= str_pad($k + 1, 2, '0', STR_PAD_LEFT) ?>">
                        <label class="btn btn-outline-secondary" for="mes<?= $k + 1 ?>"><?= $v ?></label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="btn-toolbar mb-3" role="toolbar" aria-label="Toolbar with button groups">
                <label class="col-sm-3 col-form-label">Atividades recorrentes diárias</label>
                <div class="btn-group btn-group-sm me-2" role="group" aria-label="First group">
                    <?php for ($i = 1; $i <= 31; $i++): ?>
                        <?php $v = str_pad($i, 2, '0', STR_PAD_LEFT); ?>
                        <input type="checkbox" class="btn-check" id="dia<?= $i ?>" name="mes[]" value="<?= $v ?>">
                        <label class="btn btn-outline-secondary" for="dia<?= $i ?>"><?= $v ?></label>
                    <?php endfor; ?>
                </div>
            </div>
        </form>
        <hr>
        <div class="row-cols-auto mb-5">
            <a class="btn btn-sm btn-primary" href="<?= url_to('empresas.new') ?>">
                <i class="fa fa-plus"></i> Nova atividade
            </a>
            <a class="btn btn-sm btn-primary" href="<?= url_to('empresas.new') ?>">
                <i class="fa fa-print"></i> Imprimir atividade
            </a>
        </div>
        <table id="table_atividades" class="table table-striped table-sm align-middle mt-3 w-100">
            <thead>
            <tr>
                <th scope="col" class="text-end">#</th>
                <th scope="col" class="text-end">Dia</th>
                <th scope="col" class="text-center">Mês</th>
                <th scope="col">Atividade</th>
                <th scope="col">Objetivos</th>
                <th scope="col" class="text-center">Data limite</th>
                <th scope="col">Envolvido(s)</th>
                <th scope="col">Observações</th>
                <th scope="col" class="text-center">Ações</th>
            </tr>
            </thead>
            <tbody class="table-group-divider align-top"></tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    const tableAtividades = new DataTable('#table_atividades', {
        processing: true,
        serverSide: true,
        order: [[0, 'asc']],
        ajax: {
            url: '<?= url_to('scheduler_atividades.list') ?>',
            type: 'POST',
            data: d => {
                d.busca = $('#busca').serialize();
                return d;
            },
        },
        columnDefs: [
            {
                name: 'id',
                cellType: 'th',
                createdCell: (th) => {
                    $(th).prop('scope', 'row');
                },
                type: 'num',
                width: '5%',
                className: 'text-end pe-4',
                targets: 0
            },
            {
                name: 'dia',
                className: 'text-end',
                targets: 1
            },
            {
                className: 'text-center',
                targets: [2, 5]
            },
            {
                width: '25%',
                targets: [3, 4, 6, 7]
            },
            {
                type: 'html',
                className: 'text-nowrap',
                targets: -1,
                orderable: false,
                searchable: false
            }
        ]
    });

    $('#busca .btn').on('click', function () {
        setTimeout(function () {
            $('#btnAdd').prop('disabled', $('#busca .btn.active').length === 0);
            tableAtividades.draw();
        });
    });

    window.deleteAtividade = (url, label) => {
        confirmDeletion('Deseja excluir a atividade #"' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableAtividades.draw();
                }
            });
        })
    };
</script>
<?= $this->endSection() ?>
