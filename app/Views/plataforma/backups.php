<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Backup do Sistema']) ?>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Backup/Restore de Database</span>
        <span class="tools d-flex ms-auto">
            <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row row-cols-auto mb-2">
            <div class="col">
                <button class="btn btn-sm btn-success" onclick="addProcesso()"><i class="fa fa-plus"></i> Gerar backup
                </button>
                <button class="btn btn-sm btn-success" onclick="addProcesso()"><i class="fa fa-upload"></i> Enviar backup
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table_processos"
                   class="table align-middle table-striped table-sm mt-2 w-100">
                <thead>
                <tr>
                    <th scope="col">Data/hora</th>
                    <th scope="col">Arquivo</th>
                    <th scope="col">Tipo de backup</th>
                    <th scope="col">Extensão</th>
                    <th scope="col" class="text-center">Ações</th>
                </tr>
                </thead>
                <tbody class="table-group-divider align-top"></tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script type="module">
    const tableBackups = $('#table_backups').DataTable({
        info: false,
        processing: true,
        serverSide: true,
        order: [[0, 'desc']],
        ajax: {
            url: '<?= url_to('backups.list') ?>'',
            type: 'POST'
        },
        columnDefs: [
            {
                className: 'text-nowrap',
                targets: [0, 2, 5]
            },
            {
                className: 'text-center',
                targets: [0, 4]
            },
            {
                width: '100%',
                targets: 1
            },
            {
                visible: false,
                targets: 4
            },
            {
                targets: [2, 3, 4, 5],
                searchable: false
            },
            {
                targets: -1,
                orderable: false
            }
        ]
    });


</script>
<?= $this->endSection() ?>
